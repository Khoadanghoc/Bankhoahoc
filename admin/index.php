<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['quyen'] != 1) {
    header("Location: ../index.php"); 
    exit;
}

require_once '../index_funs.php'; 
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin - TwoKademy</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; display: flex; background: #f4f6f9; }
        .sidebar { width: 250px; background: #2c3e50; color: white; min-height: 100vh; padding-top: 20px; }
        .sidebar h2 { text-align: center; color: #f39c12; margin-bottom: 30px; }
        .sidebar a { display: block; color: #ecf0f1; padding: 15px 20px; text-decoration: none; border-bottom: 1px solid #34495e; transition: 0.3s; }
        .sidebar a:hover { background: #34495e; padding-left: 25px; color: #f39c12; }
        .main-content { flex: 1; padding: 20px; }
        .header { background: white; padding: 15px 25px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; border-radius: 8px;}
        .content-box { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .btn { padding: 8px 15px; text-decoration: none; color: white; border-radius: 4px; border: none; cursor: pointer; }
        .btn-danger { background: #e74c3c; }
        .btn-danger:hover { background: #c0392b; }
        .btn-primary { background: #3498db; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="index.php?page=dashboard">📊 Tổng quan</a>
        <a href="index.php?page=loai">📁 Quản lý Danh mục</a>
        <a href="index.php?page=sanpham">📦 Quản lý Khóa học</a>
        <a href="index.php?page=donhang">🛒 Quản lý Đơn hàng</a>
        <a href="index.php?page=taikhoan">👥 Quản lý User</a>
        <a href="index.php?page=binhluan">💬 Quản lý Bình luận</a>
        <a href="index.php?page=tintuc">📰 Quản lý Tin tức</a>
        <a href="index.php?page=magiamgia">🎟️ Quản lý Mã giảm giá</a>
        <a href="index.php?page=cauhinh">⚙️ Cấu hình Thanh toán</a>
        <a href="../index.php" style="color:#e74c3c; margin-top: 50px;">🔙 Trở về Website</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h3>Xin chào Sếp: <span style="color:#e67e22;"><?php echo $_SESSION['user']; ?></span></h3>
            <a href="../logout.php" class="btn btn-danger">Đăng xuất</a>
        </div>

        <div class="content-box">
            <?php
            if ($page == 'dashboard') { include 'dashboard.php'; } 
            elseif ($page == 'loai') { include 'loai.php'; } 
            elseif ($page == 'sanpham') { include 'sanpham.php'; } 
            elseif ($page == 'donhang') { include 'donhang.php'; } 
            elseif ($page == 'taikhoan') { include 'taikhoan.php'; } 
            elseif ($page == 'binhluan') { include 'binhluan.php'; } 
            elseif ($page == 'tintuc') { include 'tintuc.php'; } 
            elseif ($page == 'magiamgia') { include 'magiamgia.php'; } 
            elseif ($page == 'cauhinh') { include 'cauhinh.php'; } 
            else { echo "<h2>Tính năng này đang được phát triển...</h2>"; } 
            ?>
        </div>
    </div>

</body>
</html>