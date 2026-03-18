<?php
require_once 'index_funs.php';
$conn = connectDB();

// Lôi toàn bộ tin tức từ mới nhất đến cũ nhất
$stmt = $conn->prepare("SELECT * FROM tintuc ORDER BY id DESC");
$stmt->execute();
$tintucs = $stmt->fetchAll();
?>

<h2 class="section-title" style="text-align: left; border-bottom: 2px solid var(--primary); padding-bottom: 10px;">📰 TIN TỨC & BÀI VIẾT</h2>

<div class="news-container" style="display: flex; flex-direction: column; gap: 20px; margin-top: 20px;">
    <?php if (count($tintucs) > 0): ?>
        <?php foreach($tintucs as $tt): ?>
            <?php
                // Cắt lấy 250 ký tự đầu tiên của Nội Dung làm tóm tắt, bỏ các thẻ HTML đi cho đỡ lỗi giao diện
                $tomTat = mb_substr(strip_tags($tt['NoiDung']), 0, 250) . '...';
            ?>
            <div class="news-item" style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-left: 5px solid var(--accent); transition: 0.3s;">
                
                <a href="index.php?page=detail_news&id=<?= $tt['id'] ?>">
                    <h3 style="color: var(--primary); margin-bottom: 10px; font-size: 22px; transition: 0.2s;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--primary)'">
                        <?= htmlspecialchars($tt['tieuDe']) ?>
                    </h3>
                </a>
                
                <p style="color: #555; line-height: 1.6; margin-bottom: 15px; font-size: 15px;">
                    <?= $tomTat ?>
                </p>
                
                <a href="index.php?page=detail_news&id=<?= $tt['id'] ?>" style="display: inline-block; padding: 8px 15px; background: var(--bg-light); color: var(--primary); font-weight: bold; text-decoration: none; border-radius: 4px; transition: 0.3s;" onmouseover="this.style.background='var(--primary)'; this.style.color='white';" onmouseout="this.style.background='var(--bg-light)'; this.style.color='var(--primary)';">
                    Đọc tiếp ➔
                </a>
                
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div style="text-align:center; padding: 40px; background: white; border-radius: 8px;">
            <h3 style="color: #777;">Hiện chưa có bài viết nào!</h3>
        </div>
    <?php endif; ?>
</div>