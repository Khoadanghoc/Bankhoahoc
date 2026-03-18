<?php
$conn = connectDB();
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$msg = '';

// ==========================================
// 1. XỬ LÝ XÓA TIN TỨC
// ==========================================
if ($action == 'delete' && isset($_GET['id'])) {
    $id_xoa = $_GET['id'];
    
    // Xóa tất cả bình luận "ăn theo" bài tin tức này trước
    $stmt_bl = $conn->prepare("DELETE FROM binhluan WHERE id_tinTuc = :id");
    $stmt_bl->execute(['id' => $id_xoa]);
    
    // Sau đó mới trảm bài viết chính
    $stmt = $conn->prepare("DELETE FROM tintuc WHERE id = :id");
    $stmt->execute(['id' => $id_xoa]);
    
    $msg = "🗑️ Đã xóa bài viết và các bình luận liên quan thành công!";
    $action = 'list';
}

// ==========================================
// 2. XỬ LÝ THÊM / SỬA BÀI VIẾT
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tieuDe = trim($_POST['tieuDe']);
    $noiDung = trim($_POST['NoiDung']);

    if (isset($_POST['id_edit']) && $_POST['id_edit'] != '') {
        // CẬP NHẬT
        $id_edit = $_POST['id_edit'];
        $sql = "UPDATE tintuc SET tieuDe=:tieuDe, NoiDung=:noiDung WHERE id=:id";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['tieuDe'=>$tieuDe, 'noiDung'=>$noiDung, 'id'=>$id_edit]);
        $msg = "✅ Cập nhật bài viết thành công!";
    } else {
        // THÊM MỚI
        $sql = "INSERT INTO tintuc (tieuDe, NoiDung) VALUES (:tieuDe, :noiDung)";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['tieuDe'=>$tieuDe, 'noiDung'=>$noiDung]);
        $msg = "✅ Thêm bài viết mới thành công!";
    }
    $action = 'list';
}
?>

<h2 style="color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px;">📰 QUẢN LÝ TIN TỨC & BÀI VIẾT</h2>
<?php if($msg != '') echo "<p style='color:green; font-weight:bold; background: #e8f8f5; padding: 10px; border-left: 4px solid #1abc9c;'>$msg</p>"; ?>

<?php if ($action == 'add' || $action == 'edit'): ?>
    <?php
    $tieuDe_cu = ''; $noiDung_cu = ''; $id_edit = '';
    if ($action == 'edit' && isset($_GET['id'])) {
        $id_edit = $_GET['id'];
        $stmt = $conn->prepare("SELECT * FROM tintuc WHERE id = :id");
        $stmt->execute(['id' => $id_edit]);
        $row = $stmt->fetch();
        if ($row) {
            $tieuDe_cu = $row['tieuDe']; 
            $noiDung_cu = $row['NoiDung'];
        }
    }
    ?>
    <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05); margin-bottom: 20px;">
        <h3 style="margin-top:0; color: #e67e22;"><?= ($action == 'edit') ? '✏️ Sửa Bài Viết' : '➕ Đăng Bài Viết Mới' ?></h3>
        
        <form method="POST" action="index.php?page=tintuc">
            <input type="hidden" name="id_edit" value="<?= $id_edit ?>">
            
            <div style="margin-bottom: 15px;">
                <label style="font-weight:bold; display:block; margin-bottom:5px;">Tiêu đề bài viết:</label>
                <input type="text" name="tieuDe" value="<?= htmlspecialchars($tieuDe_cu) ?>" required style="padding:10px; width:100%; border:1px solid #ccc; border-radius:4px; font-size: 16px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="font-weight:bold; display:block; margin-bottom:5px;">Nội dung bài viết (Hỗ trợ thẻ HTML cơ bản):</label>
                <textarea name="NoiDung" rows="15" required style="padding:10px; width:100%; border:1px solid #ccc; border-radius:4px; font-size: 15px; font-family: inherit; line-height: 1.6;"><?= htmlspecialchars($noiDung_cu) ?></textarea>
            </div>
            
            <div style="margin-top: 20px; padding-top: 15px; border-top: 1px solid #eee;">
                <button type="submit" class="btn btn-primary" style="padding: 10px 25px; font-size: 16px;">💾 Lưu Bài Viết</button>
                <a href="index.php?page=tintuc" class="btn" style="background:#95a5a6; padding: 10px 25px; font-size: 16px;">Hủy</a>
            </div>
        </form>
    </div>
<?php endif; ?>

<?php if ($action == 'list'): ?>
    <a href="index.php?page=tintuc&action=add" class="btn btn-primary" style="margin-bottom: 15px; display: inline-block; padding: 10px 15px; background: #27ae60;">➕ Đăng Bài Mới</a>
    
    <table style="width: 100%; border-collapse: collapse; text-align: left; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
        <tr style="background: #34495e; color: white;">
            <th style="padding: 12px; border: 1px solid #ddd; width: 60px; text-align:center;">ID</th>
            <th style="padding: 12px; border: 1px solid #ddd; width: 30%;">Tiêu đề</th>
            <th style="padding: 12px; border: 1px solid #ddd;">Nội dung tóm tắt</th>
            <th style="padding: 12px; border: 1px solid #ddd; text-align:center; width: 150px;">Thao tác</th>
        </tr>
        <?php
        $sql = "SELECT * FROM tintuc ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $tintucs = $stmt->fetchAll();
        
        foreach($tintucs as $tt):
            // Cắt nội dung ra làm đoạn ngắn để hiển thị cho đỡ chật bảng
            $tomTat = mb_substr(strip_tags($tt['NoiDung']), 0, 150) . '...';
        ?>
        <tr style="border-bottom: 1px solid #eee;">
            <td style="padding: 12px; border-right: 1px solid #eee; text-align:center; font-weight:bold;"><?= $tt['id'] ?></td>
            
            <td style="padding: 12px; border-right: 1px solid #eee; font-weight: bold; color: #2980b9;">
                <a href="../index.php?page=detail_news&id=<?= $tt['id'] ?>" target="_blank" style="text-decoration: none; color: inherit;" title="Xem bài viết ngoài trang chủ">
                    <?= htmlspecialchars($tt['tieuDe']) ?> 🔗
                </a>
            </td>
            
            <td style="padding: 12px; border-right: 1px solid #eee; color: #555; font-size: 14px;">
                <?= $tomTat ?>
            </td>
            
            <td style="padding: 12px; text-align:center;">
                <a href="index.php?page=tintuc&action=edit&id=<?= $tt['id'] ?>" class="btn btn-primary" style="padding: 6px 12px; font-size: 13px;">Sửa</a>
                <a href="index.php?page=tintuc&action=delete&id=<?= $tt['id'] ?>" class="btn btn-danger" style="padding: 6px 12px; font-size: 13px;" onclick="return confirm('Bạn có chắc chắn muốn xóa bài viết này?');">Xóa</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>