<?php
declare(strict_types=1);
$config = require __DIR__ . '/../config/config.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
function db(): PDO {
    global $config;
    static $pdo = null;
    if ($pdo === null) {
        $d = $config['db'];
        $pdo = new PDO(
            "mysql:host={$d['host']};dbname={$d['name']};charset={$d['charset']}",
            $d['user'], $d['pass'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
    }
    return $pdo;
}
function h(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
function base_url(string $path=''): string {
    global $config;
    return rtrim($config['app']['base_url'],'/') . '/' . ltrim($path,'/');
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    $token = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
        http_response_code(403); exit('Invalid request token.');
    }
}
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_auth(): void {
    if (!current_user()) { header('Location: ' . base_url('login.php')); exit; }
}
function tenant_settings(int $tenantId): array {
    $stmt=db()->prepare('SELECT * FROM tenant_settings WHERE tenant_id=?');
    $stmt->execute([$tenantId]);
    return $stmt->fetch() ?: [];
}
function flash(string $message, string $type='success'): void { $_SESSION['flash']=['message'=>$message,'type'=>$type]; }
function get_flash(): ?array { $f=$_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }
