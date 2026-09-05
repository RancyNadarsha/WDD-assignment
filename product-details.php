<?php
require_once 'config/db.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) { header("Location: products.php"); exit; }
$pageTitle = $product['product_name'] . " | Velvet Vogue";
$sizes = array_filter(array_map('trim', explode(',', $product['sizes'])));
require 'includes/header.php';
?>
<section class="section-padding">
<div class="container">
<div class="row g-5 align-items-start">
<div class="col-lg-6"><div class="detail-image"><img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['product_name']) ?>"></div></div>
<div class="col-lg-6 product-detail-content">
<p class="eyebrow"><?= htmlspecialchars($product['category']) ?></p>
<h1><?= htmlspecialchars($product['product_name']) ?></h1>
<div class="detail-price">Rs. <?= number_format($product['price'], 2) ?></div>
<p class="detail-description"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
<p class="fw-bold mb-2">Select Size</p>
<form action="cart.php" method="post">
<input type="hidden" name="action" value="add"><input type="hidden" name="product_id" value="<?= $product['id'] ?>">
<div class="size-options mb-4">
<?php foreach ($sizes as $i => $size): ?><input type="radio" name="size" id="size<?= $i ?>" value="<?= htmlspecialchars($size) ?>" <?= $i===0?'checked':'' ?>><label for="size<?= $i ?>"><?= htmlspecialchars($size) ?></label><?php endforeach; ?>
</div>
<div class="d-flex align-items-center gap-3 mb-4">
<label class="fw-bold">Quantity</label>
<div class="quantity-control"><button type="button" onclick="changeQty(-1)">−</button><input id="quantity" name="quantity" value="1" min="1" max="<?= max(1,(int)$product['stock_quantity']) ?>" readonly><button type="button" onclick="changeQty(1)">+</button></div>
</div>
<button class="btn btn-dark btn-lg w-100" <?= $product['stock_quantity'] <= 0 ? 'disabled' : '' ?>><?= $product['stock_quantity'] > 0 ? 'Add to Cart' : 'Out of Stock' ?> <i class="bi bi-bag-plus"></i></button>
</form>
<div class="product-meta mt-4"><span><i class="bi bi-truck"></i> Islandwide delivery</span><span><i class="bi bi-shield-check"></i> Quality assured</span></div>
</div></div></div></section>
<?php require 'includes/footer.php'; ?>