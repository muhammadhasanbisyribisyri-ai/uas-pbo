<?php
class User extends Model
{
    protected string $table = 'users';
    protected string $primaryKey = 'id_user';

    public function findByUsername(string $username): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE username = :u LIMIT 1');
        $stmt->execute(['u' => $username]);
        return $stmt->fetch() ?: null;
    }

    public function touchLastLogin(int $id): void
    {
        $this->db->prepare('UPDATE users SET last_login = NOW() WHERE id_user = :id')->execute(['id' => $id]);
    }

    public function updatePassword(int $id, string $hash): void
    {
        $this->db->prepare('UPDATE users SET password = :p WHERE id_user = :id')->execute(['p' => $hash, 'id' => $id]);
    }

    public function all(): array
    {
        return $this->db->query(
            'SELECT id_user, nama_lengkap, username, role, status, last_login FROM users ORDER BY role, nama_lengkap'
        )->fetchAll();
    }

    public function usernameTaken(string $username, int $excludeId = 0): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM users WHERE username = :u AND id_user <> :id');
        $stmt->execute(['u' => $username, 'id' => $excludeId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function countActiveAdmins(int $excludeId = 0): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE role = 'admin' AND status = 'aktif' AND id_user <> :id");
        $stmt->execute(['id' => $excludeId]);
        return (int)$stmt->fetchColumn();
    }

    public function create(array $d): int
    {
        $this->db->prepare(
            'INSERT INTO users (nama_lengkap, username, password, role, status) VALUES (:n, :u, :p, :r, :s)'
        )->execute(['n' => $d['nama_lengkap'], 'u' => $d['username'], 'p' => password_hash($d['password'], PASSWORD_DEFAULT),
                    'r' => $d['role'], 's' => $d['status']]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $d): void
    {
        $this->db->prepare('UPDATE users SET nama_lengkap = :n, username = :u, role = :r, status = :s WHERE id_user = :id')
            ->execute(['n' => $d['nama_lengkap'], 'u' => $d['username'], 'r' => $d['role'], 's' => $d['status'], 'id' => $id]);
        if (($d['password'] ?? '') !== '') {
            $this->updatePassword($id, password_hash($d['password'], PASSWORD_DEFAULT));
        }
    }

    public function delete(int $id): void
    {
        $this->db->prepare('DELETE FROM users WHERE id_user = :id')->execute(['id' => $id]);
    }

    /** Pengguna yang pernah mencatat transaksi / punya jejak audit tidak boleh dihapus (nonaktifkan saja). */
    public function hasActivity(int $id): bool
    {
        $stmt = $this->db->prepare(
            'SELECT (SELECT COUNT(*) FROM simpanan WHERE id_user = :a1)
                  + (SELECT COUNT(*) FROM pembiayaan WHERE id_user = :a2 OR id_user_keputusan = :a3)
                  + (SELECT COUNT(*) FROM angsuran WHERE id_user = :a4)
                  + (SELECT COUNT(*) FROM audit_logs WHERE id_user = :a5)'
        );
        $stmt->execute(['a1' => $id, 'a2' => $id, 'a3' => $id, 'a4' => $id, 'a5' => $id]);
        return (int)$stmt->fetchColumn() > 0;
    }
}
