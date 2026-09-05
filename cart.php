<?php
require_once 'config/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $productId = (int)($_POST['product_id'] ?? 0);
    $size = trim($_POST['size'] ?? '');
    $quantity = max(1, (int)($_POST['quantity'] ?? 1));
    $key = $productId . '_' . preg_replace('/[^A-Za-z0-9]/', '', $size);

    if ($action === 'add') {
        $stmt = $pdo->prepare("SELECT id, product_name, price, image_url, stock_quantity FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch();
        if ($product) {
            if (isset($_SESSION['cart'][$key])) $_SESSION['cart'][$key]['quantity'] += $quantity;
            else $_SESSION['cart'][$key] = [
                'product_id'=>$product['id'], 'name'=>$product['product_name'], 'price'=>$product['price'],
                'image'=>$product['image_url'], 'size'=>$size, 'quantity'=>$quantity
            ];
        }
    } elseif ($action === 'update') {
        if (isset($_SESSION['cart'][$key])) $_SESSION['cart'][$key]['quantity'] = $quantity;
    } elseif ($action === 'remove') {
        unset($_SESSION['cart'][$key]);
    }
    header("Location: cart.php");
    exit;
}
$pageTitle = "Shopping Cart | Velvet Vogue";
$total = 0; $count = 0;
foreach ($_SESSION['cart'] as $item) { $total += $item['price'] * $item['quantity']; $count += $item['quantity']; }
require 'includes/header.php';
?>
<section class="page-hero"><div class="container"><p class="eyebrow">YOUR EDIT</p><h1>Shopping Cart</h1></div></section>
<section class="section-padding"><div class="container">
<?php if (!$_SESSION['cart']): ?>
<div class="empty-state text-center"><i class="bi bi-bag-x"></i><h3>Your cart is empty</h3><p>Discover something you love.</p><a href="products.php" class="btn btn-dark">Continue Shopping</a></div>
<?php else: ?>
<div class="row g-5">
<div class="col-lg-8">
<?php foreach ($_SESSION['cart'] as $key => $item): ?>
<div class="cart-item">
<img src="<?= htmlspecialchars($item['image']) ?>" alt="">
<div class="flex-grow-1"><h5><?= htmlspecialchars($item['name']) ?></h5><p>Size: <?= htmlspecialchars($item['size']) ?></p><strong>Rs. <?= number_format($item['price'],2) ?></strong></div>
<form method="post" class="quantity-control"><input type="hidden" name="action" value="update"><input type="hidden" name="product_id" value="<?= $item['product_id'] ?>"><input type="hidden" name="size" value="<?= htmlspecialchars($item['size']) ?>"><button type="button" onclick="this.nextElementSibling.stepDown(); this.form.submit()">−</button><input name="quantity" value="<?= $item['quantity'] ?>" min="1" readonly><button type="button" onclick="this.previousElementSibling.stepUp(); this.form.submit()">+</button></form>
<div class="cart-subtotal">Rs. <?= number_format($item['price']*$item['quantity'],2) ?></div>
<form method="post"><input type="hidden" name="action" value="remove"><input type="hidden" name="product_id" value="<?= $item['product_id'] ?>"><input type="hidden" name="size" value="<?= htmlspecialchars($item['size']) ?>"><button class="remove-btn"><i class="bi bi-trash"></i></button></form>
</div>
<?php endforeach; ?>
<a href="products.php" class="text-link"><i class="bi bi-arrow-left"></i> Continue Shopping</a>
</div>
<div class="col-lg-4"><div class="summary-card"><h4>Order Summary</h4><div class="summary-row"><span>Total Items</span><strong><?= $count ?></strong></div><div class="summary-row total"><span>Total</span><strong>Rs. <?= number_format($total,2) ?></strong></div><button class="btn btn-dark w-100" disabled>Proceed to Checkout</button><small class="d-block text-muted mt-3">Checkout can be connected to a payment gateway in a future phase.</small></div></div>
</div>
<?php endif; ?></div></section>
<?php require 'includes/footer.php'; ?>