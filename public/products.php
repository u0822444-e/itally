<?php
require_once __DIR__.'/../app/bootstrap.php'; require_auth();
$user=current_user(); $tenantId=(int)$user['tenant_id']; $settings=tenant_settings($tenantId);
$brand=$settings['display_name']??'iTally'; $symbol=$settings['currency_symbol']??'₱';
if(!in_array($user['role']??'', ['tenant_admin','inventory','cashier_inventory'],true)){http_response_code(403);exit('Access denied.');}
$notice=get_flash(); $errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf(); $action=$_POST['action']??'';
 if($action==='save'){
  $id=(int)($_POST['id']??0); $sku=trim($_POST['sku']??'');$barcode=trim($_POST['barcode']??'');$name=trim($_POST['name']??'');
  $desc=trim($_POST['description']??'');$unit=trim($_POST['unit']??'piece');$categoryName=trim($_POST['category']??'');
  $cost=(float)($_POST['cost_price']??0);$price=(float)($_POST['selling_price']??0);$status=$_POST['status']??'active';
  if(!$sku||!$name)$errors[]='SKU and product name are required.';
  if($cost<0||$price<0)$errors[]='Prices cannot be negative.';
  if(!in_array($status,['active','inactive']))$status='active';
  if(!$errors){
   try{
    $categoryId=null;
    if($categoryName){$c=db()->prepare('INSERT INTO product_categories(tenant_id,name) VALUES(?,?) ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id)');$c->execute([$tenantId,$categoryName]);$categoryId=(int)db()->lastInsertId();}
    if($id){$q=db()->prepare('UPDATE products SET category_id=?,sku=?,barcode=?,name=?,description=?,unit=?,cost_price=?,selling_price=?,status=? WHERE id=? AND tenant_id=?');$q->execute([$categoryId,$sku,$barcode?:null,$name,$desc?:null,$unit?:'piece',$cost,$price,$status,$id,$tenantId]);}
    else{$q=db()->prepare('INSERT INTO products(tenant_id,category_id,sku,barcode,name,description,unit,cost_price,selling_price,status) VALUES(?,?,?,?,?,?,?,?,?,?)');$q->execute([$tenantId,$categoryId,$sku,$barcode?:null,$name,$desc?:null,$unit?:'piece',$cost,$price,$status]);}
    flash('Product saved successfully.');header('Location: '.base_url('products'));exit;
   }catch(PDOException $e){$errors[]='Could not save product. SKU or barcode may already exist.';}
  }
 }
 elseif($action==='delete'){ $id=(int)($_POST['id']??0);$q=db()->prepare('DELETE FROM products WHERE id=? AND tenant_id=?');$q->execute([$id,$tenantId]);flash('Product deleted.');header('Location: '.base_url('products'));exit;}
}
$edit=null;if(isset($_GET['edit'])){$q=db()->prepare('SELECT p.*,c.name category_name FROM products p LEFT JOIN product_categories c ON c.id=p.category_id WHERE p.id=? AND p.tenant_id=?');$q->execute([(int)$_GET['edit'],$tenantId]);$edit=$q->fetch()?:null;}
$search=trim($_GET['q']??'');$statusFilter=$_GET['status']??'';
$sqlq='SELECT p.*,c.name category_name FROM products p LEFT JOIN product_categories c ON c.id=p.category_id WHERE p.tenant_id=?';$args=[$tenantId];
if($search){$sqlq.=' AND (p.name LIKE ? OR p.sku LIKE ? OR p.barcode LIKE ?)';$like='%'.$search.'%';array_push($args,$like,$like,$like);}
if(in_array($statusFilter,['active','inactive'])){$sqlq.=' AND p.status=?';$args[]=$statusFilter;}
$sqlq.=' ORDER BY p.name ASC';$q=db()->prepare($sqlq);$q->execute($args);$products=$q->fetchAll();
$countQ=db()->prepare("SELECT COUNT(*) total,SUM(status='active') active,SUM(status='inactive') inactive FROM products WHERE tenant_id=?");$countQ->execute([$tenantId]);$stats=$countQ->fetch();
$categoriesQ=db()->prepare('SELECT name FROM product_categories WHERE tenant_id=? ORDER BY name');$categoriesQ->execute([$tenantId]);$categoryNames=$categoriesQ->fetchAll(PDO::FETCH_COLUMN);
function product_input($value){return h((string)($value??''));}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Products · <?=h($brand)?></title><link rel="icon" href="<?=base_url('assets/img/itally-logo.png')?>"><link rel="stylesheet" href="<?=base_url('assets/vendor/bootstrap/bootstrap.min.css')?>"><link rel="stylesheet" href="<?=base_url('assets/css/style.css')?>"><link rel="stylesheet" href="<?=base_url('assets/css/products_nav.css')?>"><style>
html{scrollbar-gutter:stable}body{background:#f7f9fc;color:#132943;overflow-x:hidden}.products-wrap{max-width:1520px;margin:auto;padding:30px 24px 42px}.prod-head{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:22px}.prod-head h1{font-size:28px;font-weight:750;margin:0}.muted{color:#6c8097}.prod-card{background:white;border:1px solid #dce6f0;border-radius:16px;padding:20px;min-width:0}.prod-stat{font-size:25px;font-weight:750;margin-top:6px}.prod-label{font-size:13px;color:#71849a;font-weight:650}.prod-tools{display:flex;gap:10px;flex-wrap:wrap}.prod-tools input,.prod-tools select,.form-control,.form-select{border:1px solid #d5e1ec;border-radius:10px;padding:10px 12px}.prod-table{width:100%;border-collapse:collapse}.prod-table th{background:#f3f7fb;font-size:12px;text-transform:uppercase;color:#536983;letter-spacing:.03em;padding:12px}.prod-table td{padding:13px 12px;border-bottom:1px solid #edf1f5}.btn-primary{border-radius:10px;font-weight:650}.product-form-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}.form-field label{font-weight:650;font-size:13px;margin-bottom:6px}.product-form-grid .wide{grid-column:1/-1}.badge-status{border-radius:20px;padding:5px 9px;font-size:12px;font-weight:650}.badge-active{background:#e2f5e9;color:#17653b}.badge-inactive{background:#eef1f5;color:#58677a}@media(max-width:650px){.products-wrap{padding:20px 14px 28px}.prod-head{align-items:stretch;flex-direction:column}.prod-head h1{font-size:24px}.prod-head button{width:100%}.prod-card{padding:15px;border-radius:14px}.product-form-grid{grid-template-columns:1fr}.product-form-grid .wide{grid-column:auto}.prod-tools{display:grid;grid-template-columns:1fr 1fr}.prod-tools input:first-child{grid-column:1/-1}.prod-tools>*{width:100%}.prod-table th,.prod-table td{padding:10px;font-size:12px}.prod-table{min-width:850px}.table-responsive{overflow-x:auto}}

/* Product page hierarchy, balance and responsive refinements */
.products-wrap{padding-top:30px}
.prod-head{margin-bottom:24px}
.prod-head h1{letter-spacing:-.035em}
.prod-card{box-shadow:0 1px 2px rgba(16,48,80,.025)}
.prod-stat{font-size:30px;line-height:1.15}
.prod-label{font-size:12px;letter-spacing:.025em}
.prod-tools{align-items:center}
.prod-tools input{flex:1;min-width:230px}
.prod-tools select{min-width:140px}
.prod-tools .btn{min-height:42px;padding:10px 16px;font-weight:650;border-radius:10px}
.prod-tools .btn-light{border:1px solid #d5e1ec;background:#fff;color:#405670;display:inline-flex;align-items:center;justify-content:center;text-decoration:none}
.prod-tools .btn-light:hover{background:#f1f6fb;border-color:#b9c9d8}
.product-form-grid{gap:16px}
.form-field .form-control,.form-field .form-select{min-height:43px}
.form-field textarea{min-height:110px}
.product-layout{align-items:start}
@media(max-width:650px){
 .products-wrap{padding:20px 14px 28px}
 .prod-head{margin-bottom:20px}
 .prod-head h1{font-size:24px}
 .prod-head .btn{width:100%;min-height:44px}
 .prod-stat{font-size:26px}
 .prod-card{padding:16px}
 .prod-tools{grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}
 .prod-tools input:first-child,.prod-tools select{grid-column:1/-1}
 .prod-tools input,.prod-tools select,.prod-tools button,.prod-tools a{width:100%;min-width:0}
 .product-form-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
 .product-form-grid .wide{grid-column:1/-1}
 .form-field label{font-size:12px}
 .prod-table{min-width:850px}
}
@media(max-width:380px){.product-form-grid{grid-template-columns:1fr}.product-form-grid .wide{grid-column:auto}}

</style></head><body>
<?php $activePage="products"; require_once __DIR__."/../app/views/components/topbar.php"; ?>
<main class="products-wrap"><div class="prod-head"><div><h1>Products</h1></div><button class="btn btn-primary" type="button" onclick="document.getElementById('productForm').scrollIntoView({behavior:'smooth'})">+ Add product</button></div>
<?php if($notice):?><div class="alert alert-<?=h($notice['type'])?>"><?=h($notice['message'])?></div><?php endif;?><?php foreach($errors as $err):?><div class="alert alert-danger"><?=h($err)?></div><?php endforeach;?>
<div class="row g-3 mb-3"><div class="col-6 col-lg-4"><div class="prod-card"><div class="prod-label">Total products</div><div class="prod-stat"><?=number_format((int)($stats['total']??0))?></div></div></div><div class="col-6 col-lg-4"><div class="prod-card"><div class="prod-label">Active</div><div class="prod-stat"><?=number_format((int)($stats['active']??0))?></div></div></div><div class="col-6 col-lg-4"><div class="prod-card"><div class="prod-label">Inactive</div><div class="prod-stat"><?=number_format((int)($stats['inactive']??0))?></div></div></div></div>
<section class="prod-card mb-3"><form method="get" action="<?=base_url('products')?>" class="prod-tools"><input name="q" value="<?=h($search)?>" placeholder="Search name, SKU, barcode"><select name="status"><option value="">All statuses</option><option value="active" <?=$statusFilter==='active'?'selected':''?>>Active</option><option value="inactive" <?=$statusFilter==='inactive'?'selected':''?>>Inactive</option></select><button class="btn btn-primary">Search</button><a class="btn btn-light" href="<?=base_url('products')?>">↺ Clear filters</a></form></section>
<div class="row g-3 product-layout"><div class="col-12 col-xl-5"><section class="prod-card" id="productForm"><h2 style="font-size:18px;font-weight:750;margin-bottom:16px"><?=$edit?'Edit product':'Add product'?></h2><form method="post" action="<?=base_url('products')?>"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?=product_input($edit['id']??0)?>"><div class="product-form-grid">
<div class="form-field"><label>Product name *</label><input class="form-control" name="name" required value="<?=product_input($edit['name']??'')?>"></div><div class="form-field"><label>SKU *</label><input class="form-control" name="sku" required value="<?=product_input($edit['sku']??'')?>"></div>
<div class="form-field"><label>Barcode</label><input class="form-control" name="barcode" value="<?=product_input($edit['barcode']??'')?>"></div><div class="form-field"><label>Category</label><input class="form-control" name="category" list="categoryList" value="<?=product_input($edit['category_name']??'')?>"><datalist id="categoryList"><?php foreach($categoryNames as $cn):?><option value="<?=h($cn)?>"><?php endforeach;?></datalist></div>
<div class="form-field"><label>Unit</label><input class="form-control" name="unit" value="<?=product_input($edit['unit']??'piece')?>"></div><div class="form-field"><label>Status</label><select class="form-select" name="status"><option value="active" <?=($edit['status']??'active')==='active'?'selected':''?>>Active</option><option value="inactive" <?=($edit['status']??'')==='inactive'?'selected':''?>>Inactive</option></select></div>
<div class="form-field"><label>Cost price (<?=$symbol?>)</label><input class="form-control" type="number" step=".01" min="0" name="cost_price" value="<?=product_input($edit['cost_price']??0)?>"></div><div class="form-field"><label>Selling price (<?=$symbol?>)</label><input class="form-control" type="number" step=".01" min="0" name="selling_price" value="<?=product_input($edit['selling_price']??0)?>"></div>
<div class="form-field wide"><label>Description</label><textarea class="form-control" name="description" rows="3"><?=product_input($edit['description']??'')?></textarea></div></div><div class="d-flex gap-2 flex-wrap mt-3"><button class="btn btn-primary"><?=$edit?'Update product':'Save product'?></button><?php if($edit):?><a class="btn btn-light" href="<?=base_url('products')?>">Cancel edit</a><?php endif;?></div></form></section></div>
<div class="col-12 col-xl-7"><section class="prod-card"><div class="d-flex justify-content-between align-items-center mb-3"><h2 style="font-size:18px;font-weight:750;margin:0">Product catalog</h2><span class="muted small"><?=count($products)?> records</span></div><div class="table-responsive"><table class="prod-table"><thead><tr><th>Product</th><th>SKU</th><th>Category</th><th>Cost</th><th>Price</th><th>Status</th><th>Actions</th></tr></thead><tbody><?php if(!$products):?><tr><td colspan="7" class="text-center muted py-5">No products yet. Add your first product.</td></tr><?php else:foreach($products as $p):?><tr><td><strong><?=h($p['name'])?></strong><div class="small muted"><?=h($p['barcode']??'')?></div></td><td><?=h($p['sku'])?></td><td><?=h($p['category_name']??'—')?></td><td><?=h($symbol)?><?=number_format((float)$p['cost_price'],2)?></td><td><?=h($symbol)?><?=number_format((float)$p['selling_price'],2)?></td><td><span class="badge-status badge-<?=h($p['status'])?>"><?=ucfirst(h($p['status']))?></span></td><td><div class="d-flex gap-2"><a class="btn btn-sm btn-light" href="<?=base_url('products?edit='.$p['id'])?>">Edit</a><form method="post" onsubmit="return confirm('Delete this product?')" action="<?=base_url('products')?>"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=h((string)$p['id'])?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form></div></td></tr><?php endforeach;endif;?></tbody></table></div></section></div></div>
</main><script src="<?=base_url('assets/js/offline-ui.js')?>"></script><script>document.querySelector('.profile-button')?.addEventListener('click',function(){const menu=this.nextElementSibling;menu.classList.toggle('show');this.setAttribute('aria-expanded',menu.classList.contains('show'))});document.addEventListener('click',e=>{let menu=document.querySelector('.topbar .dropdown-menu');if(menu&&!e.target.closest('.dropdown')){menu.classList.remove('show');document.querySelector('.profile-button')?.setAttribute('aria-expanded','false')}});</script></body></html>