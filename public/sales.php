<?php
require_once __DIR__.'/../app/bootstrap.php'; require_auth();
$user=current_user(); $settings=tenant_settings((int)$user['tenant_id']);
if(($user['role']??'')!=='tenant_admin'){header('Location: '.base_url('dashboard'));exit;}
$brand=$settings['display_name']??'iTally';
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="icon" href="<?=base_url('assets/img/itally-logo.png')?>"><title>Sales · <?=h($brand)?></title><link rel="stylesheet" href="<?=base_url('assets/vendor/bootstrap/bootstrap.min.css')?>"><link rel="stylesheet" href="<?=base_url('assets/css/style.css')?>"><style>
:root{--ink:#0A1C36;--ink-2:#263952;--muted:#4A5F78;--line:#CBD9E6;--line-2:#E2EAF2;--surface:#fff;--canvas:#F8FAFC;--brand:#2563eb;--r-sm:10px;--r-md:14px;--r-lg:18px}
*{box-sizing:border-box}html{scrollbar-gutter:stable}body{margin:0;background:var(--canvas);color:var(--ink);font-size:14px;line-height:1.5;overflow-x:hidden}
.topbar{position:sticky;top:0;z-index:30;background:#fff;border-bottom:1px solid var(--line)}
.topbar-inner{max-width:1520px;margin:auto;padding:12px 24px;display:flex;align-items:center;gap:24px}
.topbar-brand{display:inline-flex;align-items:center;flex:none}.topbar-brand img{height:34px;width:auto;max-width:170px}
.topbar-nav{display:flex;align-items:center;gap:8px;flex:1;overflow-x:auto;padding:4px 0}
.topbar-nav a{display:inline-flex;align-items:center;padding:9px 14px;border-radius:10px;color:var(--ink-2);font-size:14px;font-weight:600;text-decoration:none;white-space:nowrap;line-height:1.25}
.topbar-nav a:hover{background:#eef5fc}.topbar-nav a.active{background:#deedfb;color:var(--brand)}
.topbar-actions{display:flex;align-items:center;gap:12px;flex:none}.topbar-date{font-size:13px;color:var(--muted);font-weight:600;white-space:nowrap}
.profile-button{display:flex;align-items:center;gap:8px;border:1px solid var(--line);background:#fff;border-radius:14px;padding:6px 12px 6px 6px;font-weight:600;color:var(--ink-2);font-size:13.5px}
.avatar{width:30px;height:30px;border-radius:50%;display:inline-grid;place-items:center;background:#CFE6FA;color:#074A87;font-weight:700;font-size:13px}
.sales-main{max-width:1520px;margin:auto;padding:32px 24px 40px}
.page-head{display:flex;align-items:center;justify-content:space-between;gap:20px;margin-bottom:24px}
.page-head h1{font-size:28px;line-height:1.2;font-weight:750;letter-spacing:-.035em;margin:0;color:var(--ink)}
.kpi{background:#fff;border:1px solid var(--line);border-radius:18px;padding:20px;box-shadow:0 1px 2px rgba(24,70,120,.03);height:100%;display:flex;flex-direction:column;gap:8px}
.kpi-label{font-size:12px;color:var(--muted);font-weight:650;letter-spacing:.04em;text-transform:uppercase}
.kpi-value{font-size:36px;line-height:1;font-weight:760;letter-spacing:-.04em;color:var(--ink)}
.kpi-main{display:flex;align-items:baseline;gap:12px;margin-top:auto}.kpi-value .unit{font-size:16px;font-weight:600;color:#66788f;margin-right:2px}
.panel{background:#fff;border:1px solid var(--line);border-radius:18px;padding:24px;box-shadow:0 1px 2px rgba(24,70,120,.03)}
.panel-head{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:20px}
.panel-title{font-size:17px;line-height:1.3;font-weight:750;color:var(--ink);margin:0;letter-spacing:-.01em}
.filter-row{display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-bottom:16px}
.filter-row input,.filter-row select{border:1px solid var(--line);border-radius:10px;padding:10px 12px;background:#fff;color:var(--ink-2);min-height:42px}
.filter-row input[type="search"]{min-width:240px}
.btn-primary{background:var(--brand);color:#fff;border:0;border-radius:10px;padding:10px 16px;font-weight:650;min-height:42px}
.btn-primary:hover{background:#1d4ed8}
.btn-clear{display:inline-flex;align-items:center;gap:7px;background:#fff;border:1px solid #cbd9e6;color:#405670;border-radius:10px;padding:9px 14px;min-height:42px;font-weight:650;text-decoration:none}
.btn-clear:hover{background:#f1f6fb;border-color:#aebfd0;color:#163452}
.table-lite{width:100%;border-collapse:collapse;font-size:13px}
.table-lite th{background:#eef4fa;color:#3e5570;font-weight:700;padding:11px 12px;text-align:left;white-space:nowrap;font-size:11.5px;letter-spacing:.03em;text-transform:uppercase;border-bottom:1px solid var(--line)}
.table-lite td{border-bottom:1px solid var(--line-2);padding:12px;color:var(--ink-2)}
.table-lite tr:last-child td{border-bottom:0}.empty{text-align:center;color:#66788f;padding:42px 16px!important}
@media(max-width:900px){.topbar-inner{padding:12px 20px;gap:12px;flex-wrap:wrap}.topbar-nav{order:3;width:100%;flex:0 0 100%}.topbar-date{display:none}.sales-main{padding:24px 20px}.page-head{align-items:flex-start}}
@media(max-width:575px){.topbar-inner{padding:12px 16px}.sales-main{padding:20px 16px 28px}.page-head{flex-direction:column;align-items:stretch;margin-bottom:20px}.page-head h1{font-size:24px}.page-head .btn-primary{width:100%}.kpi{padding:16px}.kpi-value{font-size:30px}.panel{padding:16px}.panel-head{margin-bottom:16px}.filter-row{display:grid;grid-template-columns:1fr 1fr;gap:8px}.filter-row input[type="search"],.filter-row select{grid-column:1/-1;width:100%;min-width:0}.filter-row input,.filter-row select,.filter-row button{width:100%}.table-lite th,.table-lite td{padding:10px;font-size:12px}}

/* Explicit mobile KPI grid -- avoids Bootstrap row/column stacking */
@media (max-width:575px){
 .sales-kpi-grid{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:12px!important;margin:0 0 1.5rem!important;width:100%!important;}
 .sales-kpi-grid>*{width:auto!important;max-width:none!important;flex:none!important;min-width:0!important;padding:0!important;margin:0!important;}
 .sales-kpi-grid .kpi{height:100%;min-height:118px;padding:15px!important;}
 .sales-kpi-grid .kpi-value{font-size:clamp(23px,7vw,29px)!important;overflow-wrap:anywhere;}
 .sales-kpi-grid .kpi-main{flex-wrap:wrap;gap:6px;}
}

</style></head><body>
<header class="topbar"><div class="topbar-inner"><a class="topbar-brand" href="<?=base_url('dashboard')?>"><img src="<?=base_url('assets/img/itally-wordmark.png')?>" alt="<?=h($brand)?>"></a><nav class="topbar-nav"><a href="<?=base_url('dashboard')?>">Dashboard</a><a class="active" href="<?=base_url('sales')?>">Sales</a><a href="<?=base_url('products')?>">Products</a><a href="<?=base_url('inventory')?>">Inventory</a><a href="<?=base_url('users')?>">Users</a><a href="<?=base_url('reports')?>">Reports</a></nav><div class="topbar-actions"><span class="topbar-date"><?=date('F j, Y')?></span><div class="dropdown"><button class="profile-button dropdown-toggle" id="profileBtn"><span class="avatar"><?=strtoupper(substr($user['name']??'L',0,1))?></span><?=h($user['name'])?> ▾</button><ul class="dropdown-menu dropdown-menu-end"><li><a class="dropdown-item" href="<?=base_url('settings')?>">Workspace settings</a></li><li><a class="dropdown-item" href="<?=base_url('account')?>">My account</a></li><li><hr class="dropdown-divider"></li><li><a class="dropdown-item text-danger" href="<?=base_url('logout')?>">Logout</a></li></ul></div></div></div></header>
<main class="sales-main"><div class="page-head"><h1>Sales</h1><button class="btn-primary" type="button" onclick="alert('The POS checkout module will be built next.')">Open POS</button></div>
<div class="row g-3 mb-4 sales-kpi-grid"><div class="col-sm-6 col-xl-3"><section class="kpi"><div class="kpi-label">Sales today</div><div class="kpi-main"><div class="kpi-value"><span class="unit">₱</span>0.00</div></div></section></div><div class="col-sm-6 col-xl-3"><section class="kpi"><div class="kpi-label">Transactions</div><div class="kpi-main"><div class="kpi-value">0</div></div></section></div><div class="col-sm-6 col-xl-3"><section class="kpi"><div class="kpi-label">Average basket</div><div class="kpi-main"><div class="kpi-value"><span class="unit">₱</span>0.00</div></div></section></div><div class="col-sm-6 col-xl-3"><section class="kpi"><div class="kpi-label">Voided / refunded</div><div class="kpi-main"><div class="kpi-value">0</div></div></section></div></div>
<section class="panel"><div class="panel-head"><h2 class="panel-title">Transaction history</h2></div><div class="filter-row"><input type="search" id="salesSearch" placeholder="Search reference or cashier" aria-label="Search reference or cashier"><select id="salesStatus" aria-label="Status"><option value="">All statuses</option><option>Completed</option><option>Refunded</option><option>Voided</option></select><input type="date" id="salesStart" aria-label="Start date"><input type="date" id="salesEnd" aria-label="End date"><button class="btn-primary" type="button" onclick="alert('Filters will work once transaction data is connected.')">Filter</button><button type="button" class="btn-clear" id="clearFilters">Clear filters</button></div><div class="table-responsive"><table class="table-lite"><thead><tr><th>Reference</th><th>Date &amp; time</th><th>Cashier</th><th>Items</th><th>Payment</th><th>Total</th><th>Status</th></tr></thead><tbody><tr><td colspan="7" class="empty">No transactions to display yet.</td></tr></tbody></table></div></section></main>
<script src="<?=base_url('assets/js/offline-ui.js')?>"></script><script>document.getElementById('profileBtn').addEventListener('click',function(){this.nextElementSibling.classList.toggle('show')});document.addEventListener('click',e=>{const m=document.querySelector('.dropdown-menu');if(m&&!e.target.closest('.dropdown'))m.classList.remove('show')});document.getElementById('clearFilters').addEventListener('click',()=>{document.getElementById('salesSearch').value='';document.getElementById('salesStatus').value='';document.getElementById('salesStart').value='';document.getElementById('salesEnd').value=''});</script></body></html>
