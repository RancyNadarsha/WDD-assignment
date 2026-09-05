<?php
require_once 'config/db.php';
$pageTitle = "Velvet Vogue | Style That Speaks";
$latest = $pdo->query("SELECT * FROM products WHERE is_latest = 1 ORDER BY created_at DESC LIMIT 8")->fetchAll();
$featured = $pdo->query("SELECT * FROM products WHERE is_featured = 1 ORDER BY created_at DESC LIMIT 4")->fetchAll();
require 'includes/header.php';
?>
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <p class="eyebrow">LOOKS FOR EVERY MOOD</p>
                <h1>Discover Your <em>Signature</em> Style.</h1>
                <p class="lead">Curated fashion for every mood, moment and version of you.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="products.php" class="btn btn-dark btn-lg">Shop Now <i class="bi bi-arrow-right"></i></a>
                    <a href="products.php?sort=latest" class="btn btn-outline-dark btn-lg">Explore Collection</a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-image-wrap">
                    <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1200&q=85" alt="Fashion collection">
                    <div class="hero-sticker">NEW<br><span>SEASON</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="section-heading d-flex justify-content-between align-items-end">
            <div><p class="eyebrow">JUST IN</p><h2>Latest Collection</h2></div>
            <a href="products.php?sort=latest" class="text-link">View all <i class="bi bi-arrow-up-right"></i></a>
        </div>
        <div class="row g-4">
            <?php foreach ($latest as $product): ?>
                <?php include 'includes/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="category-section section-padding">
    <div class="container">
        <div class="section-heading text-center"><p class="eyebrow">SHOP BY MOOD</p><h2>Find Your Style</h2></div>
        <div class="row g-4">
            <?php
            $categories = [
                ['Women', 'https://images.unsplash.com/photo-1485968579580-b6d095142e6e?auto=format&fit=crop&w=900&q=80', 'Effortless silhouettes and statement pieces made for her.'],
                ['Men', 'https://images.unsplash.com/photo-1617127365659-c47fa864d8bc?auto=format&fit=crop&w=900&q=80', 'Modern essentials and refined looks for him.'],
                ['Accessories', 'https://images.unsplash.com/photo-1523779917675-b6ed3a42a561?auto=format&fit=crop&w=900&q=80', 'The finishing touches that make the look yours.']
            ];
            foreach ($categories as $cat):
            ?>
            <div class="col-md-4">
                <a class="category-card" href="products.php?category=<?= urlencode($cat[0]) ?>">
                    <img src="<?= $cat[1] ?>" alt="<?= $cat[0] ?>">
                    <div class="category-overlay"><h3><?= $cat[0] ?></h3><p><?= $cat[2] ?></p><span>Explore <i class="bi bi-arrow-up-right"></i></span></div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="promo-banner">
    <div class="container">
        <div class="promo-content">
            <p class="eyebrow">THE VELVET EDIT</p>
            <h2>New season. New energy.</h2>
            <p>Exclusive styles designed to become your new favourites.</p>
            <a href="products.php" class="btn btn-light">Shop the Edit</a>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="section-heading d-flex justify-content-between align-items-end">
            <div><p class="eyebrow">OUR PICKS</p><h2>Featured Collection</h2></div>
            <a href="products.php" class="text-link">Discover more <i class="bi bi-arrow-up-right"></i></a>
        </div>
        <div class="row g-4">
            <?php foreach ($featured as $product): ?>
                <?php include 'includes/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require 'includes/footer.php'; ?>