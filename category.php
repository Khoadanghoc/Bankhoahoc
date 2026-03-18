<?php
require_once 'index_funs.php';

// Lấy ID danh mục từ URL, nếu không có thì mặc định là 0
$id_loai = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$conn = connectDB();

// 1. Tìm cái tên của Danh mục để in làm Tiêu đề
$stmt_loai = $conn->prepare("SELECT ten FROM loai WHERE id = :id");
$stmt_loai->execute(['id' => $id_loai]);
$loai = $stmt_loai->fetch();

if ($loai) {
    echo "<h2 class='section-title'>Khóa học: " . htmlspecialchars($loai['ten']) . "</h2>";
    
    // 2. Móc toàn bộ khóa học có mã 'loai' trùng với ID vừa lấy
    $stmt_sp = $conn->prepare("SELECT * FROM sanpham WHERE loai = :loai ORDER BY id DESC");
    $stmt_sp->execute(['loai' => $id_loai]);
    $sanphams = $stmt_sp->fetchAll();

    // 3. In ra giao diện
    if (count($sanphams) > 0) {
        echo "<div class='product-grid'>";
        foreach($sanphams as $sp) {
            ?>
            <div class="product-card">
                <a href="index.php?page=detail_products&id=<?= $sp['id'] ?>">
                    <img src="<?= htmlspecialchars($sp['hinh']) ?>" alt="<?= htmlspecialchars($sp['ten']) ?>">
                    <h3><?= htmlspecialchars($sp['ten']) ?></h3>
                    <p class="price"><?= number_format($sp['gia'], 0, ',', '.') ?> VNĐ</p>
                </a>
            </div>
            <?php
        }
        echo "</div>";
    } else {
        echo "<div class='dynamic-content-area' style='text-align:center;'>";
        echo "<h3>Hiện tại chưa có khóa học nào trong danh mục này.</h3>";
        echo "<p>Vui lòng quay lại sau nhé!</p>";
        echo "</div>";
    }
} else {
    echo "<p>Danh mục không tồn tại.</p>";
}
?>