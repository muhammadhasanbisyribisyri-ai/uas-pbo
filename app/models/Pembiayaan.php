<?php
class Pembiayaan extends Model
{
    protected string $table = 'pembiayaan';
    protected string $primaryKey = 'id_pembiayaan';
    public const PER_PAGE = 10;
    public const STATUSES = ['menunggu', 'disetujui', 'ditolak', 'berjalan', 'lunas'];
    public const STATUS_LABEL = [
        'menunggu' => 'Menunggu Persetujuan', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak',
        'berjalan' => 'Berjalan', 'lunas' => 'Lunas',
    ];
    public const STATUS_BADGE = [
        'menunggu' => 'bg-warning text-dark', 'disetujui' => 'bg-primary', 'ditolak' => 'bg-danger',
        'berjalan' => 'bg-info text-dark', 'lunas' => 'bg-success',
    ];

    private const PAID_JOIN = 'LEFT JOIN (SELECT id_pembiayaan, SUM(nominal_bayar) AS dibayar FROM angsuran GROUP BY id_pembiayaan) b
                               ON b.id_pembiayaan = p.id_pembiayaan';

    /** Total pembiayaan yang sudah disetujui (disetujui, berjalan, lunas). Tidak termasuk menunggu/ditolak. */
    public function totalDisalurkan(): float
    {
        return (float)$this->db->query(
            "SELECT COALESCE(SUM(jumlah_pembiayaan),0) FROM pembiayaan WHERE status IN ('disetujui','berjalan','lunas')"
        )->fetchColumn();
    }

    public function countByStatus(string $status): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM pembiayaan WHERE status = :s');
        $stmt->execute(['s' => $status]);
        return (int)$stmt->fetchColumn();
    }

    public function paginate(string $q, string $status, int $page, int $perPage = self::PER_PAGE): array
    {
        $w = [];
        $params = [];
        if ($q !== '') {
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $w[] = '(a.nama_anggota LIKE :q1 OR a.kode_anggota LIKE :q2)';
            $params += ['q1' => $like, 'q2' => $like];
        }
        if ($status !== '') { $w[] = 'p.status = :status'; $params['status'] = $status; }
        $where = $w ? 'WHERE ' . implode(' AND ', $w) : '';
        $join = 'JOIN anggota a ON a.id_anggota = p.id_anggota';

        $stmt = $this->db->prepare("SELECT COUNT(*) FROM pembiayaan p $join $where");
        $stmt->execute($params);
        $total = (int)$stmt->fetchColumn();
        $pages = max(1, (int)ceil($total / $perPage));
        $page = min(max(1, $page), $pages);

        $stmt = $this->db->prepare(
            "SELECT p.*, a.nama_anggota, a.kode_anggota, COALESCE(b.dibayar,0) AS dibayar
             FROM pembiayaan p $join " . self::PAID_JOIN . " $where
             ORDER BY p.id_pembiayaan DESC LIMIT :lim OFFSET :off"
        );
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->bindValue('lim', $perPage, PDO::PARAM_INT);
        $stmt->bindValue('off', ($page - 1) * $perPage, PDO::PARAM_INT);
        $stmt->execute();

        return ['rows' => $stmt->fetchAll(), 'total' => $total, 'page' => $page, 'pages' => $pages, 'perPage' => $perPage];
    }

    public function findDetail(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, a.nama_anggota, a.kode_anggota, a.no_telepon,
                    COALESCE((SELECT SUM(nominal_bayar) FROM angsuran WHERE id_pembiayaan = p.id_pembiayaan),0) AS dibayar,
                    u1.nama_lengkap AS pencatat, u2.nama_lengkap AS pemutus
             FROM pembiayaan p
             JOIN anggota a ON a.id_anggota = p.id_anggota
             LEFT JOIN users u1 ON u1.id_user = p.id_user
             LEFT JOIN users u2 ON u2.id_user = p.id_user_keputusan
             WHERE p.id_pembiayaan = :id'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $d): int
    {
        $this->db->prepare(
            "INSERT INTO pembiayaan (id_anggota, id_user, tanggal_pengajuan, jumlah_pembiayaan, tenor, jenis_akad,
                                     margin_nominal, total_kewajiban, nominal_angsuran, status)
             VALUES (:a, :u, :tgl, :jml, :tenor, :akad, :margin, :total, :angs, 'menunggu')"
        )->execute([
            'a' => $d['id_anggota'], 'u' => $d['id_user'], 'tgl' => $d['tanggal_pengajuan'],
            'jml' => $d['jumlah_pembiayaan'], 'tenor' => $d['tenor'], 'akad' => $d['jenis_akad'],
            'margin' => $d['margin_nominal'], 'total' => $d['total_kewajiban'], 'angs' => $d['nominal_angsuran'],
        ]);
        return (int)$this->db->lastInsertId();
    }

    /** Putuskan pengajuan. Hanya berlaku jika status masih 'menunggu'. */
    public function decide(int $id, string $status, int $userId, ?string $catatan): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE pembiayaan SET status = :s, tanggal_keputusan = CURDATE(), id_user_keputusan = :u, catatan = :c
             WHERE id_pembiayaan = :id AND status = 'menunggu'"
        );
        $stmt->execute(['s' => $status, 'u' => $userId, 'c' => $catatan, 'id' => $id]);
        return $stmt->rowCount() === 1;
    }

    /** Pembiayaan yang boleh menerima pembayaran (disetujui / berjalan). */
    public function payable(): array
    {
        return $this->db->query(
            "SELECT p.id_pembiayaan, p.nominal_angsuran, p.total_kewajiban, p.status, a.nama_anggota, a.kode_anggota,
                    COALESCE(b.dibayar,0) AS dibayar
             FROM pembiayaan p JOIN anggota a ON a.id_anggota = p.id_anggota " . self::PAID_JOIN . "
             WHERE p.status IN ('disetujui','berjalan') ORDER BY a.nama_anggota, p.id_pembiayaan"
        )->fetchAll();
    }

    public function angsuranList(int $id): array
    {
        $stmt = $this->db->prepare('SELECT * FROM angsuran WHERE id_pembiayaan = :id ORDER BY angsuran_ke');
        $stmt->execute(['id' => $id]);
        return $stmt->fetchAll();
    }
}
