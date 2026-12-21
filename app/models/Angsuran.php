<?php
class Angsuran extends Model
{
    protected string $table = 'angsuran';
    protected string $primaryKey = 'id_angsuran';
    public const PER_PAGE = 10;

    public function total(): float
    {
        return (float)$this->db->query('SELECT COALESCE(SUM(nominal_bayar),0) FROM angsuran')->fetchColumn();
    }

    public function latestDate(): ?string
    {
        return $this->db->query('SELECT MAX(tanggal_bayar) FROM angsuran')->fetchColumn() ?: null;
    }

    /** @return array<string,string> ['YYYY-MM' => total] */
    public function monthlyTotals(string $from, string $to): array
    {
        $stmt = $this->db->prepare(
            "SELECT DATE_FORMAT(tanggal_bayar,'%Y-%m') ym, SUM(nominal_bayar) total
             FROM angsuran WHERE tanggal_bayar BETWEEN :f AND :t GROUP BY ym"
        );
        $stmt->execute(['f' => $from, 't' => $to]);
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public function recent(int $limit): array
    {
        $stmt = $this->db->prepare(
            'SELECT g.id_angsuran AS id, g.tanggal_bayar AS tanggal, g.nominal_bayar AS nominal, g.angsuran_ke, a.nama_anggota
             FROM angsuran g
             JOIN pembiayaan p ON p.id_pembiayaan = g.id_pembiayaan
             JOIN anggota a ON a.id_anggota = p.id_anggota
             ORDER BY g.tanggal_bayar DESC, g.id_angsuran DESC LIMIT :n'
        );
        $stmt->bindValue('n', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** Filter: q (nama/kode anggota), dari, sampai. */
    public function paginate(array $f, int $page, int $perPage = self::PER_PAGE): array
    {
        $w = [];
        $params = [];
        if (($f['q'] ?? '') !== '') {
            $like = '%' . addcslashes($f['q'], '%_\\') . '%';
            $w[] = '(a.nama_anggota LIKE :q1 OR a.kode_anggota LIKE :q2)';
            $params += ['q1' => $like, 'q2' => $like];
        }
        if (($f['dari'] ?? '') !== '')   { $w[] = 'g.tanggal_bayar >= :dari';   $params['dari']   = $f['dari']; }
        if (($f['sampai'] ?? '') !== '') { $w[] = 'g.tanggal_bayar <= :sampai'; $params['sampai'] = $f['sampai']; }
        $where = $w ? 'WHERE ' . implode(' AND ', $w) : '';
        $from = 'FROM angsuran g JOIN pembiayaan p ON p.id_pembiayaan = g.id_pembiayaan JOIN anggota a ON a.id_anggota = p.id_anggota';

        $stmt = $this->db->prepare("SELECT COUNT(*), COALESCE(SUM(g.nominal_bayar),0) $from $where");
        $stmt->execute($params);
        [$total, $sum] = $stmt->fetch(PDO::FETCH_NUM);
        $total = (int)$total;
        $pages = max(1, (int)ceil($total / $perPage));
        $page = min(max(1, $page), $pages);

        $stmt = $this->db->prepare(
            "SELECT g.*, p.tenor, a.nama_anggota, a.kode_anggota $from $where
             ORDER BY g.tanggal_bayar DESC, g.id_angsuran DESC LIMIT :lim OFFSET :off"
        );
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->bindValue('lim', $perPage, PDO::PARAM_INT);
        $stmt->bindValue('off', ($page - 1) * $perPage, PDO::PARAM_INT);
        $stmt->execute();

        return ['rows' => $stmt->fetchAll(), 'total' => $total, 'sum' => (float)$sum,
                'page' => $page, 'pages' => $pages, 'perPage' => $perPage];
    }

    public function findReceipt(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT g.*, p.tenor, p.jenis_akad, p.total_kewajiban, p.jumlah_pembiayaan,
                    a.nama_anggota, a.kode_anggota, u.nama_lengkap AS pencatat
             FROM angsuran g
             JOIN pembiayaan p ON p.id_pembiayaan = g.id_pembiayaan
             JOIN anggota a ON a.id_anggota = p.id_anggota
             LEFT JOIN users u ON u.id_user = g.id_user
             WHERE g.id_angsuran = :id'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    private static function cents(mixed $v): int
    {
        return (int)round(((float)$v) * 100);
    }

    /**
     * Catat pembayaran dalam SATU database transaction:
     * kunci baris pembiayaan -> hitung sisa -> simpan angsuran -> perbarui status pembiayaan.
     * Jika salah satu langkah gagal, semuanya dibatalkan (rollback).
     *
     * @return array{id:int, ke:int, sisa:float, lunas:bool}
     * @throws DomainException jika melanggar aturan bisnis (pesan aman ditampilkan ke pengguna)
     */
    public function pay(int $idPembiayaan, string $nominal, string $tanggal, int $userId): array
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('SELECT * FROM pembiayaan WHERE id_pembiayaan = :id FOR UPDATE');
            $stmt->execute(['id' => $idPembiayaan]);
            $p = $stmt->fetch();

            if (!$p) throw new DomainException('Pembiayaan tidak ditemukan.');
            if (!in_array($p['status'], ['disetujui', 'berjalan'], true)) {
                throw new DomainException('Pembiayaan berstatus "' . (Pembiayaan::STATUS_LABEL[$p['status']] ?? $p['status']) . '" tidak dapat menerima pembayaran.');
            }
            if ($p['tanggal_keputusan'] && $tanggal < $p['tanggal_keputusan']) {
                throw new DomainException('Tanggal pembayaran tidak boleh sebelum tanggal persetujuan (' . tgl_id($p['tanggal_keputusan']) . ').');
            }

            $stmt = $this->db->prepare('SELECT COALESCE(SUM(nominal_bayar),0) AS dibayar, COALESCE(MAX(angsuran_ke),0) AS terakhir FROM angsuran WHERE id_pembiayaan = :id');
            $stmt->execute(['id' => $idPembiayaan]);
            $agg = $stmt->fetch();

            $sisaSebelum = self::cents($p['total_kewajiban']) - self::cents($agg['dibayar']);
            $bayar = self::cents($nominal);

            if ($sisaSebelum <= 0)      throw new DomainException('Kewajiban pembiayaan ini sudah lunas.');
            if ($bayar <= 0)            throw new DomainException('Nominal harus lebih dari 0.');
            if ($bayar > $sisaSebelum)  throw new DomainException('Nominal melebihi sisa kewajiban (' . rupiah($sisaSebelum / 100) . ').');

            $sisaSesudah = $sisaSebelum - $bayar;
            $lunas = $sisaSesudah === 0;
            $ke = (int)$agg['terakhir'] + 1;

            $this->db->prepare(
                'INSERT INTO angsuran (id_pembiayaan, id_user, angsuran_ke, tanggal_bayar, nominal_bayar, sisa_kewajiban, status)
                 VALUES (:p, :u, :ke, :tgl, :nom, :sisa, :st)'
            )->execute([
                'p' => $idPembiayaan, 'u' => $userId, 'ke' => $ke, 'tgl' => $tanggal,
                'nom' => number_format($bayar / 100, 2, '.', ''), 'sisa' => number_format($sisaSesudah / 100, 2, '.', ''),
                'st' => $lunas ? 'lunas' : 'belum_lunas',
            ]);
            $id = (int)$this->db->lastInsertId();

            $this->db->prepare('UPDATE pembiayaan SET status = :s WHERE id_pembiayaan = :id')
                ->execute(['s' => $lunas ? 'lunas' : 'berjalan', 'id' => $idPembiayaan]);

            $this->db->commit();
            return ['id' => $id, 'ke' => $ke, 'sisa' => $sisaSesudah / 100, 'lunas' => $lunas];
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }
}
