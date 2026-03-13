<?php
require_once 'index_funs.php';
$featuredGroups = getFeaturedGroups();

foreach($featuredGroups as $group):
  
    $products = getProductsByGroup($group['id'], 5);
?>
    <div class="block">
        <h2 class="section-title"><?= htmlspecialchars($group['ten']) ?></h2>
        <div class="product-grid">
            <?php foreach($products as $sp): ?>
                <div class="product-card">
                    <a href="index.php?page=detail_products&id=<?= $sp['id'] ?>">
                        <img src="<?= htmlspecialchars($sp['hinh']) ?>" alt="<?= htmlspecialchars($sp['ten']) ?>">
                        <h3><?= htmlspecialchars($sp['ten']) ?></h3>
                        <p class="price"><?= number_format($sp['gia'], 0, ',', '.') ?> VNĐ</p>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endforeach; ?>