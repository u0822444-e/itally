<?php
// Shared iTally top navigation. Caller defines $user, $brand, and optionally $activePage.
$activePage = $activePage ?? '';
$today = $today ?? date('F j, Y');
$navItems = [
 ['dashboard','Dashboard'], ['sales','Sales'], ['products','Products'],
 ['inventory','Inventory'], ['users','Users'], ['reports','Reports']
];
?>
<header class="topbar">
 <div class="topbar-inner">
  <a class="topbar-brand" href="<?=base_url('dashboard')?>"><img src="<?=base_url('assets/img/itally-wordmark.png')?>" alt="<?=h($brand)?>"></a>
  <nav class="topbar-nav" aria-label="Main navigation">
   <?php foreach($navItems as [$route,$label]): ?>
    <a class="<?=($activePage===$route?'active':'')?>" href="<?=base_url($route)?>"><?=$label?></a>
   <?php endforeach; ?>
  </nav>
  <div class="topbar-actions">
   <span class="topbar-date"><?=h($today)?></span>
   <div class="dropdown">
    <button type="button" class="profile-button dropdown-toggle" aria-expanded="false"><span class="avatar"><?=h(strtoupper(substr($user['name']??'U',0,1)))?></span><?=h($user['name']??'User')?></button>
    <ul class="dropdown-menu dropdown-menu-end">
     <li><a class="dropdown-item" href="<?=base_url('settings')?>">Workspace settings</a></li>
     <li><a class="dropdown-item" href="<?=base_url('account')?>">My account</a></li>
     <li><hr class="dropdown-divider"></li>
     <li><a class="dropdown-item text-danger" href="<?=base_url('logout')?>">Logout</a></li>
    </ul>
   </div>
  </div>
 </div>
</header>
