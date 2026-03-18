<?php
$conn = connectDB();
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$msg = '';

// 1. XỬ LÝ XÓA BÌNH LUẬN
if ($action == 'delete' && isset($_GET['id'])) {
    $id_xoa = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM binhluan WHERE id = :id");
    $stmt->execute(['id' => $id_xoa]);
    $msg = "🗑️ Đã xóa bình luận thành công!";
    $action = 'list';
}

// 2. XỬ LÝ TRẢ LỜI BÌNH LUẬN NHANH
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_traloi'])) {
    $id_bl = $_POST['id_bl'];
    $phanhoi = trim($_POST['phanhoi']);
    
    $stmt = $conn->prepare("UPDATE binhluan SET phanhoi = :phanhoi WHERE id = :id");
    $stmt->execute(['phanhoi' => $phanhoi, 'id' => $id_bl]);
    
    $msg = "✅ Đã gửi câu trả lời thành công!";
    $action = 'list';
}
?>

<h2 style="color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px;">💬 QUẢN LÝ BÌNH LUẬN</h2>
<?php if($msg != '') echo "<p style='color:green; font-weight:bold; background: #e8f8f5; padding: 10px; border-left: 4px solid #1abc9c;'>$msg</p>"; ?>

<?php if ($action == 'list'): ?>
    <table style="width: 100%; border-collapse: collapse; text-align: left; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
        <tr style="background: #34495e; color: white;">
            <th style="padding: 12px; border: 1px solid #ddd; width: 120px;">Người gửi</th>
            <th style="padding: 12px; border: 1px solid #ddd;">Nội dung & Phản hồi</th>
            <th style="padding: 12px; border: 1px solid #ddd; width: 200px;">Bài viết / Tin tức</th>
            <th style="padding: 12px; border: 1px solid #ddd; text-align:center; width: 100px;">Thời gian</th>
            <th style="padding: 12px; border: 1px solid #ddd; text-align:center; width: 80px;">Thao tác</th>
        </tr>
        <?php
        $sql = "SELECT b.*, t.tieuDe FROM binhluan b JOIN tintuc t ON b.id_tinTuc = t.id ORDER BY b.id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $binhluans = $stmt->fetchAll();
        
        if(count($binhluans) > 0):
            foreach($binhluans as $bl):
        ?>
        <tr style="border-bottom: 1px solid #eee;">
            <td style="padding: 12px; border-right: 1px solid #eee; font-weight:bold; color: #2c3e50;">
                <?= htmlspecialchars($bl['user']) ?>
            </td>
            
            <td style="padding: 12px; border-right: 1px solid #eee;">
                <p style="margin: 0 0 10px 0; line-height: 1.5; color: #444; font-size: 14px;">
                    <?= nl2br(htmlspecialchars($bl['noidung'])) ?>
                </p>
                
                <div style="background: #f4f6f9; padding: 10px; border-radius: 5px; border-left: 3px solid #3498db;">
                    <?php if (!empty($bl['phanhoi'])): ?>
                        <p style="margin: 0 0 10px 0; font-size: 13px; color: #2980b9;">
                            <b>↳ Sếp đã trả lời:</b> <?= nl2br(htmlspecialchars($bl['phanhoi'])) ?>
                        </p>
                    <?php endif; ?>
                    
                    <form method="POST" action="index.php?page=binhluan" style="display: flex; gap: 5px;">
                        <input type="hidden" name="id_bl" value="<?= $bl['id'] ?>">
                        <input type="text" name="phanhoi" placeholder="<?= empty($bl['phanhoi']) ? 'Nhập câu trả lời...' : 'Sửa câu trả lời...' ?>" style="flex: 1; padding: 6px; border: 1px solid #ccc; border-radius: 4px; font-size: 13px;">
                        <button type="submit" name="btn_traloi" class="btn btn-primary" style="padding: 6px 12px; font-size: 13px;"><?= empty($bl['phanhoi']) ? 'Gửi' : 'Cập nhật' ?></button>
                    </form>
                </div>
            </td>
            
            <td style="padding: 12px; border-right: 1px solid #eee; font-size: 13px;">
                <a href="../index.php?page=detail_news&id=<?= $bl['id_tinTuc'] ?>" target="_blank" style="color: #2980b9; text-decoration: none; font-weight: 500;">
                    🔗 <?= htmlspecialchars($bl['tieuDe']) ?>
                </a>
            </td>
            
            <td style="padding: 12px; border-right: 1px solid #eee; text-align:center; font-size: 13px; color: #7f8c8d;">
                <?= date('d/m/Y<br>H:i', strtotime($bl['ngay_bl'])) ?>
            </td>
            
            <td style="padding: 12px; text-align:center;">
                <a href="index.php?page=binhluan&action=delete&id=<?= $bl['id'] ?>" class="btn btn-danger" style="padding: 6px 12px; font-size: 13px;" onclick="return confirm('Xóa vĩnh viễn bình luận này?');">Xóa</a>
            </td>
        </tr>
        <?php 
            endforeach; 
        else:
        ?>
            <tr>
                <td colspan="5" style="text-align: center; padding: 30px; color: #7f8c8d;">Chưa có bình luận nào trên hệ thống.</td>
            </tr>
        <?php endif; ?>
    </table>
<?php endif; ?>