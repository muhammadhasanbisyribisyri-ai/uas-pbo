<?php
class Simpanan extends Model
{
    protected string $table = 'simpanan';
    protected string $primaryKey = 'id_simpanan';
    public const PER_PAGE = 10;
    public const JENIS = ['santri', 'santri_smart', 'qurban_aqiqah', 'haji_umroh', 'idul_fitri', 'umum_sukarela', 'anggota'];
    public const JENIS_LABEL = [
        'santri'        => 'Simpanan Santri',
        'santri_smart'  => 'Simpanan Santri Smart (S3)',
        'qurban_aqiqah' => 'Simpanan Qurban & Aqiqah',
        'haji_umroh'    => 'Simpanan Haji & Umroh',
        'idul_fitri'    => 'Simpanan Idul Fitri',
        'umum_sukarela' => 'Simpanan Umum/Sukarela',
        'anggota'       => 'Simpanan Anggota (Pokok/Wajib)',
    ];
    public const JENIS_BADGE = [
        'santri'        => 'bg-success',
        'santri_smart'  => 'bg-primary',
        'qurban_aqiqah' => 'bg-warning text-dark',
        'haji_umroh'    => 'bg-info text-dark',
        'idul_fitri'    => 'bg-danger',
        'umum_sukarela' => 'bg-info text-dark',
        'anggota'       => 'bg-secondary',
    ];

    public static function label(string $jenis): string
    {
        return self::JENIS_LABEL[$jenis] ?? ucfirst(str_replace('_', ' ', $jenis));
    }

    public static function badgeClass(string $jenis): string
    {
        return self::JENIS_BADGE[$jenis] ?? 'bg-secondary';
    }

    public function total(): float
    {
        return (float)$this->db->query('SELECT COALESCE(SUM(nominal),0) FROM simpanan')->fetchColumn();
    }

    public function latestDate(): ?string
    {
        return $this->db->query('SELECT MAX(tanggal_transaksi) FROM simpanan')->fetchColumn() ?: null;
    }

    /** @return array<string,string> ['YYYY-MM' => total] */
    public function monthlyTotals(string $from, string $to): array
    {
        $stmt = $this->db->prepare(
            "SELECT DATE_FORMAT(tanggal_transaksi,'%Y-%m') ym, SUM(nominal) total
             FROM simpanan WHERE tanggal_transaksi BETWEEN :f AND :t GROUP BY ym"
        );
        $stmt->execute(['f' => $from, 't' => $to]);
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public function recent(int $limit): array
    {
        $stmt = $this->db->prepare(
            'SELECT s.id_simpanan AS id, s.tanggal_transaksi AS tanggal, s.nominal, s.jenis_simpanan AS jenis, a.nama_anggota
             FROM simpanan s JOIN anggota a ON a.id_anggota = s.id_anggota
             ORDER BY s.tanggal_transaksi DESC, s.id_simpanan DESC LIMIT :n'
        );
        $stmt->bindValue('n', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** Filter: q (nama/kode), jenis, dari, sampai. */
    private function buildWhere(array $f): array
    {
        $w = [];
        $p = [];
        if (($f['q'] ?? '') !== '') {
            $like = '%' . addcslashes($f['q'], '%_\\') . '%';
            $w[] = '(a.nama_anggota LIKE :q1 OR a.kode_anggota LIKE :q2)';
            $p['q1'] = $like;
            $p['q2'] = $like;
        }
        if (($f['jenis'] ?? '') !== '')  { $w[] = 's.jenis_simpanan = :jenis';      $p['jenis']  = $f['jenis']; }
        if (($f['dari'] ?? '') !== '')   { $w[] = 's.tanggal_transaksi >= :dari';   $p['dari']   = $f['dari']; }
        if (($f['sampai'] ?? '') !== '') { $w[] = 's.tanggal_transaksi <= :sampai'; $p['sampai'] = $f['sampai']; }
        return [$w ? 'WHERE ' . implode(' AND ', $w) : '', $p];
    }

    public function paginate(array $filters, int $page, int $perPage = self::PER_PAGE): array
    {
        [$where, $params] = $this->buildWhere($filters);
        $from = 'FROM simpanan s JOIN anggota a ON a.id_anggota = s.id_anggota';

        $stmt = $this->db->prepare("SELECT COUNT(*), COALESCE(SUM(s.nominal),0) $from $where");
        $stmt->execute($params);
        [$total, $sum] = $stmt->fetch(PDO::FETCH_NUM);
        $total = (int)$total;

        $pages = max(1, (int)ceil($total / $perPage));
        $page = min(max(1, $page), $pages);

        $stmt = $this->db->prepare(
            "SELECT s.*, a.nama_anggota, a.kode_anggota, u.nama_lengkap AS pencatat
             $from LEFT JOIN users u ON u.id_user = s.id_user $where
             ORDER BY s.tanggal_transaksi DESC, s.id_simpanan DESC LIMIT :lim OFFSET :off"
        );
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->bindValue('lim', $perPage, PDO::PARAM_INT);
        $stmt->bindValue('off', ($page - 1) * $perPage, PDO::PARAM_INT);
        $stmt->execute();

        return ['rows' => $stmt->fetchAll(), 'total' => $total, 'sum' => (float)$sum,
                'page' => $page, 'pages' => $pages, 'perPage' => $perPage];
    }

    public function create(array $d): int
    {
        $this->db->prepare(
            'INSERT INTO simpanan (id_anggota, id_user, jenis_simpanan, nominal, tanggal_transaksi, keterangan)
             VALUES (:a, :u, :j, :n, :t, :k)'
        )->execute([
            'a' => $d['id_anggota'], 'u' => $d['id_user'], 'j' => $d['jenis_simpanan'],
            'n' => $d['nominal'], 't' => $d['tanggal_transaksi'], 'k' => $d['keterangan'] !== '' ? $d['keterangan'] : null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    /** Total simpanan per jenis + total keseluruhan untuk satu anggota. */
    public function totalsByMember(int $idAnggota): array
    {
        $stmt = $this->db->prepare('SELECT jenis_simpanan, SUM(nominal) FROM simpanan WHERE id_anggota = :id GROUP BY jenis_simpanan');
        $stmt->execute(['id' => $idAnggota]);
        $got = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

        $totals = [];
        foreach (self::JENIS as $j) $totals[$j] = (float)($got[$j] ?? 0);
        $totals['total'] = array_sum($totals);
        return $totals;
    }

    public function historyByMember(int $idAnggota): array
    {
        $stmt = $this->db->prepare(
            'SELECT s.*, u.nama_lengkap AS pencatat FROM simpanan s
             LEFT JOIN users u ON u.id_user = s.id_user
             WHERE s.id_anggota = :id ORDER BY s.tanggal_transaksi DESC, s.id_simpanan DESC'
        );
        $stmt->execute(['id' => $idAnggota]);
        return $stmt->fetchAll();
    }
}
