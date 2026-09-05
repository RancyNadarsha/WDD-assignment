<?php
require_once 'config/db.php';
$pageTitle = "Shop | Velvet Vogue";
$category = $_GET['category'] ?? '';
$sort = $_GET['sort'] ?? 'latest';
$where = [];
$params = [];
if (in_array($category, ['Women','Men','Accessories'])) {
    $where[] = "category = ?";
    $params[] = $category;
}
$order = match ($sort) {
    'price_low' => 'price ASC',
    'price_high' => 'price DESC',
    'alphabetical' => 'product_name ASC',
    default => 'created_at DESC'
};
$sql = "SELECT * FROM products" . ($where ? " WHERE " . implode(" AND ", $where) : "") . " ORDER BY $order";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
require 'includes/header.php';
?>
<section class="page-hero"><div class="container"><p class="eyebrow">THE COLLECTION</p><h1>Shop All Styles</h1><p>Find pieces that feel unmistakably you.</p></div></section>
<section class="section-padding">
<div class="container">
<div class="filter-bar mb-5">
    <div class="category-pills">
        <a class="<?= !$category ? 'active' : '' ?>" href="products.php">All</a>
        <a class="<?= $category==='Women' ? 'active' : '' ?>" href="products.php?category=Women">Women</a>
        <a class="<?= $category==='Men' ? 'active' : '' ?>" href="products.php?category=Men">Men</a>
        <a class="<?= $category==='Accessories' ? 'active' : '' ?>" href="products.php?category=Accessories">Accessories</a>
    </div>
    <select class="form-select sort-select" onchange="location.href=this.value">
        <option value="products.php<?= $category ? '?category='.urlencode($category) : '' ?>">Latest</option>
        <option value="products.php?sort=price_low<?= $category ? '&category='.urlencode($category) : '' ?>" <?= $sort==='price_low'?'selected':'' ?>>Price: Low to High</option>
        <option value="products.php?sort=price_high<?= $category ? '&category='.urlencode($category) : '' ?>" <?= $sort==='price_high'?'selected':'' ?>>Price: High to Low</option>
        <option value="products.php?sort=alphabetical<?= $category ? '&category='.urlencode($category) : '' ?>" <?= $sort==='alphabetical'?'selected':'' ?>>Alphabetical Order</option>
    </select>
</div>
<div class="row g-4">
<?php foreach ($products as $product): include 'includes/product-card.php'; endforeach; ?>
<?php if (!$products): ?><div class="col-12 text-center py-5"><h3>No products found</h3><p>Try another category.</p></div><?php endif; ?>
</div>
</div>
</section>
<?php require 'includes/footer.php'; ?>