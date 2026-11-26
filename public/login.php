<?php
require_once __DIR__ . '/../app/bootstrap.php';
if (current_user()) { header('Location: ' . base_url('dashboard')); exit; }
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $email=trim($_POST['email'] ?? '');
    $password=$_POST['password'] ?? '';
    $stmt=db()->prepare("SELECT u.*,t.name AS tenant_name,t.status AS tenant_status FROM users u JOIN tenants t ON t.id=u.tenant_id WHERE u.email=? AND u.status='active' LIMIT 1");
    $stmt->execute([$email]); $user=$stmt->fetch();
    if ($user && $user['tenant_status']==='active' && password_verify($password,$user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user']=['id'=>$user['id'],'tenant_id'=>$user['tenant_id'],'branch_id'=>$user['branch_id'],'name'=>$user['name'],'email'=>$user['email'],'role'=>$user['role'],'tenant_name'=>$user['tenant_name']];
        header('Location: '.base_url('dashboard')); exit;
    }
    $error='Invalid credentials or inactive workspace.';
}
?><!doctype html>
<html lang="en"><head><link rel="icon" type="image/png" href="<?=base_url('assets/img/itally-logo.png')?>">
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Sign in · iTally</title><link href="<?=base_url("assets/vendor/bootstrap/bootstrap.min.css")?>" rel="stylesheet"><link href="<?=base_url('assets/css/style.css')?>" rel="stylesheet"></head>
<body class="auth-page">
<div class="auth-shell">
  <section class="auth-showcase">
    <div class="showcase-pattern"></div>
    <div class="showcase-content">
      <img class="showcase-logo" src="<?=base_url('assets/img/itally-wordmark.png')?>" alt="iTally">
      <p class="showcase-tagline">Retail, made simpler.</p>
      <div class="showcase-visual" aria-hidden="true">
        <div class="visual-orbit orbit-one"></div><div class="visual-orbit orbit-two"></div>
        <div class="visual-card card-sales"><span class="visual-label">SALES OVERVIEW</span><div class="visual-bars"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div><span class="visual-caption">Track your business at a glance</span></div>
        <div class="visual-card card-stock"><div class="stock-icon">▦</div><div><b>Inventory</b><small>Stay organized</small></div></div>
        <div class="visual-card card-checkout"><div class="checkout-icon">✓</div><div><b>Checkout</b><small>Fast & simple</small></div></div>
        <div class="visual-spark spark-a">✦</div><div class="visual-spark spark-b">✦</div>
      </div>
      <div class="showcase-copy"><h2>Everything your store needs.</h2><p>Manage sales, inventory and daily operations from one workspace.</p></div>
    </div>
    <div class="showcase-footer">A smarter way to run retail.</div>
  </section>
  <section class="auth-form-panel">
    <div class="auth-form-inner">
      <div class="form-brand-mobile"><img src="<?=base_url('assets/img/itally-wordmark.png')?>" alt="iTally"></div>
      <div class="welcome-heading"><h1>Welcome back</h1><p>Sign in to your workspace</p></div>
      <?php if($error):?><div class="alert alert-danger"><?=h($error)?></div><?php endif;?>
      <form method="post"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
        <div class="mb-3"><label class="form-label">Email address</label><div class="input-icon-wrap"><span class="input-symbol" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 6h16a1.5 1.5 0 0 1 1.5 1.5v9A1.5 1.5 0 0 1 20 18H4a1.5 1.5 0 0 1-1.5-1.5v-9A1.5 1.5 0 0 1 4 6Z"/><path d="m3 7 9 7 9-7"/></svg></span><input class="form-control" type="email" name="email" required autocomplete="username" placeholder="you@business.com"></div></div>
        <div class="mb-2"><label class="form-label">Password</label><div class="input-icon-wrap"><span class="input-symbol" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="4.5" y="10" width="15" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/></svg></span><input class="form-control" type="password" name="password" required autocomplete="current-password" placeholder="Enter your password"></div></div>
        <div class="text-end mb-4"><span class="forgot-note">Forgot your password?</span></div>
        <button class="btn btn-primary auth-submit w-100">Sign in</button>
      </form>
      <div class="auth-bottom-note"><span class="auth-dot"></span> Secure workspace access</div>
    </div>
    <div class="auth-corner-art" aria-hidden="true"><span>▦</span><span>⌁</span><span>▤</span></div>
  </section>
</div>
</body></html>
