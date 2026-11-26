<?php
require_once __DIR__ . '/../app/bootstrap.php'; require_auth();
$user=current_user(); $settings=tenant_settings((int)$user['tenant_id']);
$brand=$settings['display_name'] ?: 'iTally';
if (($user['role'] ?? '') !== 'tenant_admin') { header('Location: '.base_url('dashboard')); exit; }
$today=date('F j, Y');
?><!doctype html><html lang="en"><head><link rel="icon" type="image/png" href="<?=base_url('assets/img/itally-logo.png')?>"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard · <?=h($brand)?></title>
<link href="<?=base_url('assets/vendor/bootstrap/bootstrap.min.css')?>" rel="stylesheet">
<link href="<?=base_url('assets/css/style.css')?>" rel="stylesheet">
<style>
/* ---- Tokens -------------------------------------------------------------- */
:root{
  --brand:<?=h($settings['primary_color']??'#0B5ED7')?>;
  --brand2:<?=h($settings['secondary_color']??'#0EA5E9')?>;

  /* High-contrast text tokens */
  --ink:#0A1C36;        
  --ink-2:#263952;      
  --muted:#4A5F78;      
  --faint:#66788F;      

  --line:#CBD9E6;       
  --line-2:#E2EAF2;     
  --surface:#FFFFFF;
  --canvas-a:#F4F8FC;
  --canvas-b:#F8FAFC;

  --ok:#05663B; --ok-bg:#DDF5E8;
  --bad:#9F1C13; --bad-bg:#FCE4E2;
  --neu:#3F526B; --neu-bg:#E9EFF6;

  --s1:4px; --s2:8px; --s3:12px; --s4:16px; --s5:20px; --s6:24px; --s7:32px; --s8:40px;
  --r-sm:10px; --r-md:14px; --r-lg:18px;
  --shadow:0 1px 2px rgba(24,70,120,.03);
}

/* ---- Base ---------------------------------------------------------------- */
*{box-sizing:border-box}
html,body{margin:0}
body{background:var(--canvas-b);color:var(--ink);font-size:14px;line-height:1.5}
.admin-body{
  background:linear-gradient(180deg,var(--canvas-a) 0,var(--canvas-b) 420px);
  min-height:100vh;
  -webkit-font-smoothing:antialiased;
}

/* ---- Topbar ------------------------------------------------------------- */
.topbar{position:sticky;top:0;z-index:30;background:var(--surface);border-bottom:1px solid var(--line)}
.topbar-inner{max-width:1520px;margin:auto;padding:var(--s3) var(--s6);display:flex;align-items:center;gap:var(--s6)}
.topbar-brand{display:inline-flex;align-items:center;flex:none}
.topbar-brand img{height:34px;width:auto;max-width:170px}
.topbar-nav{display:flex;align-items:center;gap:var(--s2);flex:1;overflow-x:auto;padding:var(--s1) 0}
.topbar-nav a{display:inline-flex;align-items:center;padding:9px 14px;border-radius:var(--r-sm);color:var(--ink-2);font-size:14px;font-weight:600;text-decoration:none;white-space:nowrap;line-height:1.25}
.topbar-nav a:hover{background:#EEF5FC}
.topbar-nav a.active{background:#DEEDFB;color:var(--brand)}
.topbar-actions{display:flex;align-items:center;gap:var(--s3);flex:none}
.topbar-date{font-size:13px;color:var(--muted);font-weight:600;white-space:nowrap}
.profile-button{display:flex;align-items:center;gap:var(--s2);border:1px solid var(--line);background:var(--surface);border-radius:var(--r-md);padding:6px 12px 6px 6px;font-weight:600;color:var(--ink-2);font-size:13.5px}
.avatar{width:30px;height:30px;border-radius:50%;display:inline-grid;place-items:center;background:#CFE6FA;color:#074A87;font-weight:700;font-size:13px;line-height:1}
@media(max-width:900px){.topbar-inner{padding:var(--s3) var(--s5);gap:var(--s3);flex-wrap:wrap}.topbar-nav{order:3;width:100%;flex:0 0 100%}.topbar-date{display:none}}
@media(max-width:575px){.topbar-inner{padding:var(--s3) var(--s4)}}

/* ---- Main shell ---------------------------------------------------------- */
.admin-main{max-width:1520px;margin:auto;padding:var(--s7) var(--s6) var(--s8)}
@media(max-width:900px){.admin-main{padding:var(--s6) var(--s5) var(--s7)}}
@media(max-width:575px){.admin-main{padding:var(--s5) var(--s4) var(--s6)}}

/* ---- Page header -------------------------------------------------------- */
.page-head{margin-bottom:var(--s6)}
.page-head h1{font-size:28px;line-height:1.2;font-weight:750;letter-spacing:-.035em;margin:0;color:var(--ink)}

/* ---- KPI Cards (Primary Metrics) ---------------------------------------- */
/* Top label, massive value, bottom-right delta */
.kpi{
  background:var(--surface);
  border:1px solid var(--line);
  border-radius:var(--r-lg);
  padding:var(--s5);
  box-shadow:var(--shadow);
  height:100%;
  display:flex;flex-direction:column;gap:var(--s2);
}
.kpi-label{
  font-size:12px;color:var(--muted);font-weight:650;
  letter-spacing:.04em;text-transform:uppercase;
}
.kpi-main{display:flex;align-items:baseline;justify-content:space-between;gap:var(--s3);margin-top:auto}
.kpi-value{
  font-size:36px;line-height:1;font-weight:760;
  letter-spacing:-.04em;color:var(--ink);
}
.kpi-value .unit{font-size:16px;font-weight:600;color:var(--faint);margin-right:2px}
.kpi-delta{
  display:inline-flex;align-items:center;gap:var(--s1);
  font-size:12.5px;font-weight:700;
}
.kpi-delta.up{color:var(--ok)}
.kpi-delta.down{color:var(--bad)}
.kpi-delta.flat{color:var(--neu)}
.kpi-delta .trend-arrow{font-size:16px;line-height:1;font-weight:800}
.kpi-delta .vs{font-weight:500;color:var(--faint)}

/* ---- Secondary Stat Strip (supporting ratios) --------------------------- */
/* Solid light blocks, smaller typography, no heavy borders */
.stat-strip{display:grid;grid-template-columns:repeat(4,1fr);gap:var(--s4);margin-top:var(--s4)}
.stat-cell{
  background:#EEF4FA; /* Solid background instead of white outlined card */
  border:1px solid transparent;
  border-radius:var(--r-md);
  padding:var(--s3) var(--s4);
  display:flex;align-items:baseline;justify-content:space-between;gap:var(--s3);
}
.stat-cell .s-value{font-size:18px;font-weight:750;color:var(--ink);letter-spacing:-.02em;line-height:1.1;flex:none}
.stat-cell .s-label{font-size:12px;font-weight:600;color:var(--muted);text-align:right;order:2;line-height:1.3}
@media(max-width:900px){.stat-strip{grid-template-columns:repeat(2,1fr)}}
@media(max-width:575px){.stat-strip{grid-template-columns:1fr}}

/* ---- Panels (Charts & Tables) ------------------------------------------- */
.dashboard-panel{
  background:var(--surface);
  border:1px solid var(--line);
  border-radius:var(--r-lg);
  padding:var(--s6);
  box-shadow:var(--shadow);
  height:100%;
  display:flex;flex-direction:column;gap:var(--s5);
}
.panel-head{display:flex;justify-content:space-between;align-items:center;gap:var(--s3)}
.panel-title{font-size:17px;line-height:1.3;font-weight:750;color:var(--ink);margin:0;letter-spacing:-.01em}
.panel-link{font-size:13px;font-weight:650;color:var(--brand);text-decoration:none;white-space:nowrap}
.panel-link:hover{text-decoration:underline}
@media(max-width:575px){.dashboard-panel{padding:var(--s5)}}

/* ---- Chart -------------------------------------------------------------- */
.chart-wrap{height:260px;position:relative}
.chart-wrap svg{width:100%;height:100%;display:block}

/* ---- Payment mix -------------------------------------------------------- */
.pay-list{display:grid;gap:var(--s3);margin:0}
.pay-row{display:grid;grid-template-columns:10px 1fr auto;gap:var(--s3);align-items:center;font-size:13.5px;color:var(--ink-2)}
.pay-dot{width:10px;height:10px;border-radius:50%;background:var(--brand)}
.pay-row strong{color:var(--ink);font-weight:700}
.share-cells{display:grid;grid-template-columns:1fr 1fr;gap:var(--s3)}
/* Override the stat-cell in payment mix to match the solid blocks */
.share-cells .stat-cell{background:#F2F7FC;border-color:transparent}

/* ---- Tables ------------------------------------------------------------- */
.table-lite{width:100%;border-collapse:collapse;font-size:13px}
.table-lite th{
  background:#EEF4FA;color:#3E5570;font-weight:700;
  padding:11px 12px;text-align:left;white-space:nowrap;
  font-size:11.5px;letter-spacing:.03em;text-transform:uppercase;
  border-bottom:1px solid var(--line);
}
.table-lite td{border-bottom:1px solid var(--line-2);padding:12px;color:var(--ink-2)}
.table-lite tr:last-child td{border-bottom:0}
.table-lite td.empty{text-align:center;color:var(--faint);padding:var(--s7) var(--s4);font-size:13px}

/* ---- Notices ------------------------------------------------------------ */
.demo-notice{font-size:12.5px;line-height:1.55;color:var(--muted);background:#F1F6FB;border:1px solid var(--line-2);padding:var(--s3) var(--s4);border-radius:var(--r-md)}

/* ---- Numeric alignment -------------------------------------------------- */
.kpi-value,.s-value,.pay-row strong,.table-lite td{font-variant-numeric:tabular-nums}

/* ---- Grid + spacing utilities ------------------------------------------- */
.row{margin-left:-8px;margin-right:-8px}
.row > *{padding-left:8px;padding-right:8px}
.g-3{row-gap:16px}
.mb-3{margin-bottom:var(--s4)!important}
.mb-4{margin-bottom:var(--s6)!important}
.mt-3{margin-top:var(--s4)!important}
.mt-4{margin-top:var(--s6)!important}

@media(max-width:600px){.stat-strip{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}.stat-cell{padding:12px 14px;border-radius:12px}.s-value{font-size:18px}.s-label{font-size:11px}.dashboard-panel{padding:16px}.panel-head{flex-wrap:wrap}.chart-wrap{overflow-x:auto}.chart-wrap svg{min-width:480px}}


/* Explicit mobile grid for primary dashboard KPI cards */
@media (max-width:575px){
  .dashboard-kpi-grid{
    display:grid !important;
    grid-template-columns:repeat(2,minmax(0,1fr)) !important;
    gap:12px !important;
    margin-left:0 !important;
    margin-right:0 !important;
  }
  .dashboard-kpi-grid > .col-sm-6{
    width:auto !important;
    max-width:none !important;
    flex:none !important;
    min-width:0 !important;
    padding:0 !important;
  }
  .dashboard-kpi-grid .kpi{
    min-width:0;
    min-height:124px;
    padding:15px;
  }
  .dashboard-kpi-grid .kpi-value{
    font-size:clamp(24px,7vw,30px);
  }
  .dashboard-kpi-grid .kpi-main{
    flex-wrap:wrap;
    gap:6px;
  }
}
</style></head>
<body class="admin-body">

<?php $activePage='dashboard'; require __DIR__.'/../app/views/components/topbar.php'; ?>

<main class="admin-main">

  <div class="page-head">
    <h1>Good day, <?=h($user['name'])?>!</h1>
  </div>

  <!-- Primary KPIs: Label Top, Huge Number, Delta Bottom-Right -->
  <div class="row g-3 mb-3 dashboard-kpi-grid">
    <div class="col-sm-6 col-xl-3">
      <div class="kpi">
        <div class="kpi-label">Sales today</div>
        <div class="kpi-main">
          <div class="kpi-value"><span class="unit">₱</span>0.00</div>
          <div class="kpi-delta flat"><span class="trend-arrow">↔</span> 0.0%</div>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="kpi">
        <div class="kpi-label">Transactions</div>
        <div class="kpi-main">
          <div class="kpi-value">0</div>
          <div class="kpi-delta flat"><span class="trend-arrow">↔</span> 0.0%</div>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="kpi">
        <div class="kpi-label">Avg. basket</div>
        <div class="kpi-main">
          <div class="kpi-value"><span class="unit">₱</span>0.00</div>
          <div class="kpi-delta flat"><span class="trend-arrow">↔</span> 0.0%</div>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="kpi">
        <div class="kpi-label">Low-stock share</div>
        <div class="kpi-main">
          <div class="kpi-value">0%</div>
          <div class="kpi-delta flat"><span class="trend-arrow">↔</span> 0.0%</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Secondary Ratios: Solid colored blocks to create hierarchy without borders -->
  <div class="stat-strip">
    <div class="stat-cell"><div class="s-value">—</div><div class="s-label">Gross margin</div></div>
    <div class="stat-cell"><div class="s-value">0.0%</div><div class="s-label">Refund rate</div></div>
    <div class="stat-cell"><div class="s-value">0.0%</div><div class="s-label">Discount rate</div></div>
    <div class="stat-cell"><div class="s-value">—</div><div class="s-label">Stock turn</div></div>
  </div>

  <!-- Chart + payment mix (Chart Dominates) -->
  <div class="row g-3 mt-4 mb-3">
    <div class="col-xl-8">
      <section class="dashboard-panel">
        <div class="panel-head">
          <h2 class="panel-title">Sales overview</h2>
          <select class="form-select form-select-sm" style="width:auto"><option>7 days</option><option>30 days</option><option>This month</option></select>
        </div>
        <div class="chart-wrap">
          <svg viewBox="0 0 720 250" preserveAspectRatio="none" aria-label="Empty sales chart">
            <defs>
              <linearGradient id="area" x1="0" x2="0" y1="0" y2="1">
                <stop offset="0" stop-color="#0EA5E9" stop-opacity=".20"/>
                <stop offset="1" stop-color="#0EA5E9" stop-opacity="0"/>
              </linearGradient>
            </defs>
            <?php for($i=0;$i<5;$i++){?>
              <line x1="45" y1="<?=30+$i*42?>" x2="700" y2="<?=30+$i*42?>" stroke="#E4ECF4" stroke-width="1"/>
            <?php }?>
            <line x1="45" y1="30" x2="45" y2="198" stroke="#E4ECF4"/>
            <path d="M45 198 L140 198 L235 198 L330 198 L425 198 L520 198 L615 198 L700 198 L700 198 L45 198 Z" fill="url(#area)"/>
            <path d="M45 198 L140 198 L235 198 L330 198 L425 198 L520 198 L615 198 L700 198" stroke="#0EA5E9" stroke-width="3" fill="none"/>
            <?php for($i=0;$i<7;$i++){?>
              <text x="<?=45+$i*109?>" y="225" fill="#66788F" font-size="11" text-anchor="middle"><?=date('M j',strtotime('-'.(6-$i).' days'))?></text>
            <?php }?>
            <text x="8" y="35" fill="#66788F" font-size="11">₱</text>
            <text x="8" y="198" fill="#66788F" font-size="11">₱0</text>
          </svg>
        </div>
        <div class="demo-notice">Sales chart will populate once the sales and transaction modules are connected.</div>
      </section>
    </div>
    <div class="col-xl-4">
      <section class="dashboard-panel">
        <div class="panel-head"><h2 class="panel-title">Payment mix</h2></div>
        <div class="pay-list">
          <div class="pay-row"><span class="pay-dot"></span><span>Cash</span><strong>0.0%</strong></div>
          <div class="pay-row"><span class="pay-dot" style="background:#38BDF8"></span><span>Digital payment</span><strong>0.0%</strong></div>
          <div class="pay-row"><span class="pay-dot" style="background:#A5DFF8"></span><span>Other</span><strong>0.0%</strong></div>
        </div>
        <div class="share-cells">
          <div class="stat-cell"><div class="s-value">0.0%</div><div class="s-label">Cash share</div></div>
          <div class="stat-cell"><div class="s-value">0.0%</div><div class="s-label">Digital share</div></div>
        </div>
      </section>
    </div>
  </div>

  <!-- Tables -->
  <div class="row g-3">
    <div class="col-xl-6">
      <section class="dashboard-panel">
        <div class="panel-head">
          <h2 class="panel-title">Low-stock products</h2>
          <a href="#" class="panel-link">View all</a>
        </div>
        <div class="table-responsive">
          <table class="table-lite">
            <thead><tr><th>Product</th><th>SKU</th><th>Stock</th><th>Reorder level</th><th>Status</th></tr></thead>
            <tbody><tr><td colspan="5" class="empty">No inventory data yet.</td></tr></tbody>
          </table>
        </div>
      </section>
    </div>
    <div class="col-xl-6">
      <section class="dashboard-panel">
        <div class="panel-head">
          <h2 class="panel-title">Recent transactions</h2>
          <a href="#" class="panel-link">View all</a>
        </div>
        <div class="table-responsive">
          <table class="table-lite">
            <thead><tr><th>Reference</th><th>Date &amp; time</th><th>Payment</th><th>Amount</th><th>Status</th></tr></thead>
            <tbody><tr><td colspan="5" class="empty">No transactions yet.</td></tr></tbody>
          </table>
        </div>
      </section>
    </div>
  </div>

  <div class="demo-notice mt-4">This dashboard is an initial UI foundation. Metrics display zero because sales, products, inventory, and transaction tables have not yet been implemented.</div>
</main>
<script src="<?=base_url('assets/js/offline-ui.js')?>"></script>
</body></html>