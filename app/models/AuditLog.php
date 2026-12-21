<?php
class AuditLog extends Model
{
    protected string $table = 'audit_logs';
    protected string $primaryKey = 'id_log';

    public function record(?int $userId, string $aksi, string $tabel, ?int $recordId, string $detail = ''): void
    {
        try {
            $this->db->prepare(
                'INSERT INTO audit_logs (id_user, aksi, tabel, id_record, detail, ip_address)
                 VALUES (:u, :a, :t, :r, :d, :ip)'
            )->execute([
                'u' => $userId, 'a' => $aksi, 't' => $tabel, 'r' => $recordId,
                'd' => $detail, 'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        } catch (PDOException $e) {
            error_log('Audit log gagal: ' . $e->getMessage()); // jangan hentikan alur utama
        }
    }
}
