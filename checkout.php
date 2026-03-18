<?php
session_start();
require_once 'index_funs.php';
$conn = connectDB();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

if((!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) && !isset($_GET['success'])) {
    header("Location: index.php");
    exit;
}

$user = $_SESSION['user'];

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_dathang'])) {
    $hoTen = trim($_POST['hoTen']);
    $sdt = trim($_POST['sdt']); 
    $email = trim($_POST['email']); 
  
    $diaChi = $email; 
    $maGiamGia = trim($_POST['maGiamGia']);
    
    $tong = 0;
    foreach($_SESSION['cart'] as $id => $soluong){
        $stmt = $conn->prepare("SELECT gia FROM sanpham WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        $tong += $row['gia'] * $soluong;
    }

    if(strtoupper($maGiamGia) == 'TWOKADEMY') {
        $tong = $tong - ($tong * 0.1); 
    }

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
    
    $order_id = $conn->lastInsertId();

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

    unset($_SESSION['cart']);
    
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
        .checkout-container { max-width: 1000px; margin: 40px auto; display: flex; gap: 30px; }
        .form-section { flex: 1.5; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 8px; color: #333; }
        .form-group input { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px; font-size: 15px; }
        .discount-box { display: flex; gap: 10px; }
        .discount-box input { flex: 1; border: 1px dashed var(--accent); color: var(--accent); font-weight: bold; text-transform: uppercase; font-size: 16px;}
        .btn-apply { padding: 0 25px; background: #2c3e50; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; transition: 0.3s;}
        
        .summary-section { flex: 1; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05); height: fit-content; position: sticky; top: 20px; }
        .product-item { display: flex; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 15px; }
        .product-item img { width: 60px; height: 45px; object-fit: cover; border-radius: 4px; margin-right: 15px; }
        .product-item .info { flex: 1; }
        .product-item .name { font-weight: bold; font-size: 14px; margin-bottom: 5px; }
        .product-item .price { color: #e74c3c; font-size: 14px; }
        .total-row { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 16px; }
        .final-price { font-size: 24px; color: #e74c3c; font-weight: bold; text-align: right; border-top: 2px solid #eee; padding-top: 15px; margin-bottom: 25px;}
        .btn-submit { width: 100%; padding: 15px; background: #ee4d2d; color: white; border: none; border-radius: 5px; font-size: 18px; font-weight: bold; cursor: pointer; transition: 0.3s; }

        .qr-box { max-width: 800px; margin: 50px auto; background: white; padding: 40px; border-radius: 12px; text-align: center; box-shadow: 0 5px 20px rgba(0,0,0,0.08); display: flex; gap: 30px; align-items: center;}
        .qr-left { flex: 1; border-right: 2px dashed #eee; padding-right: 30px;}
        .qr-right { flex: 1.2; text-align: left; padding-left: 10px;}
        .qr-image { width: 100%; max-width: 250px; border: 3px solid #2980b9; border-radius: 10px; padding: 10px; margin-bottom: 15px;}
        .bank-info { background: #f4f6f9; padding: 15px; border-radius: 8px; margin-bottom: 20px;}
        .bank-info p { margin: 8px 0; font-size: 15px;}
        .bank-info strong { color: #2c3e50; }
        .amount-highlight { font-size: 28px; color: #e74c3c; font-weight: bold; margin: 15px 0;}
        .btn-done { display: block; width: 100%; padding: 15px; background: #27ae60; color: white; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 16px; text-align: center; transition: 0.3s; margin-top: 20px;}
        .btn-done:hover { background: #219a52; transform: translateY(-2px);}
@media (max-width: 768px) {

    .product-grid {
        grid-template-columns: repeat(2, 1fr) !important; 
        gap: 10px;
    }
    @media (max-width: 480px) {
        .product-grid {
            grid-template-columns: 1fr !important; 
        }
    }

    .checkout-container {
        flex-direction: column !important; 
        margin: 15px auto !important;
        padding: 0 10px;
    }

    .checkout-container form > div[style*="display: flex"] {
        flex-direction: column !important;
        gap: 0 !important;
    }
    .qr-box {
        flex-direction: column !important;
        padding: 20px !important;
    }
    .qr-left {
        border-right: none !important;
        border-bottom: 2px dashed #eee;
        padding-right: 0 !important;
        padding-bottom: 20px;
        margin-bottom: 20px;
    }
    .section-title {
        font-size: 22px !important;
    }
    .btn-submit, .btn-done {
        font-size: 16px !important;
        padding: 12px !important;
    }
}
    </style>
</head>
<body>

    <?php if(isset($_GET['success']) && $_GET['success'] == 1): ?>
        <?php
            $order_id = htmlspecialchars($_GET['order_id']);

            $stmt = $conn->prepare("SELECT tongtien FROM donhang WHERE id = :id");
            $stmt->execute(['id' => $order_id]);
            $order = $stmt->fetch();
            $tongtien = $order['tongtien'];

            $stmt_ch = $conn->query("SELECT * FROM cauhinh WHERE id = 1");
            $cauhinh = $stmt_ch->fetch();
            
            $bank_id = $cauhinh['bank_id']; 
            $account_no = $cauhinh['account_no']; 
            $account_name = $cauhinh['account_name']; 
            
            $addInfo = "Thanh toan DH " . $order_id; 
            
            $qr_url = "https://img.vietqr.io/image/{$bank_id}-{$account_no}-compact2.png?amount={$tongtien}&addInfo=" . urlencode($addInfo) . "&accountName=" . urlencode($account_name);
        ?>

        <div class="qr-box">
            <div class="qr-left">
                <h3 style="color: #2980b9; margin-top: 0; margin-bottom: 20px;">Quét mã để thanh toán</h3>
                <img src="<?= $qr_url ?>" alt="Mã QR Thanh Toán" class="qr-image">
                <p style="color: #7f8c8d; font-size: 14px; margin: 0;">Sử dụng App Ngân hàng hoặc Momo để quét mã</p>
            </div>
            
            <div class="qr-right">
                <h2 style="color: #2c3e50; margin-top: 0;">Chuyển khoản thủ công</h2>
                <div class="amount-highlight"><?= number_format($tongtien, 0, ',', '.') ?> VNĐ</div>
                
                <div class="bank-info">
                    <p>Ngân hàng: <strong><?= $bank_id ?></strong></p>
                    <p>Số tài khoản: <strong><?= $account_no ?></strong></p>
                    <p>Chủ tài khoản: <strong><?= $account_name ?></strong></p>
                    <p>Nội dung: <strong style="color: #e67e22;"><?= $addInfo ?></strong></p>
                </div>
                
                <div style="background: #fff8e1; border-left: 4px solid #f39c12; padding: 10px; font-size: 13px; color: #d35400;">
                    ⚠️ Lưu ý: Vui lòng giữ nguyên nội dung chuyển khoản để hệ thống (Sếp) duyệt đơn nhanh nhất!
                </div>

                <a href="orders.php" class="btn-done">✅ TÔI ĐÃ CHUYỂN KHOẢN XONG</a>
                <div style="text-align: center; margin-top: 15px;">
                    <a href="index.php" style="color: #7f8c8d; text-decoration: none; font-size: 14px;">Để thanh toán sau, quay về trang chủ</a>
                </div>
            </div>
        </div>

    <?php else: ?>
        <div class="checkout-container">
            <div class="form-section">
                <h2 style="color: var(--primary); margin-bottom: 25px; border-bottom: 2px solid #eee; padding-bottom: 10px;">📧 Thông tin Nhận Khóa Học</h2>
                <form method="POST" action="" id="checkoutForm">
                    <div style="display: flex; gap: 20px;">
                        <div class="form-group" style="flex: 1;">
                            <label>Họ và tên của bạn</label>
                            <input type="text" name="hoTen" required placeholder="Nhập họ tên đầy đủ...">
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label>Số điện thoại Zalo</label>
                            <input type="tel" name="sdt" required placeholder="Nhập số điện thoại...">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Email nhận tài khoản học</label>
                        <input type="email" name="email" required placeholder="Ví dụ: nguyenvana@gmail.com">
                        <small style="color: #7f8c8d; display: block; margin-top: 5px;">* Mọi thông tin khóa học sẽ được gửi qua Email này. Vui lòng nhập chính xác!</small>
                    </div>
                    
                    <div class="form-group" style="margin-top: 30px;">
                        <label style="color: var(--accent);">🎟️ Mã giảm giá (Nếu có)</label>
                        <div class="discount-box">
                            <input type="text" name="maGiamGia" id="maGiamGiaInput" placeholder="Nhập mã giảm giá...">
                            <button type="button" class="btn-apply" id="btnApplyDiscount">Áp dụng</button>
                        </div>
                        <div id="discountMsg" style="margin-top: 8px; font-size: 14px; font-weight: bold;"></div>
                    </div>
            </div>

            <div class="summary-section">
                <h3 style="margin-bottom: 20px; color: #333;">🛒 Khóa học của bạn</h3>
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
                <div class="total-row" id="discountRow" style="display: none;">
                    <span style="color: #666;">Khuyến mãi mã code:</span>
                    <strong style="color: #27ae60;" id="discountAmountDisplay">- 0 VNĐ</strong>
                </div>
                <div class="final-price" id="finalPriceDisplay">
                    Tổng: <?= number_format($tong, 0, ',', '.') ?> VNĐ
                </div>
                <button type="submit" name="btn_dathang" class="btn-submit">ĐẶT HÀNG & THANH TOÁN QR</button>
                </form> 
            </div>
        </div>
    <?php endif; ?>

    <script>
        const baseTotal = <?= $tong ?? 0 ?>; 
        const btnApply = document.getElementById('btnApplyDiscount');
        const inputCode = document.getElementById('maGiamGiaInput');
        const msg = document.getElementById('discountMsg');
        const discountRow = document.getElementById('discountRow');
        const discountAmountDisplay = document.getElementById('discountAmountDisplay');
        const finalPriceDisplay = document.getElementById('finalPriceDisplay');

        btnApply.addEventListener('click', function() {
            const code = inputCode.value.trim().toUpperCase(); 
            if (code === 'TWOKADEMY') {
                const discount = baseTotal * 0.1;
                const newTotal = baseTotal - discount;
                msg.innerHTML = "<span style='color: #27ae60;'>✔️ Áp dụng mã thành công! Bạn được giảm 10%</span>";
                discountRow.style.display = "flex"; 
                discountAmountDisplay.innerText = "- " + new Intl.NumberFormat('vi-VN').format(discount) + " VNĐ";
                finalPriceDisplay.innerHTML = "Tổng: " + new Intl.NumberFormat('vi-VN').format(newTotal) + " VNĐ";
                finalPriceDisplay.style.color = "#27ae60"; 
            } else if (code === '') {
                msg.innerHTML = "<span style='color: #e74c3c;'>Vui lòng nhập mã giảm giá!</span>";
            } else {
                msg.innerHTML = "<span style='color: #e74c3c;'>❌ Mã giảm giá không hợp lệ hoặc đã hết hạn!</span>";
                discountRow.style.display = "none";
                finalPriceDisplay.innerHTML = "Tổng: " + new Intl.NumberFormat('vi-VN').format(baseTotal) + " VNĐ";
                finalPriceDisplay.style.color = "#e74c3c"; 
            }
        });
    </script>
</body>
</html>