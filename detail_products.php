<?php
require_once 'index_funs.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$productDetail = getProductDetail($id);

if($productDetail):
?>
    <div class="dynamic-content-area" style="display: flex; gap: 20px;">
        <img src="<?= htmlspecialchars($productDetail['hinh']) ?>" style="width: 300px; border-radius: 8px;" alt="Hình">
        <div>
            <h2 style="color: var(--primary);"><?= htmlspecialchars($productDetail['ten']) ?></h2>
            <h3 style="color: var(--accent); margin: 10px 0;"><?= number_format($productDetail['gia'], 0, ',', '.') ?> VNĐ</h3>
            <p><?= nl2br(htmlspecialchars($productDetail['moTa'])) ?></p>
            <button onclick="addCart(<?php echo $productDetail['id']; ?>)" style="margin-top: 20px; padding: 10px 20px; background-color: var(--primary); color: white; border: none; border-radius: 4px; cursor: pointer;">
            Thêm vào giỏ
            </button>
        </div>
    </div>
<?php else: ?>
    <p>Sản phẩm không tồn tại.</p>
<?php endif; ?>