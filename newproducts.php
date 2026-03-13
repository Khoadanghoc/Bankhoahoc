<?php
require_once 'index_funs.php';
$newProducts = getLatestProducts(5);
?>
<div class="product-grid">
    <?php foreach($newProducts as $sp): ?>
        <div class="product-card">
            <a href="index.php?page=detail_products&id=<?= $sp['id'] ?>">
                <img src="<?= htmlspecialchars($sp['hinh']) ?>" alt="<?= htmlspecialchars($sp['ten']) ?>">
                <h3><?= htmlspecialchars($sp['ten']) ?></h3>
                <p class="price"><?= number_format($sp['gia'], 0, ',', '.') ?> VNĐ</p>
            </a>
        </div>
    <?php endforeach; ?>
</div>