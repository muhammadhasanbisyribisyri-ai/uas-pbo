<?php
/** Query laporan (read-only). Setiap method = satu jenis laporan. */
class Laporan extends Model
{
    protected string $table = 'anggota';
    protected string $primaryKey = 'id_anggota';
    public const LIMIT = 5000;

    private function where(array $f, string $dateCol, string $anggotaCol, ?string $opsiCol): array
    {
        $w = [];
        $p = [];
        if (($f['dari'] ?? '') !== '')   { $w[] = "$dateCol >= :dari";   $p['dari']   = $f['dari']; }
        if (($f['sampai'] ?? '') !== '') { $w[] = "$dateCol <= :sampai"; $p['sampai'] = $f['sampai']; }
        if (($f['anggota'] ?? '') !== '') { $w[] = "$anggotaCol = :anggota"; $p['anggota'] = (int)$f['anggota']; }
        if ($opsiCol && ($f['opsi'] ?? '') !== '') { $w[] = "$opsiCol = :opsi"; $p['opsi'] = $f['opsi']; }
        return [$w ? 'WHERE ' . implode(' AND ', $w) : '', $p];
    }

    private function run(string $sql, array $params): array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function anggota(array $f): array
    {
        [$where, $p] = $this->where($f, 'a.tanggal_bergabung', 'a.id_anggota', 'a.status');
        return $this->run(
            "SELECT a.*, COALESCE((SELECT SUM(s.nominal) FROM simpanan s WHERE s.id_anggota = a.id_anggota),0) AS total_simpanan
             FROM anggota a $where ORDER BY a.id_anggota LIMIT " . self::LIMIT, $p);
    }

    public function simpanan(array $f): array
    {
        [$where, $p] = $this->where($f, 's.tanggal_transaksi', 's.id_anggota', 's.jenis_simpanan');
        return $this->run(
            "SELECT s.*, a.nama_anggota, a.kode_anggota, u.nama_lengkap AS pencatat
             FROM simpanan s JOIN anggota a ON a.id_anggota = s.id_anggota
             LEFT JOIN users u ON u.id_user = s.id_user $where
             ORDER BY s.tanggal_transaksi, s.id_simpanan LIMIT " . self::LIMIT, $p);
    }

    public function pembiayaan(array $f): array
    {
        [$where, $p] = $this->where($f, 'p.tanggal_pengajuan', 'p.id_anggota', 'p.status');
        return $this->run(
            "SELECT p.*, a.nama_anggota, a.kode_anggota,
                    COALESCE((SELECT SUM(g.nominal_bayar) FROM angsuran g WHERE g.id_pembiayaan = p.id_pembiayaan),0) AS dibayar
             FROM pembiayaan p JOIN anggota a ON a.id_anggota = p.id_anggota $where
             ORDER BY p.tanggal_pengajuan, p.id_pembiayaan LIMIT " . self::LIMIT, $p);
    }

    public function angsuran(array $f): array
    {
        [$where, $p] = $this->where($f, 'g.tanggal_bayar', 'p.id_anggota', null);
        return $this->run(
            "SELECT g.*, p.tenor, p.jenis_akad, a.nama_anggota, a.kode_anggota
             FROM angsuran g JOIN pembiayaan p ON p.id_pembiayaan = g.id_pembiayaan
             JOIN anggota a ON a.id_anggota = p.id_anggota $where
             ORDER BY g.tanggal_bayar, g.id_angsuran LIMIT " . self::LIMIT, $p);
    }
}
