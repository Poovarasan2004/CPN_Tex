<?php
require 'config.php';
$pageTitle = 'Products';
$products = $pdo->query("SELECT p.*, b.brand_name FROM products p JOIN brands b ON b.id=p.brand_id ORDER BY p.id DESC")->fetchAll();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>CP N TEXTILE | Emperor Everywhere</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/css/style.css" rel="stylesheet"></head><body>
<nav class="navbar navbar-dark"><div class="container py-3"><a class="navbar-brand brand" href="index.php">CP N TEXTILE <small>EMPEROR EVERYWHERE</small></a><a class="btn btn-outline-light btn-sm" href="admin/login.php">Admin Login</a></div></nav>
<main class="page-wrap"><div class="p-5 rounded-4 mb-4" style="background:#e4efec"><div class="text-uppercase small fw-bold" style="letter-spacing:3px;color:#099898">Men's collection</div><h1 class="display-4 fw-bold">Wear your own style.</h1><p class="muted mb-0">Discover everyday T-shirts from CP N TEXTILE.</p></div>
<div class="row g-4"><?php foreach($products as $p): ?><div class="col-6 col-md-4 col-lg-3"><div class="panel h-100"><img class="w-100 rounded-3 mb-3" style="height:220px;object-fit:cover" src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['product_name']) ?>"><div class="small text-uppercase muted"><?= htmlspecialchars($p['brand_name']) ?></div><h5 class="mt-1"><?= htmlspecialchars($p['product_name']) ?></h5><strong>₹<?= number_format((float)$p['price'],2) ?></strong></div></div><?php endforeach; ?></div>
<?php if (!$products): ?><div class="panel text-center muted">Products will appear here after the admin adds them.</div><?php endif; ?></main></body></html>
