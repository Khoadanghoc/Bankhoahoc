<?php
require_once 'index_funs.php';
$conn = connectDB();

$stmt = $conn->prepare("SELECT * FROM sanpham WHERE noiBat = 1 ORDER BY id DESC LIMIT 5");
$stmt->execute();
$hot_products = $stmt->fetchAll();
?>

<h2 class="section-title" style="margin-top: 40px;">🔥 KHÓA HỌC NỔI BẬT</h2>

<div class="product-grid">
    <?php if (count($hot_products) > 0): ?>
        <?php foreach($hot_products as $sp): ?>
            <div class="product-card" style="position: relative;">
                <div style="position: absolute; top: 10px; left: 10px; background: #e74c3c; color: white; padding: 4px 10px; font-size: 12px; font-weight: bold; border-radius: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.3); z-index: 10;">
                    🔥 HOT
                </div>
                <a href="index.php?page=detail_products&id=<?= $sp['id'] ?>">
                    <img src="<?= htmlspecialchars($sp['hinh']) ?>" alt="<?= htmlspecialchars($sp['ten']) ?>">
                    <h3><?= htmlspecialchars($sp['ten']) ?></h3>
                    <p class="price"><?= number_format($sp['gia'], 0, ',', '.') ?> VNĐ</p>
                </a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div style="grid-column: 1 / -1; text-align: center; padding: 30px; background: #f9f9f9; border-radius: 8px;">
            <h3 style="color: #7f8c8d;">Hiện chưa có</h3>
        </div>
    <?php endif; ?>
</div>