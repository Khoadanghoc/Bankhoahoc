<?php
$conn = connectDB();
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$msg = '';
$err = '';

// 1. XỬ LÝ XÓA USER
if ($action == 'delete' && isset($_GET['user'])) {
    $user_xoa = $_GET['user'];
    
    // Bảo vệ: Không cho phép tự xóa tài khoản đang đăng nhập
    if ($user_xoa === $_SESSION['user']) {
        $err = "❌ Cảnh báo: Bạn không thể tự xóa tài khoản của chính mình!";
    } else {
        $stmt = $conn->prepare("DELETE FROM taikhoan WHERE user = :user");
        $stmt->execute(['user' => $user_xoa]);
        $msg = "🗑️ Đã xóa tài khoản '$user_xoa' thành công!";
    }
    $action = 'list';
}

// 2. XỬ LÝ PHÂN QUYỀN (THĂNG CẤP / GIÁNG CẤP)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_capnhat'])) {
    $user_edit = $_POST['user_edit'];
    $quyen = $_POST['quyen'];
    
    if ($user_edit === $_SESSION['user'] && $quyen == 0) {
        $err = "❌ Cảnh báo: Bạn không thể tự tước quyền Admin của chính mình!";
    } else {
        $stmt = $conn->prepare("UPDATE taikhoan SET quyen = :quyen WHERE user = :user");
        $stmt->execute(['quyen' => $quyen, 'user' => $user_edit]);
        $msg = "✅ Đã cập nhật quyền cho '$user_edit' thành công!";
    }
    $action = 'list';
}
?>

<h2 style="color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px;">👥 QUẢN LÝ NGƯỜI DÙNG</h2>
<?php if($msg != '') echo "<p style='color:green; font-weight:bold; background: #e8f8f5; padding: 10px; border-left: 4px solid #1abc9c;'>$msg</p>"; ?>
<?php if($err != '') echo "<p style='color:#c0392b; font-weight:bold; background: #fceceb; padding: 10px; border-left: 4px solid #e74c3c;'>$err</p>"; ?>

<?php if ($action == 'list'): ?>
    <table style="width: 100%; border-collapse: collapse; text-align: left; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
        <tr style="background: #34495e; color: white;">
            <th style="padding: 12px; border: 1px solid #ddd; width: 50px; text-align:center;">STT</th>
            <th style="padding: 12px; border: 1px solid #ddd;">Tên đăng nhập (Username)</th>
            <th style="padding: 12px; border: 1px solid #ddd; text-align:center;">Quyền hạn</th>
            <th style="padding: 12px; border: 1px solid #ddd; text-align:center; width: 220px;">Thao tác</th>
        </tr>
        <?php
        $stmt = $conn->prepare("SELECT user, quyen FROM taikhoan ORDER BY quyen DESC, user ASC");
        $stmt->execute();
        $users = $stmt->fetchAll();
        $stt = 1;
        
        foreach($users as $u):
            $is_me = ($u['user'] === $_SESSION['user']); // Đánh dấu acc đang login
        ?>
        <tr style="border-bottom: 1px solid #eee; <?= $is_me ? 'background-color: #fdfaf0;' : '' ?>">
            <td style="padding: 12px; border-right: 1px solid #eee; text-align:center; font-weight:bold;"><?= $stt++ ?></td>
            
            <td style="padding: 12px; border-right: 1px solid #eee; font-size: 16px;">
                <b><?= htmlspecialchars($u['user']) ?></b>
                <?= $is_me ? '<span style="color: #e67e22; font-size: 12px; font-weight: bold; margin-left: 10px;">(Bạn)</span>' : '' ?>
            </td>
            
            <td style="padding: 12px; border-right: 1px solid #eee; text-align:center;">
                <form method="POST" action="index.php?page=taikhoan" style="display: flex; justify-content: center; gap: 5px;">
                    <input type="hidden" name="user_edit" value="<?= $u['user'] ?>">
                    <select name="quyen" style="padding: 5px; border-radius: 4px; <?= $u['quyen'] == 1 ? 'color: #e74c3c; font-weight: bold;' : '' ?>" <?= $is_me ? 'disabled' : '' ?>>
                        <option value="0" <?= $u['quyen'] == 0 ? 'selected' : '' ?>>Khách hàng</option>
                        <option value="1" <?= $u['quyen'] == 1 ? 'selected' : '' ?>>Quản trị viên (Admin)</option>
                    </select>
                    <?php if (!$is_me): ?>
                        <button type="submit" name="btn_capnhat" class="btn btn-primary" style="padding: 5px 10px; font-size: 12px;">Lưu</button>
                    <?php endif; ?>
                </form>
            </td>
            
            <td style="padding: 12px; text-align:center;">
                <?php if (!$is_me): ?>
                    <a href="index.php?page=taikhoan&action=delete&user=<?= urlencode($u['user']) ?>" class="btn btn-danger" style="padding: 6px 12px; font-size: 13px;" onclick="return confirm('Bạn có chắc chắn muốn XÓA vĩnh viễn tài khoản này?');">Xóa User</a>
                <?php else: ?>
                    <span style="color: #95a5a6; font-size: 13px; font-style: italic;">Không thể tự xóa</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>