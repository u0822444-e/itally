<?php
// Run once after importing schema: php database/seed.php (from project root)
require __DIR__ . '/../app/bootstrap.php';
$pdo = db();
$tenant = $pdo->query("SELECT id FROM tenants WHERE slug='demo-retail' LIMIT 1")->fetch();
if (!$tenant) { die("Import schema.sql first.\n"); }
$hash = password_hash('password', PASSWORD_DEFAULT);
$stmt = $pdo->prepare("UPDATE users SET password_hash=? WHERE email='admin@itally.local' AND tenant_id=?");
$stmt->execute([$hash, $tenant['id']]);
echo "Demo password hash updated. Login: admin@itally.local / password\n";
