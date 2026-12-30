<?php
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function input(array $src, string $k): string { return is_string($src[$k] ?? null) ? trim($src[$k]) : ''; }
function stop(int $code, string $msg): never { http_response_code($code); exit("$code - $msg"); }
function go(string $url): never { header("Location: $url"); exit; }
function db(): PDO {
    static $db;
    require_once __DIR__.'/Database.php';
    $db ??= new Database(require __DIR__.'/../../config/config.php');
    return $db->pdo();
}
function q(string $sql, array $p = []): PDOStatement { $s = db()->prepare($sql); $s->execute($p); return $s; }
class Csrf {
    static function token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
    static function field(): string { return '<input type="hidden" name="csrf" value="'.self::token().'">'; }
    static function verify(): void { if (!hash_equals(self::token(), input($_POST,'csrf'))) stop(403,'Token CSRF tidak valid. Muat ulang halaman.'); }
}
class Auth {
    static function user(): ?array { return $_SESSION['user'] ?? null; }
    static function is(string ...$r): bool { return in_array(self::user()['role'] ?? '', $r, true); }
    static function login(string $name, string $pass): ?string {
        if (time() < ($_SESSION['lock'] ?? 0)) return 'Terlalu banyak percobaan. Tunggu 60 detik.';
        $u = q('SELECT * FROM users WHERE username=:u AND is_active=1', ['u'=>$name])->fetch();
        if (!$u || !password_verify($pass, $u['password_hash'])) {
            if (($_SESSION['fail'] = ($_SESSION['fail'] ?? 0) + 1) >= 5) { $_SESSION['lock'] = time()+60; $_SESSION['fail'] = 0; }
            return 'Username atau password salah.';
        }
        session_regenerate_id(true);
        unset($u['password_hash']); $_SESSION['user'] = $u; unset($_SESSION['fail'], $_SESSION['lock']);
        return null;
    }
    static function logout(): void { $_SESSION = []; session_regenerate_id(true); }
}
