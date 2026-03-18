<?php
session_start();
require_once 'index_funs.php';
$conn = connectDB();

// TRẠM GÁC: Cấm vào thẳng trang đặt hàng nếu chưa login
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

// Nếu giỏ hàng trống và không phải màn hình thành công thì đá về trang chủ
if((!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) && !isset($_GET['success'])) {
    header("Location: index.php");
    exit;
}

$user = $_SESSION['user'];

// ==========================================
// XỬ LÝ LƯU DATABASE KHI BẤM "ĐẶT HÀNG"
// ==========================================
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_dathang'])) {
    $hoTen = trim($_POST['hoTen']);
    $sdt = trim($_POST['sdt']);
    $diaChi = trim($_POST['diaChi']);
    $maGiamGia = trim($_POST['maGiamGia']);
    
    // Tính tổng tiền gốc
    $tong = 0;
    foreach($_SESSION['cart'] as $id => $soluong){
        $stmt = $conn->prepare("SELECT gia FROM sanpham WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        $tong += $row['gia'] * $soluong;
    }

    // Logic Mã Giảm Giá BẢO MẬT (Tính lại trên Server)
    if(strtoupper($maGiamGia) == 'TWOKADEMY') {
        $tong = $tong - ($tong * 0.1); 
    }

    // 1. LƯU VÀO BẢNG DONHANG
    $sql_dh = "INSERT INTO donhang (user, hoTen, sdt, diaChi, maGiamGia, tongtien, ngay, trangThai) 
               VALUES (:user, :hoTen, :sdt, :diaChi, :maGiamGia, :tongtien, NOW(), 0)";
    $stmt_dh = $conn->prepare($sql_dh);
    $stmt_dh->execute([
        'user' => $user,
        'hoTen' => $hoTen,
        'sdt' => $sdt,
        'diaChi' => $diaChi,
        'maGiamGia' => $maGiamGia,
        'tongtien' => $tong
    ]);
    
    // Lấy mã ID của đơn hàng vừa tạo để làm hóa đơn
    $order_id = $conn->lastInsertId();

    // 2. LƯU VÀO BẢNG CHITIETDONHANG
    foreach($_SESSION['cart'] as $id => $soluong){
        $stmt = $conn->prepare("SELECT gia FROM sanpham WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        
        $sql_ct = "INSERT INTO chitietdonhang (id_donHang, id_sanPham, soLuong, gia) VALUES (:id_donHang, :id_sanPham, :soLuong, :gia)";
        $stmt_ct = $conn->prepare($sql_ct);
        $stmt_ct->execute([
            'id_donHang' => $order_id,
            'id_sanPham' => $id,
            'soLuong' => $soluong,
            'gia' => $row['gia']
        ]);
    }

    // Xóa giỏ hàng
    unset($_SESSION['cart']);
    
    // Chuyển hướng đến chính nó kèm mã order_id để hiện thông báo thành công
    header("Location: checkout.php?success=1&order_id=$order_id");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh toán - TwoKademy</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background: #f5f5f5; }
        .checkout-container { max-width: 1100px; margin: 40px auto; display: flex; gap: 30px; }
        
        /* Cột trái: Form thông tin */
        .form-section { flex: 2; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 8px; color: #333; }
        .form-group input, .form-group textarea { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px; font-size: 15px; }
        .discount-box { display: flex; gap: 10px; }
        .discount-box input { flex: 1; border: 1px dashed var(--accent); color: var(--accent); font-weight: bold; text-transform: uppercase; font-size: 16px;}
        .btn-apply { padding: 0 25px; background: #2c3e50; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; transition: 0.3s;}
        .btn-apply:hover { background: #1a252f; }
        
        /* Cột phải: Tóm tắt đơn hàng */
        .summary-section { flex: 1; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05); height: fit-content; position: sticky; top: 20px; }
        .product-item { display: flex; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 15px; }
        .product-item img { width: 60px; height: 45px; object-fit: cover; border-radius: 4px; margin-right: 15px; }
        .product-item .info { flex: 1; }
        .product-item .name { font-weight: bold; font-size: 14px; margin-bottom: 5px; }
        .product-item .price { color: #e74c3c; font-size: 14px; }
        .total-row { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 16px; }
        .final-price { font-size: 24px; color: #e74c3c; font-weight: bold; text-align: right; border-top: 2px solid #eee; padding-top: 15px; margin-bottom: 25px; transition: 0.3s;}
        .btn-submit { width: 100%; padding: 15px; background: #ee4d2d; color: white; border: none; border-radius: 5px; font-size: 18px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-submit:hover { background: #d73211; }

        /* Giao diện Thành công */
        .success-box { max-width: 600px; margin: 80px auto; background: white; padding: 40px; border-radius: 10px; text-align: center; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        .success-icon { font-size: 60px; color: #27ae60; margin-bottom: 20px; }
        .order-code { font-size: 22px; color: var(--primary); font-weight: bold; margin: 20px 0; padding: 15px; background: #f3e5f5; border-radius: 5px; border: 1px dashed var(--primary); }
    </style>
</head>
<body>

    <?php if(isset($_GET['success']) && $_GET['success'] == 1): ?>
        <div class="success-box">
            <div class="success-icon">✅</div>
            <h2 style="color: #27ae60; margin-bottom: 10px;">ĐẶT HÀNG THÀNH CÔNG!</h2>
            <p style="color: #666; font-size: 16px;">Cảm ơn bạn đã tin tưởng và mua khóa học tại TwoKademy.</p>
            
            <div class="order-code">
                Mã đơn hàng của bạn: #<?= htmlspecialchars($_GET['order_id']) ?>
            </div>
            
            <p style="color: #888; margin-bottom: 30px;">Chúng tôi sẽ liên hệ với bạn trong thời gian sớm nhất để xác nhận đơn hàng.</p>
            
            <a href="index.php" style="display: inline-block; padding: 12px 30px; background: var(--primary); color: white; text-decoration: none; border-radius: 5px; font-weight: bold; transition: 0.3s;">
                ← Tiếp tục mua sắm
            </a>
            <a href="orders.php" style="display: inline-block; padding: 12px 30px; background: #ecf0f1; color: #333; text-decoration: none; border-radius: 5px; font-weight: bold; margin-left: 10px;">
                Xem lịch sử đơn hàng
            </a>
        </div>
    <?php else: ?>
    <div class="checkout-container">
            
            <div class="form-section">
                <h2 style="color: var(--primary); margin-bottom: 25px; border-bottom: 2px solid #eee; padding-bottom: 10px;">📍 Thông tin Nhận hàng</h2>
                
                <form method="POST" action="" id="checkoutForm">
                    <div style="display: flex; gap: 20px;">
                        <div class="form-group" style="flex: 1;">
                            <label>Họ và tên người nhận</label>
                            <input type="text" name="hoTen" required placeholder="Nhập họ tên...">
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label>Số điện thoại</label>
                            <input type="tel" name="sdt" required placeholder="Nhập số điện thoại...">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Địa chỉ nhận hàng (Email/Facebook nếu học Online)</label>
                        <textarea name="diaChi" rows="3" required placeholder="Ví dụ: Tòa nhà Bitexco, Q1, TP.HCM hoặc Email: nguyenvanA@gmail.com"></textarea>
                    </div>

                    <div class="form-group" style="margin-top: 30px;">
                        <label style="color: var(--accent);">🎟️ Mã giảm giá (Nếu có)</label>
                        <div class="discount-box">
                            <input type="text" name="maGiamGia" id="maGiamGiaInput" placeholder="Nhập mã giảm giá...">
                            <button type="button" class="btn-apply" id="btnApplyDiscount">Áp dụng</button>
                        </div>
                        <div id="discountMsg" style="margin-top: 8px; font-size: 14px; font-weight: bold;"></div>
                        
                        <div style="margin-top: 15px; padding: 12px 20px; background: #fff8e1; border: 1px solid #ffe082; color: #f39c12; border-radius: 5px; font-size: 14px;">
                            Mẹo: Nhập thử mã <b>TWOKADEMY</b> để được giảm 10%
                        </div>
                    </div>
                </div>

            <div class="summary-section">
                <h3 style="margin-bottom: 20px; color: #333;">🛒 Đơn hàng của bạn</h3>
                
                <div style="max-height: 300px; overflow-y: auto; margin-bottom: 20px;">
                    <?php
                    $tong = 0;
                    foreach($_SESSION['cart'] as $id => $soluong){
                        $stmt = $conn->prepare("SELECT * FROM sanpham WHERE id = :id");
                        $stmt->execute(['id' => $id]);
                        $row = $stmt->fetch();
                        $tien = $row['gia'] * $soluong;
                        $tong += $tien;
                    ?>
                        <div class="product-item">
                            <img src="<?= htmlspecialchars($row['hinh']) ?>">
                            <div class="info">
                                <div class="name"><?= htmlspecialchars($row['ten']) ?></div>
                                <div class="price"><?= number_format($row['gia'], 0, ',', '.') ?>đ <span style="color: #999; font-size: 12px;">x<?= $soluong ?></span></div>
                            </div>
                        </div>
                    <?php } ?>
                </div>

                <div class="total-row">
                    <span style="color: #666;">Tạm tính:</span>
                    <strong><?= number_format($tong, 0, ',', '.') ?> VNĐ</strong>
                </div>
                <div class="total-row">
                    <span style="color: #666;">Phí giao hàng:</span>
                    <strong style="color: #27ae60;">Miễn phí</strong>
                </div>
                
                <div class="total-row" id="discountRow" style="display: none;">
                    <span style="color: #666;">Khuyến mãi mã code:</span>
                    <strong style="color: #27ae60;" id="discountAmountDisplay">- 0 VNĐ</strong>
                </div>

                <div class="final-price" id="finalPriceDisplay">
                    Tổng: <?= number_format($tong, 0, ',', '.') ?> VNĐ
                </div>

                <button type="submit" name="btn_dathang" class="btn-submit">TIẾN HÀNH ĐẶT HÀNG</button>
                </form> <p style="text-align: center; margin-top: 15px; font-size: 13px; color: #999;">Nhấn "Đặt hàng" đồng nghĩa với việc bạn đồng ý tuân theo Điều khoản của TwoKademy</p>
            </div>
        </div>
    <?php endif; ?>

    <script>
        // Lấy tổng tiền từ PHP bỏ vào biến JS
        const baseTotal = <?= $tong ?? 0 ?>; 
        
        const btnApply = document.getElementById('btnApplyDiscount');
        const inputCode = document.getElementById('maGiamGiaInput');
        const msg = document.getElementById('discountMsg');
        const discountRow = document.getElementById('discountRow');
        const discountAmountDisplay = document.getElementById('discountAmountDisplay');
        const finalPriceDisplay = document.getElementById('finalPriceDisplay');

        // Lắng nghe sự kiện click vào nút Áp dụng
        btnApply.addEventListener('click', function() {
            const code = inputCode.value.trim().toUpperCase(); // Chuyển chữ thường thành chữ in hoa hết
            
            if (code === 'TWOKADEMY') {
                // Tính toán tiền giảm 10%
                const discount = baseTotal * 0.1;
                const newTotal = baseTotal - discount;

                // Cập nhật giao diện
                msg.innerHTML = "<span style='color: #27ae60;'>✔️ Áp dụng mã thành công! Bạn được giảm 10%</span>";
                discountRow.style.display = "flex"; // Hiện dòng giảm giá lên
                
                // Format lại số cho giống tiền Việt
                discountAmountDisplay.innerText = "- " + new Intl.NumberFormat('vi-VN').format(discount) + " VNĐ";
                finalPriceDisplay.innerHTML = "Tổng: " + new Intl.NumberFormat('vi-VN').format(newTotal) + " VNĐ";
                
                // Đổi màu số tiền tổng cho nó bắt mắt
                finalPriceDisplay.style.color = "#27ae60"; 
                
            } else if (code === '') {
                msg.innerHTML = "<span style='color: #e74c3c;'>Vui lòng nhập mã giảm giá!</span>";
            } else {
                msg.innerHTML = "<span style='color: #e74c3c;'>❌ Mã giảm giá không hợp lệ hoặc đã hết hạn!</span>";
                discountRow.style.display = "none"; // Giấu dòng giảm giá đi
                finalPriceDisplay.innerHTML = "Tổng: " + new Intl.NumberFormat('vi-VN').format(baseTotal) + " VNĐ";
                finalPriceDisplay.style.color = "#e74c3c"; // Trả lại màu đỏ gốc
            }
        });
    </script>
</body>
</html>