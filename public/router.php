<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';
$path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
$base = trim(parse_url($config['app']['base_url'] ?? '/itally/public', PHP_URL_PATH), '/');
if ($base && str_starts_with($path, $base)) $path = trim(substr($path, strlen($base)), '/');
$route = $path ?: '';
$routes = ['' => 'index.php', 'login' => 'login.php', 'dashboard' => 'dashboard.php', 'sales'=>'sales.php', 'products'=>'products.php', 'settings' => 'settings.php', 'logout' => 'logout.php'];
if (!isset($routes[$route])) { http_response_code(404); echo '404 - Page not found'; exit; }
require __DIR__ . '/' . $routes[$route];
