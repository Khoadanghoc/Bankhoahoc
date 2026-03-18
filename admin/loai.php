<?php
$conn = connectDB();
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$msg = '';

// ==========================================
// 1. XỬ LÝ LÊN / XUỐNG THỨ TỰ
// ==========================================
if (($action == 'moveup' || $action == 'movedown') && isset($_GET['id'])) {
    $id_hien_tai = $_GET['id'];
    
    // Lấy thông tin thằng đang được bấm
    $stmt = $conn->prepare("SELECT id, thuTu FROM loai WHERE id = :id");
    $stmt->execute(['id' => $id_hien_tai]);
    $current = $stmt->fetch();

    if ($current) {
        if ($action == 'moveup') {
            // Lên: Tìm thằng có thứ tự nhỏ hơn gần nhất (nằm ngay trên nó)
            $sql_doi = "SELECT id, thuTu FROM loai WHERE thuTu < :thuTu ORDER BY thuTu DESC LIMIT 1";
        } else {
            // Xuống: Tìm thằng có thứ tự lớn hơn gần nhất (nằm ngay dưới nó)
            $sql_doi = "SELECT id, thuTu FROM loai WHERE thuTu > :thuTu ORDER BY thuTu ASC LIMIT 1";
        }
        
        $stmt2 = $conn->prepare($sql_doi);
        $stmt2->execute(['thuTu' => $current['thuTu']]);
        $target = $stmt2->fetch();

        // Nếu tìm thấy thằng để đổi chỗ
        if ($target) {
            // Cập nhật thằng mục tiêu thành thứ tự của thằng hiện tại
            $stmtUpd1 = $conn->prepare("UPDATE loai SET thuTu = :thuTuMoi WHERE id = :id");
            $stmtUpd1->execute(['thuTuMoi' => $current['thuTu'], 'id' => $target['id']]);
            
            // Cập nhật thằng hiện tại thành thứ tự của thằng mục tiêu
            $stmtUpd2 = $conn->prepare("UPDATE loai SET thuTu = :thuTuMoi WHERE id = :id");
            $stmtUpd2->execute(['thuTuMoi' => $target['thuTu'], 'id' => $current['id']]);
        }
    }
    // Dùng JS để load lại trang xóa cái action trên URL đi
    echo "<script>window.location.href='index.php?page=loai';</script>";
    exit;
}

// ==========================================
// 2. XỬ LÝ XÓA
// ==========================================
if ($action == 'delete' && isset($_GET['id'])) {
    $id_xoa = $_GET['id'];
    $sql = "DELETE FROM loai WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute(['id' => $id_xoa]);
    $msg = "🗑️ Đã xóa danh mục thành công!";
    $action = 'list';
}

// ==========================================
// 3. XỬ LÝ THÊM / SỬA 
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ten = trim($_POST['ten']);
    $noiBat = isset($_POST['noiBat']) ? 1 : 0;

    if (isset($_POST['id_edit']) && $_POST['id_edit'] != '') {
        // CẬP NHẬT (Bỏ update cột thuTu)
        $id_edit = $_POST['id_edit'];
        $sql = "UPDATE loai SET ten=:ten, noiBat=:noiBat WHERE id=:id";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['ten'=>$ten, 'noiBat'=>$noiBat, 'id'=>$id_edit]);
        $msg = "✅ Cập nhật danh mục thành công!";
    } else {
        // THÊM MỚI (Tự động tính thứ tự)
        // Tìm số thứ tự to nhất hiện tại
        $stmtMax = $conn->query("SELECT MAX(thuTu) as maxTu FROM loai");
        $rowMax = $stmtMax->fetch();
        $thuTuMoi = ($rowMax['maxTu'] !== null) ? $rowMax['maxTu'] + 1 : 1;

        $sql = "INSERT INTO loai (ten, thuTu, noiBat) VALUES (:ten, :thuTu, :noiBat)";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['ten'=>$ten, 'thuTu'=>$thuTuMoi, 'noiBat'=>$noiBat]);
        $msg = "✅ Thêm danh mục mới thành công!";
    }
    $action = 'list';
}
?>

<h2 style="color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px;">📁 QUẢN LÝ DANH MỤC</h2>
<?php if($msg != '') echo "<p style='color:green; font-weight:bold; background: #e8f8f5; padding: 10px; border-left: 4px solid #1abc9c;'>$msg</p>"; ?>

<?php if ($action == 'add' || $action == 'edit'): ?>
    <?php
    $ten_cu = ''; $noiBat_cu = 0; $id_edit = '';
    if ($action == 'edit' && isset($_GET['id'])) {
        $id_edit = $_GET['id'];
        $stmt = $conn->prepare("SELECT * FROM loai WHERE id = :id");
        $stmt->execute(['id' => $id_edit]);
        $row = $stmt->fetch();
        if ($row) {
            $ten_cu = $row['ten'];
            $noiBat_cu = $row['noiBat'];
        }
    }
    ?>
    <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05); margin-bottom: 20px;">
        <h3 style="margin-top:0; color: #e67e22;"><?= ($action == 'edit') ? '✏️ Sửa Danh Mục' : '➕ Thêm Danh Mục Mới' ?></h3>
        
        <form method="POST" action="index.php?page=loai">
            <input type="hidden" name="id_edit" value="<?= $id_edit ?>">
            
            <div style="margin-bottom: 15px;">
                <label style="font-weight:bold; display:block; margin-bottom:5px;">Tên danh mục:</label>
                <input type="text" name="ten" value="<?= htmlspecialchars($ten_cu) ?>" required style="padding:10px; width:400px; border:1px solid #ccc; border-radius:4px;">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="cursor: pointer; font-weight: bold;">
                    <input type="checkbox" name="noiBat" value="1" <?= ($noiBat_cu == 1) ? 'checked' : '' ?> style="transform: scale(1.2); margin-right: 8px;"> 
                    Hiển thị nổi bật thành từng mảng ngoài trang chủ
                </label>
            </div>
            
            <button type="submit" class="btn btn-primary" style="padding: 10px 20px; font-size: 16px;">💾 Lưu lại</button>
            <a href="index.php?page=loai" class="btn" style="background:#95a5a6; padding: 10px 20px; font-size: 16px;">Hủy</a>
        </form>
    </div>
<?php endif; ?>

<?php if ($action == 'list'): ?>
    <a href="index.php?page=loai&action=add" class="btn btn-primary" style="margin-bottom: 15px; display: inline-block; padding: 10px 15px; background: #27ae60;">➕ Thêm Danh Mục Mới</a>
    
    <table style="width: 100%; border-collapse: collapse; text-align: left; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
        <tr style="background: #34495e; color: white;">
            <th style="padding: 12px; border: 1px solid #ddd; width: 50px; text-align:center;">ID</th>
            <th style="padding: 12px; border: 1px solid #ddd;">Tên danh mục</th>
            <th style="padding: 12px; border: 1px solid #ddd; text-align:center; width: 140px;">Thứ tự</th>
            <th style="padding: 12px; border: 1px solid #ddd; text-align:center; width: 120px;">Hiển thị</th>
            <th style="padding: 12px; border: 1px solid #ddd; text-align:center; width: 150px;">Thao tác</th>
        </tr>
        <?php
        $stmt = $conn->prepare("SELECT * FROM loai ORDER BY thuTu ASC");
        $stmt->execute();
        $loais = $stmt->fetchAll();
        $tong_so = count($loais);
        
        foreach($loais as $index => $l):
        ?>
        <tr style="border-bottom: 1px solid #eee;">
            <td style="padding: 12px; border-right: 1px solid #eee; text-align:center;"><?= $l['id'] ?></td>
            <td style="padding: 12px; border-right: 1px solid #eee; font-size: 16px; font-weight: bold; color: #2980b9;"><?= htmlspecialchars($l['ten']) ?></td>
            
            <td style="padding: 12px; border-right: 1px solid #eee;">
                <div style="display: flex; align-items: center; justify-content: center; gap: 15px;">
                    <span style="font-size: 16px; font-weight: bold; color: #e67e22; min-width: 20px; text-align: center;">
                        <?= $l['thuTu'] ?>
                    </span>
                    
                    <div style="display: flex; gap: 5px;">
                        <?php if ($index > 0): ?>
                            <a href="index.php?page=loai&action=moveup&id=<?= $l['id'] ?>" title="Đẩy lên" style="display: flex; align-items: center; justify-content: center; width: 28px; height: 28px; background: #fff; border: 1px solid #ccc; border-radius: 4px; color: #555; text-decoration: none; font-size: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);" onmouseover="this.style.background='#f0f0f0'; this.style.color='#2980b9';" onmouseout="this.style.background='#fff'; this.style.color='#555';">▲</a>
                        <?php else: ?>
                            <span style="display: inline-block; width: 30px; height: 30px;"></span> 
                        <?php endif; ?>

                        <?php if ($index < $tong_so - 1): ?>
                            <a href="index.php?page=loai&action=movedown&id=<?= $l['id'] ?>" title="Đẩy xuống" style="display: flex; align-items: center; justify-content: center; width: 28px; height: 28px; background: #fff; border: 1px solid #ccc; border-radius: 4px; color: #555; text-decoration: none; font-size: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);" onmouseover="this.style.background='#f0f0f0'; this.style.color='#e74c3c';" onmouseout="this.style.background='#fff'; this.style.color='#555';">▼</a>
                        <?php else: ?>
                            <span style="display: inline-block; width: 30px; height: 30px;"></span>
                        <?php endif; ?>
                    </div>
                </div>
            </td>

            <td style="padding: 12px; border-right: 1px solid #eee; text-align:center;">
                <?= ($l['noiBat'] == 1) ? '<span style="color:white; background:#27ae60; padding:3px 8px; border-radius:4px; font-size:12px;">Có</span>' : '<span style="color:white; background:#7f8c8d; padding:3px 8px; border-radius:4px; font-size:12px;">Không</span>' ?>
            </td>
            <td style="padding: 12px; text-align:center;">
                <a href="index.php?page=loai&action=edit&id=<?= $l['id'] ?>" class="btn btn-primary" style="padding: 6px 12px; font-size: 13px;">Sửa</a>
                <a href="index.php?page=loai&action=delete&id=<?= $l['id'] ?>" class="btn btn-danger" style="padding: 6px 12px; font-size: 13px;" onclick="return confirm('Bạn chắc chắn muốn xóa?');">Xóa</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>