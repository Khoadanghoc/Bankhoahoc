<?php
$conn = connectDB();
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$msg = '';

if ($action == 'delete' && isset($_GET['id'])) {
    $id_xoa = $_GET['id'];
    $sql = "DELETE FROM sanpham WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute(['id' => $id_xoa]);
    $msg = "🗑️ Đã xóa khóa học thành công!";
    $action = 'list';
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ten = trim($_POST['ten']);
    $gia = $_POST['gia'];
    $loai = $_POST['loai'];
    $moTa = trim($_POST['moTa']);
    
    $noiBat = isset($_POST['noiBat']) ? 1 : 0; 

    $hinh = $_POST['hinh_cu']; 
    
    if (isset($_FILES['file_hinh']) && $_FILES['file_hinh']['error'] == 0) {
        $folder_luu = "../uploads/"; 
        if (!is_dir($folder_luu)) { mkdir($folder_luu, 0777, true); }
        
        $ten_file_moi = time() . "_" . basename($_FILES['file_hinh']['name']);
        $duong_dan_luu = $folder_luu . $ten_file_moi;
        
        if (move_uploaded_file($_FILES['file_hinh']['tmp_name'], $duong_dan_luu)) {
            $hinh = "uploads/" . $ten_file_moi; 
        }
    }

    if (isset($_POST['id_edit']) && $_POST['id_edit'] != '') {
        $id_edit = $_POST['id_edit'];
        $sql = "UPDATE sanpham SET ten=:ten, gia=:gia, hinh=:hinh, moTa=:moTa, loai=:loai, noiBat=:noiBat WHERE id=:id";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['ten'=>$ten, 'gia'=>$gia, 'hinh'=>$hinh, 'moTa'=>$moTa, 'loai'=>$loai, 'noiBat'=>$noiBat, 'id'=>$id_edit]);
        $msg = "✅ Cập nhật khóa học thành công!";
    } else {
        $sql = "INSERT INTO sanpham (ten, gia, hinh, moTa, loai, noiBat) VALUES (:ten, :gia, :hinh, :moTa, :loai, :noiBat)";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['ten'=>$ten, 'gia'=>$gia, 'hinh'=>$hinh, 'moTa'=>$moTa, 'loai'=>$loai, 'noiBat'=>$noiBat]);
        $msg = "✅ Thêm khóa học mới thành công!";
    }
    $action = 'list';
}
?>

<h2 style="color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px;">📦 QUẢN LÝ KHÓA HỌC</h2>
<?php if($msg != '') echo "<p style='color:green; font-weight:bold; background: #e8f8f5; padding: 10px; border-left: 4px solid #1abc9c;'>$msg</p>"; ?>

<?php if ($action == 'add' || $action == 'edit'): ?>
    <?php
    $ten_cu = ''; $gia_cu = ''; $hinh_cu = ''; $moTa_cu = ''; $loai_cu = ''; $noiBat_cu = 0; $id_edit = '';
    if ($action == 'edit' && isset($_GET['id'])) {
        $id_edit = $_GET['id'];
        $stmt = $conn->prepare("SELECT * FROM sanpham WHERE id = :id");
        $stmt->execute(['id' => $id_edit]);
        $row = $stmt->fetch();
        if ($row) {
            $ten_cu = $row['ten']; $gia_cu = $row['gia']; 
            $hinh_cu = $row['hinh']; $moTa_cu = $row['moTa']; $loai_cu = $row['loai'];
            $noiBat_cu = isset($row['noiBat']) ? $row['noiBat'] : 0;
        }
    }
    ?>
    <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05); margin-bottom: 20px;">
        <h3 style="margin-top:0; color: #e67e22;"><?= ($action == 'edit') ? '✏️ Sửa Khóa Học' : '➕ Thêm Khóa Học Mới' ?></h3>
        
        <form method="POST" action="index.php?page=sanpham" enctype="multipart/form-data">
            <input type="hidden" name="id_edit" value="<?= $id_edit ?>">
            <input type="hidden" name="hinh_cu" value="<?= $hinh_cu ?>">
            
            <div style="display: flex; gap: 20px;">
                <div style="flex: 2;">
                    <div style="margin-bottom: 15px;">
                        <label style="font-weight:bold; display:block; margin-bottom:5px;">Tên khóa học:</label>
                        <input type="text" name="ten" value="<?= htmlspecialchars($ten_cu) ?>" required style="padding:10px; width:100%; border:1px solid #ccc; border-radius:4px;">
                    </div>
                    
                    <div style="display: flex; gap: 20px; margin-bottom: 15px;">
                        <div style="flex: 1;">
                            <label style="font-weight:bold; display:block; margin-bottom:5px;">Giá (VNĐ):</label>
                            <input type="number" name="gia" value="<?= $gia_cu ?>" required style="padding:10px; width:100%; border:1px solid #ccc; border-radius:4px;">
                        </div>
                        <div style="flex: 1;">
                            <label style="font-weight:bold; display:block; margin-bottom:5px;">Thuộc Danh mục:</label>
                            <select name="loai" required style="padding:10px; width:100%; border:1px solid #ccc; border-radius:4px;">
                                <?php
                                $stmtLoai = $conn->query("SELECT id, ten FROM loai ORDER BY thuTu ASC");
                                while($l = $stmtLoai->fetch()){
                                    $selected = ($loai_cu == $l['id']) ? 'selected' : '';
                                    echo "<option value='{$l['id']}' $selected>{$l['ten']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label style="font-weight:bold; display:block; margin-bottom:5px;">Mô tả khóa học:</label>
                        <textarea name="moTa" rows="5" required style="padding:10px; width:100%; border:1px solid #ccc; border-radius:4px;"><?= htmlspecialchars($moTa_cu) ?></textarea>
                    </div>

                    <div style="margin-bottom: 15px; padding: 15px; background: #fdf2e9; border-left: 5px solid #e67e22; border-radius: 5px;">
                        <label style="cursor: pointer; font-weight: bold; color: #d35400; display: flex; align-items: center; font-size: 16px;">
                            <input type="checkbox" name="noiBat" value="1" <?= ($noiBat_cu == 1) ? 'checked' : '' ?> style="transform: scale(1.5); margin-right: 15px; cursor: pointer;"> 
                            🔥 Đánh dấu là Khóa học Nổi bật (Hot)
                        </label>
                    </div>
                </div>

                <div style="flex: 1; background: #f9f9f9; padding: 15px; border-radius: 8px; text-align: center;">
                    <label style="font-weight:bold; display:block; margin-bottom:10px;">Ảnh đại diện khóa học</label>
                    <?php if($hinh_cu != ''): ?>
                        <img src="../<?= $hinh_cu ?>" style="max-width: 100%; max-height: 150px; border-radius: 4px; margin-bottom: 10px; border: 1px solid #ddd;">
                    <?php else: ?>
                        <div style="width:100%; height:150px; background:#eee; display:flex; align-items:center; justify-content:center; color:#999; margin-bottom:10px; border-radius:4px;">Chưa có ảnh</div>
                    <?php endif; ?>
                    
                    <input type="file" name="file_hinh" accept="image/*" style="width:100%; padding: 8px; background: white; border: 1px solid #ccc; border-radius: 4px;">
                    <small style="color:#666; display:block; margin-top:5px;">(Bỏ trống nếu giữ nguyên ảnh cũ)</small>
                </div>
            </div>
            
            <div style="margin-top: 20px; padding-top: 15px; border-top: 1px solid #eee;">
                <button type="submit" class="btn btn-primary" style="padding: 10px 25px; font-size: 16px;">💾 Lưu Khóa Học</button>
                <a href="index.php?page=sanpham" class="btn" style="background:#95a5a6; padding: 10px 25px; font-size: 16px;">Hủy</a>
            </div>
        </form>
    </div>
<?php endif; ?>

<?php if ($action == 'list'): ?>
    <a href="index.php?page=sanpham&action=add" class="btn btn-primary" style="margin-bottom: 15px; display: inline-block; padding: 10px 15px; background: #27ae60;">➕ Thêm Khóa Học Mới</a>
    
    <table style="width: 100%; border-collapse: collapse; text-align: left; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
        <tr style="background: #34495e; color: white;">
            <th style="padding: 12px; border: 1px solid #ddd; width: 60px; text-align:center;">ID</th>
            <th style="padding: 12px; border: 1px solid #ddd; width: 100px; text-align:center;">Hình ảnh</th>
            <th style="padding: 12px; border: 1px solid #ddd;">Tên khóa học</th>
            <th style="padding: 12px; border: 1px solid #ddd; text-align:center;">Nổi bật</th>
            <th style="padding: 12px; border: 1px solid #ddd;">Danh mục</th>
            <th style="padding: 12px; border: 1px solid #ddd; text-align:right;">Giá tiền</th>
            <th style="padding: 12px; border: 1px solid #ddd; text-align:center; width: 150px;">Thao tác</th>
        </tr>
        <?php
        $sql = "SELECT sp.*, l.ten as ten_loai FROM sanpham sp LEFT JOIN loai l ON sp.loai = l.id ORDER BY sp.id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $sanphams = $stmt->fetchAll();
        
        foreach($sanphams as $sp):
        ?>
        <tr style="border-bottom: 1px solid #eee;">
            <td style="padding: 12px; border-right: 1px solid #eee; text-align:center; font-weight:bold;"><?= $sp['id'] ?></td>
            
            <td style="padding: 12px; border-right: 1px solid #eee; text-align:center;">
                <img src="../<?= $sp['hinh'] ?>" alt="" style="width: 80px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;">
            </td>
            
            <td style="padding: 12px; border-right: 1px solid #eee; font-weight: 500; color: #2c3e50;">
                <?= htmlspecialchars($sp['ten']) ?>
            </td>

            <td style="padding: 12px; border-right: 1px solid #eee; text-align:center;">
                <?= (isset($sp['noiBat']) && $sp['noiBat'] == 1) ? '<span style="color:white; background:#e74c3c; padding:4px 10px; border-radius:15px; font-size:12px; font-weight:bold; box-shadow: 0 2px 4px rgba(231,76,60,0.3);">🔥 Hot</span>' : '' ?>
            </td>
            
            <td style="padding: 12px; border-right: 1px solid #eee;">
                <span style="background: #ecf0f1; padding: 4px 8px; border-radius: 4px; font-size: 13px; color: #7f8c8d;">
                    <?= htmlspecialchars($sp['ten_loai'] ?? 'Không rõ') ?>
                </span>
            </td>
            
            <td style="padding: 12px; border-right: 1px solid #eee; text-align:right; color: #e74c3c; font-weight: bold;">
                <?= number_format($sp['gia'], 0, ',', '.') ?> đ
            </td>
            
            <td style="padding: 12px; text-align:center;">
                <a href="index.php?page=sanpham&action=edit&id=<?= $sp['id'] ?>" class="btn btn-primary" style="padding: 6px 12px; font-size: 13px;">Sửa</a>
                <a href="index.php?page=sanpham&action=delete&id=<?= $sp['id'] ?>" class="btn btn-danger" style="padding: 6px 12px; font-size: 13px;" onclick="return confirm('Bạn có chắc chắn muốn xóa khóa học này?');">Xóa</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>