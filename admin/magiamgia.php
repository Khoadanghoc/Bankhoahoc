<?php
$conn = connectDB();
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$msg = '';
$err = '';

if ($action == 'delete' && isset($_GET['id'])) {
    $id_xoa = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM magiamgia WHERE id = :id");
    $stmt->execute(['id' => $id_xoa]);
    $msg = "🗑️ Đã xóa mã giảm giá thành công!";
    $action = 'list';
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $maCode = strtoupper(trim($_POST['maCode'])); 
    $phanTramGiam = (int)$_POST['phanTramGiam'];
    $stmt_check = $conn->prepare("SELECT id FROM magiamgia WHERE maCode = :maCode AND id != :id_edit");
    $stmt_check->execute(['maCode' => $maCode, 'id_edit' => $_POST['id_edit'] ?? 0]);
    
    if($stmt_check->rowCount() > 0) {
        $err = "❌ Lỗi: Mã code '$maCode' đã tồn tại trên hệ thống!";
        $action = isset($_POST['id_edit']) && $_POST['id_edit'] != '' ? 'edit' : 'add';
    } else {
        if (isset($_POST['id_edit']) && $_POST['id_edit'] != '') {
            $id_edit = $_POST['id_edit'];
            $sql = "UPDATE magiamgia SET maCode=:maCode, phanTramGiam=:phanTramGiam WHERE id=:id";
            $stmt = $conn->prepare($sql);
            $stmt->execute(['maCode'=>$maCode, 'phanTramGiam'=>$phanTramGiam, 'id'=>$id_edit]);
            $msg = "✅ Cập nhật mã giảm giá thành công!";
        } else {
            $sql = "INSERT INTO magiamgia (maCode, phanTramGiam) VALUES (:maCode, :phanTramGiam)";
            $stmt = $conn->prepare($sql);
            $stmt->execute(['maCode'=>$maCode, 'phanTramGiam'=>$phanTramGiam]);
            $msg = "✅ Thêm mã giảm giá mới thành công!";
        }
        $action = 'list';
    }
}
?>

<h2 style="color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px;">🎟️ QUẢN LÝ MÃ GIẢM GIÁ</h2>
<?php if($msg != '') echo "<p style='color:green; font-weight:bold; background: #e8f8f5; padding: 10px; border-left: 4px solid #1abc9c;'>$msg</p>"; ?>
<?php if($err != '') echo "<p style='color:#c0392b; font-weight:bold; background: #fceceb; padding: 10px; border-left: 4px solid #e74c3c;'>$err</p>"; ?>

<?php if ($action == 'add' || $action == 'edit'): ?>
    <?php
    $maCode_cu = ''; $phanTramGiam_cu = 10; $id_edit = '';
    if ($action == 'edit' && isset($_GET['id'])) {
        $id_edit = $_GET['id'];
        $stmt = $conn->prepare("SELECT * FROM magiamgia WHERE id = :id");
        $stmt->execute(['id' => $id_edit]);
        $row = $stmt->fetch();
        if ($row) {
            $maCode_cu = $row['maCode']; 
            $phanTramGiam_cu = $row['phanTramGiam'];
        }
    }
    ?>
    <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05); margin-bottom: 20px; max-width: 500px;">
        <h3 style="margin-top:0; color: #e67e22;"><?= ($action == 'edit') ? '✏️ Sửa Mã' : '➕ Tạo Mã Mới' ?></h3>
        
        <form method="POST" action="index.php?page=magiamgia">
            <input type="hidden" name="id_edit" value="<?= $id_edit ?>">
            
            <div style="margin-bottom: 15px;">
                <label style="font-weight:bold; display:block; margin-bottom:5px;">Mã Code (Chữ in hoa viết liền):</label>
                <input type="text" name="maCode" value="<?= htmlspecialchars($maCode_cu) ?>" required style="padding:10px; width:100%; border:1px solid #ccc; border-radius:4px; text-transform: uppercase;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="font-weight:bold; display:block; margin-bottom:5px;">Phần trăm giảm (1 - 100%):</label>
                <input type="number" name="phanTramGiam" min="1" max="100" value="<?= $phanTramGiam_cu ?>" required style="padding:10px; width:100%; border:1px solid #ccc; border-radius:4px;">
            </div>
            
            <button type="submit" class="btn btn-primary" style="padding: 10px 25px; font-size: 16px;">💾 Lưu lại</button>
            <a href="index.php?page=magiamgia" class="btn" style="background:#95a5a6; padding: 10px 25px; font-size: 16px;">Hủy</a>
        </form>
    </div>
<?php endif; ?>

<?php if ($action == 'list'): ?>
    <a href="index.php?page=magiamgia&action=add" class="btn btn-primary" style="margin-bottom: 15px; display: inline-block; padding: 10px 15px; background: #27ae60;">➕ Tạo Mã Mới</a>
    
    <table style="width: 100%; border-collapse: collapse; text-align: left; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.05); max-width: 800px;">
        <tr style="background: #34495e; color: white;">
            <th style="padding: 12px; border: 1px solid #ddd; width: 60px; text-align:center;">ID</th>
            <th style="padding: 12px; border: 1px solid #ddd;">Mã Code</th>
            <th style="padding: 12px; border: 1px solid #ddd; text-align:center; width: 150px;">Mức giảm (%)</th>
            <th style="padding: 12px; border: 1px solid #ddd; text-align:center; width: 150px;">Thao tác</th>
        </tr>
        <?php
        $stmt = $conn->prepare("SELECT * FROM magiamgia ORDER BY id DESC");
        $stmt->execute();
        $magiamgias = $stmt->fetchAll();
        
        foreach($magiamgias as $m):
        ?>
        <tr style="border-bottom: 1px solid #eee;">
            <td style="padding: 12px; border-right: 1px solid #eee; text-align:center; font-weight:bold;"><?= $m['id'] ?></td>
            
            <td style="padding: 12px; border-right: 1px solid #eee;">
                <span style="background: #fff8e1; color: #f39c12; border: 1px dashed #f39c12; padding: 5px 10px; border-radius: 4px; font-weight: bold; font-size: 16px; letter-spacing: 1px;">
                    <?= htmlspecialchars($m['maCode']) ?>
                </span>
            </td>
            
            <td style="padding: 12px; border-right: 1px solid #eee; text-align:center; color: #e74c3c; font-weight: bold; font-size: 18px;">
                -<?= $m['phanTramGiam'] ?>%
            </td>
            
            <td style="padding: 12px; text-align:center;">
                <a href="index.php?page=magiamgia&action=edit&id=<?= $m['id'] ?>" class="btn btn-primary" style="padding: 6px 12px; font-size: 13px;">Sửa</a>
                <a href="index.php?page=magiamgia&action=delete&id=<?= $m['id'] ?>" class="btn btn-danger" style="padding: 6px 12px; font-size: 13px;" onclick="return confirm('Xóa mã giảm giá này?');">Xóa</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>