<?php
$conn = connectDB();

// 1. TÍNH TỔNG DOANH THU (Chỉ cộng tiền của những đơn có trangThai = 2 tức là Hoàn thành)
$stmt_dt = $conn->query("SELECT SUM(tongtien) as tong_dt FROM donhang WHERE trangThai = 2");
$doanh_thu = $stmt_dt->fetch()['tong_dt'] ?? 0; // Nếu chưa bán được gì thì gán bằng 0

// 2. TỔNG SỐ ĐƠN HÀNG (Đếm tất cả)
$stmt_dh = $conn->query("SELECT COUNT(id) as tong_dh FROM donhang");
$so_don_hang = $stmt_dh->fetch()['tong_dh'] ?? 0;

// 3. TỔNG SỐ KHÓA HỌC
$stmt_sp = $conn->query("SELECT COUNT(id) as tong_sp FROM sanpham");
$so_khoa_hoc = $stmt_sp->fetch()['tong_sp'] ?? 0;

// 4. TỔNG SỐ HỌC VIÊN (Chỉ đếm user có quyền = 0)
$stmt_user = $conn->query("SELECT COUNT(user) as tong_user FROM taikhoan WHERE quyen = 0");
$so_hoc_vien = $stmt_user->fetch()['tong_user'] ?? 0;

?>

<style>
    /* CSS CHO CÁC THẺ THỐNG KÊ */
    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }
    .card {
        padding: 25px 20px;
        border-radius: 8px;
        color: white;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: 0.3s;
    }
    .card:hover { transform: translateY(-5px); }
    .card-info h3 { margin: 0 0 10px 0; font-size: 32px; font-weight: bold; }
    .card-info p { margin: 0; font-size: 16px; font-weight: 500; opacity: 0.9; text-transform: uppercase;}
    .card-icon { font-size: 45px; opacity: 0.5; }

    /* BẢNG ĐƠN HÀNG GẦN ĐÂY */
    .recent-orders { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05); }
    .recent-orders h3 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 15px; }
    .status-badge { padding: 4px 10px; border-radius: 15px; font-size: 12px; font-weight: bold; color: white; }
</style>

<h2 style="color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; margin-bottom: 25px;">📊 TỔNG QUAN HỆ THỐNG</h2>

<div class="dashboard-cards">
    <div class="card" style="background: linear-gradient(135deg, #2ecc71, #27ae60);">
        <div class="card-info">
            <h3><?= number_format($doanh_thu, 0, ',', '.') ?>đ</h3>
            <p>Doanh Thu Thực</p>
        </div>
        <div class="card-icon">💰</div>
    </div>

    <div class="card" style="background: linear-gradient(135deg, #3498db, #2980b9);">
        <div class="card-info">
            <h3><?= $so_don_hang ?></h3>
            <p>Tổng Đơn Hàng</p>
        </div>
        <div class="card-icon">🛒</div>
    </div>

    <div class="card" style="background: linear-gradient(135deg, #f1c40f, #f39c12);">
        <div class="card-info">
            <h3><?= $so_khoa_hoc ?></h3>
            <p>Khóa Học</p>
        </div>
        <div class="card-icon">📦</div>
    </div>

    <div class="card" style="background: linear-gradient(135deg, #9b59b6, #8e44ad);">
        <div class="card-info">
            <h3><?= $so_hoc_vien ?></h3>
            <p>Học Viên</p>
        </div>
        <div class="card-icon">👥</div>
    </div>
</div>

<div class="recent-orders">
    <h3>📝 5 Đơn Hàng Mới Nhất Chờ Xử Lý</h3>
    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <tr style="background: #f4f6f9; color: #333;">
            <th style="padding: 12px; border-bottom: 2px solid #ddd;">Mã ĐH</th>
            <th style="padding: 12px; border-bottom: 2px solid #ddd;">Khách hàng</th>
            <th style="padding: 12px; border-bottom: 2px solid #ddd;">Thời gian</th>
            <th style="padding: 12px; border-bottom: 2px solid #ddd; text-align: right;">Tổng tiền</th>
            <th style="padding: 12px; border-bottom: 2px solid #ddd; text-align: center;">Trạng thái</th>
        </tr>
        
        <?php
        // Lấy 5 đơn hàng mới nhất
        $stmt_5 = $conn->query("SELECT * FROM donhang ORDER BY id DESC LIMIT 5");
        $donhang_moi = $stmt_5->fetchAll();
        
        if (count($donhang_moi) > 0):
            foreach($donhang_moi as $dh):
                $bg_color = "#f39c12"; $status_text = "Đang xử lý";
                if($dh['trangThai'] == 1) { $bg_color = "#3498db"; $status_text = "Đã xác nhận"; }
                elseif($dh['trangThai'] == 2) { $bg_color = "#27ae60"; $status_text = "Hoàn thành"; }
                elseif($dh['trangThai'] == -1) { $bg_color = "#e74c3c"; $status_text = "Đã hủy"; }
        ?>
        <tr style="border-bottom: 1px solid #eee;">
            <td style="padding: 12px; font-weight: bold; color: #2c3e50;">#<?= $dh['id'] ?></td>
            <td style="padding: 12px;"><?= htmlspecialchars($dh['hoTen']) ?></td>
            <td style="padding: 12px; color: #7f8c8d; font-size: 14px;"><?= date('d/m/Y H:i', strtotime($dh['ngay'])) ?></td>
            <td style="padding: 12px; text-align: right; color: #e74c3c; font-weight: bold;"><?= number_format($dh['tongtien'], 0, ',', '.') ?>đ</td>
            <td style="padding: 12px; text-align: center;">
                <span class="status-badge" style="background: <?= $bg_color ?>;"><?= $status_text ?></span>
            </td>
        </tr>
        <?php 
            endforeach; 
        else: 
        ?>
            <tr><td colspan="5" style="text-align: center; padding: 20px; color: #7f8c8d;">Chưa có đơn hàng nào!</td></tr>
        <?php endif; ?>
    </table>
    
    <div style="text-align: right; margin-top: 15px;">
        <a href="index.php?page=donhang" style="color: #2980b9; text-decoration: none; font-weight: bold;">Xem tất cả đơn hàng ➔</a>
    </div>
</div>