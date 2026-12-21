<?php
class Anggota extends Model
{
    protected string $table = 'anggota';
    protected string $primaryKey = 'id_anggota';
    public const PER_PAGE = 10;

    /** Daftar anggota dengan pencarian, filter status, dan pagination. */
    public function paginate(string $q, string $status, int $page, int $perPage = self::PER_PAGE): array
    {
        $where = [];
        $params = [];
        if ($q !== '') {
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $where[] = '(nama_anggota LIKE :q1 OR kode_anggota LIKE :q2 OR no_telepon LIKE :q3)';
            $params += ['q1' => $like, 'q2' => $like, 'q3' => $like];
        }
        if ($status !== '') {
            $where[] = 'status = :status';
            $params['status'] = $status;
        }
        $sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $stmt = $this->db->prepare("SELECT COUNT(*) FROM anggota $sqlWhere");
        $stmt->execute($params);
        $total = (int)$stmt->fetchColumn();

        $pages = max(1, (int)ceil($total / $perPage));
        $page = min(max(1, $page), $pages);

        $stmt = $this->db->prepare("SELECT * FROM anggota $sqlWhere ORDER BY id_anggota DESC LIMIT :lim OFFSET :off");
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->bindValue('lim', $perPage, PDO::PARAM_INT);
        $stmt->bindValue('off', ($page - 1) * $perPage, PDO::PARAM_INT);
        $stmt->execute();

        return ['rows' => $stmt->fetchAll(), 'total' => $total, 'page' => $page, 'pages' => $pages, 'perPage' => $perPage];
    }

    /** Tambah anggota; kode AGT-xxxx dibuat otomatis dari ID. */
    public function create(array $d): int
    {
        $this->db->beginTransaction();
        try {
            $this->db->prepare(
                'INSERT INTO anggota (kode_anggota, nama_anggota, jenis_kelamin, alamat, no_telepon, tanggal_bergabung, status)
                 VALUES (:kode, :nama, :jk, :alamat, :telp, :tgl, :status)'
            )->execute([
                'kode' => 'TMP-' . bin2hex(random_bytes(6)),
                'nama' => $d['nama_anggota'], 'jk' => $d['jenis_kelamin'], 'alamat' => $d['alamat'],
                'telp' => $d['no_telepon'], 'tgl' => $d['tanggal_bergabung'], 'status' => $d['status'],
            ]);
            $id = (int)$this->db->lastInsertId();
            $this->db->prepare('UPDATE anggota SET kode_anggota = :k WHERE id_anggota = :id')
                ->execute(['k' => sprintf('AGT-%04d', $id), 'id' => $id]);
            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function update(int $id, array $d): void
    {
        $this->db->prepare(
            'UPDATE anggota SET nama_anggota = :nama, jenis_kelamin = :jk, alamat = :alamat,
                    no_telepon = :telp, tanggal_bergabung = :tgl, status = :status
             WHERE id_anggota = :id'
        )->execute([
            'nama' => $d['nama_anggota'], 'jk' => $d['jenis_kelamin'], 'alamat' => $d['alamat'],
            'telp' => $d['no_telepon'], 'tgl' => $d['tanggal_bergabung'], 'status' => $d['status'], 'id' => $id,
        ]);
    }

    public function delete(int $id): void
    {
        $this->db->prepare('DELETE FROM anggota WHERE id_anggota = :id')->execute(['id' => $id]);
    }

    /** Anggota yang punya simpanan/pembiayaan tidak boleh dihapus (jaga integritas data). */
    public function hasRelations(int $id): bool
    {
        $stmt = $this->db->prepare(
            'SELECT (SELECT COUNT(*) FROM simpanan WHERE id_anggota = :a) + (SELECT COUNT(*) FROM pembiayaan WHERE id_anggota = :b)'
        );
        $stmt->execute(['a' => $id, 'b' => $id]);
        return (int)$stmt->fetchColumn() > 0;
    }

    /** Anggota aktif untuk pilihan dropdown transaksi. */
    public function options(): array
    {
        return $this->db->query(
            "SELECT id_anggota, kode_anggota, nama_anggota FROM anggota WHERE status = 'aktif' ORDER BY nama_anggota"
        )->fetchAll();
    }

    /** Semua anggota (termasuk nonaktif) untuk filter laporan. */
    public function optionsAll(): array
    {
        return $this->db->query('SELECT id_anggota, kode_anggota, nama_anggota FROM anggota ORDER BY nama_anggota')->fetchAll();
    }

    public function countAll(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM anggota')->fetchColumn();
    }
}
