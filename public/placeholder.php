<?php
require_once __DIR__.'/../app/bootstrap.php'; require_auth();
$user=current_user(); $settings=tenant_settings((int)$user['tenant_id']);
if(($user['role']??'')!=='tenant_admin'){header('Location: '.base_url('dashboard'));exit;}
$brand=$settings['display_name'] ?: 'iTally';
$module=$_GET['module']??'Module'; $route=strtolower($module); $today=date('F j, Y');
$activePage=in_array($route,['products','inventory','users','reports'],true)?$route:'';
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="icon" href="<?=base_url('assets/img/itally-logo.png')?>"><title><?=h($module)?> · <?=h($brand)?></title><link rel="stylesheet" href="<?=base_url('assets/vendor/bootstrap/bootstrap.min.css')?>"><link rel="stylesheet" href="<?=base_url('assets/css/style.css')?>"><style>body{margin:0;background:#f8fafc;color:#10243e;font-family:inherit}.module-main{max-width:1520px;margin:auto;padding:32px 24px}.module-panel{background:#fff;border:1px solid #dce6f0;border-radius:16px;padding:24px}.module-main h1{font-size:28px;font-weight:750;margin:0 0 8px}.module-panel p{color:#526983;margin:0}.module-note{margin-top:20px;padding:14px 16px;background:#f1f6fb;border:1px solid #e2eaf2;border-radius:12px;color:#526983}@media(max-width:575px){.module-main{padding:22px 16px}.module-panel{padding:18px}}</style></head><body>
<?php require __DIR__.'/../app/views/components/topbar.php'; ?>
<main class="module-main"><h1><?=h($module)?></h1><section class="module-panel"><p>The <?=h(strtolower($module))?> module is not yet implemented. This placeholder page keeps navigation functional while the module is being developed.</p><div class="module-note"><strong>Coming next:</strong> This module will be connected to iTally's database and workflows as it is built.</div></section></main>
<script src="<?=base_url('assets/js/offline-ui.js')?>"></script></body></html>
