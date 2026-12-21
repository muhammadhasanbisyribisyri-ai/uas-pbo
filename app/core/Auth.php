<?php
/** Autentikasi, manajemen sesi, dan otorisasi berbasis role. */
final class Auth
{
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) return;

        $cfg = APP_CONFIG['session'];
        $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        session_name($cfg['name']);
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => $https,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        session_start();

        // Idle timeout
        if (isset($_SESSION['last_activity']) && time() - $_SESSION['last_activity'] > $cfg['lifetime']) {
            self::destroy();
            session_start();
            $_SESSION['flash'] = ['type' => 'warning', 'message' => 'Sesi berakhir karena tidak ada aktivitas. Silakan login kembali.'];
        }
        $_SESSION['last_activity'] = time();
    }

    /** Sinkronkan sesi dengan DB: akun yang dinonaktifkan/dihapus langsung keluar, perubahan role langsung berlaku. */
    public static function refresh(): void
    {
        if (!self::check()) return;
        $u = (new User())->find((int)self::id());
        if (!$u || $u['status'] !== 'aktif') {
            self::destroy();
            session_start();
            $_SESSION['flash'] = ['type' => 'warning', 'message' => 'Akun Anda tidak aktif atau telah dihapus. Hubungi admin.'];
            return;
        }
        $_SESSION['user']['role']     = $u['role'];
        $_SESSION['user']['nama']     = $u['nama_lengkap'];
        $_SESSION['user']['username'] = $u['username'];
    }

    /** Coba login. Mengembalikan null jika sukses, atau pesan error. */
    public static function attempt(string $username, string $password): ?string
    {
        $sec = APP_CONFIG['security'];

        if (($_SESSION['locked_until'] ?? 0) > time()) {
            $sisa = (int)ceil(($_SESSION['locked_until'] - time()) / 60);
            return "Terlalu banyak percobaan gagal. Coba lagi dalam {$sisa} menit.";
        }

        $userModel = new User();
        $user = $userModel->findByUsername($username);

        // Selalu jalankan verify agar waktu respons relatif seragam
        $hash  = $user['password'] ?? '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
        $valid = password_verify($password, $hash);

        if (!$user || !$valid || $user['status'] !== 'aktif') {
            $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
            if ($_SESSION['login_attempts'] >= $sec['max_login_attempts']) {
                $_SESSION['locked_until'] = time() + $sec['lockout_seconds'];
                $_SESSION['login_attempts'] = 0;
            }
            $uid = $user ? (int)$user['id_user'] : null;
            (new AuditLog())->record($uid, 'LOGIN_GAGAL', 'users', $uid, 'Username: ' . $username);
            return 'Username atau password salah.';
        }

        if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
            $userModel->updatePassword((int)$user['id_user'], password_hash($password, PASSWORD_DEFAULT));
        }

        session_regenerate_id(true);
        unset($_SESSION['login_attempts'], $_SESSION['locked_until']);
        $_SESSION['user'] = [
            'id'       => (int)$user['id_user'],
            'nama'     => $user['nama_lengkap'],
            'username' => $user['username'],
            'role'     => $user['role'],
        ];
        $userModel->touchLastLogin((int)$user['id_user']);
        (new AuditLog())->record((int)$user['id_user'], 'LOGIN', 'users', (int)$user['id_user'], 'Login berhasil');
        return null;
    }

    public static function check(): bool  { return isset($_SESSION['user']); }
    public static function user(): ?array { return $_SESSION['user'] ?? null; }
    public static function id(): ?int     { return $_SESSION['user']['id'] ?? null; }

    public static function hasRole(string ...$roles): bool
    {
        return self::check() && in_array($_SESSION['user']['role'], $roles, true);
    }

    public static function logout(): void
    {
        if (self::check()) {
            (new AuditLog())->record(self::id(), 'LOGOUT', 'users', self::id(), 'Logout');
        }
        self::destroy();
    }

    private static function destroy(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }
}
