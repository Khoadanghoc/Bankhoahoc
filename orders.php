<?php
session_start();
require_once 'index_funs.php';
$conn = connectDB();

// TRẠM GÁC: Chưa đăng nhập thì cấm vào
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

// Lấy danh sách tất cả đơn hàng của User này, xếp cái mới nhất lên đầu
$sql_orders = "SELECT * FROM donhang WHERE user = :user ORDER BY id DESC";
$stmt_orders = $conn->prepare($sql_orders);
$stmt_orders->execute(['user' => $user]);
$orders = $stmt_orders->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lịch sử đơn hàng - TwoKademy</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background: #f5f5f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        .orders-container { max-width: 900px; margin: 40px auto; }
        
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .page-header h2 { color: var(--primary); margin: 0; }
        .btn-back { padding: 10px 20px; background: white; border: 1px solid #ccc; border-radius: 5px; text-decoration: none; color: #333; font-weight: bold; transition: 0.3s; }
        .btn-back:hover { background: #eee; }

        /* Style cho từng khối đơn hàng */
        .order-card { background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); margin-bottom: 25px; overflow: hidden; }
        
        /* Header của đơn hàng (Mã đơn, Trạng thái) */
        .order-header { padding: 15px 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; background: #fafafa; }
        .order-id { font-weight: bold; color: #333; font-size: 16px; }
        .order-date { color: #888; font-size: 14px; margin-left: 15px; }
        .order-status { font-weight: bold; font-size: 14px; color: #f39c12; text-transform: uppercase; } /* Mặc định là màu cam Đang xử lý */

        /* Body chứa danh sách sản phẩm */
        .order-body { padding: 0 20px; }
        .product-item { display: flex; align-items: center; padding: 15px 0; border-bottom: 1px dashed #eee; }
        .product-item:last-child { border-bottom: none; }
        .product-img { width: 80px; height: 60px; object-fit: cover; border-radius: 4px; border: 1px solid #eee; margin-right: 15px; }
        .product-info { flex: 1; }
        .product-name { font-size: 16px; color: #333; margin-bottom: 5px; font-weight: 500; }
        .product-qty { color: #888; font-size: 14px; }
        .product-price { font-weight: bold; color: #e74c3c; font-size: 15px; }

        /* Footer chứa tổng tiền */
        .order-footer { padding: 15px 20px; background: #fffcf9; border-top: 1px solid #eee; display: flex; justify-content: flex-end; align-items: center; }
        .total-label { color: #555; margin-right: 15px; font-size: 16px; }
        .total-price { font-size: 22px; color: #ee4d2d; font-weight: bold; }
        
        /* Khi chưa có đơn hàng */
        .empty-orders { text-align: center; padding: 60px 20px; background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .empty-orders h3 { color: #555; margin-bottom: 15px; }
        .empty-orders a { display: inline-block; padding: 10px 25px; background: var(--primary); color: white; border-radius: 5px; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

    <div class="orders-container">
        <div class="page-header">
            <h2>📦 Lịch sử Đơn hàng của bạn</h2>
            <a href="index.php" class="btn-back">← Trở về Cửa hàng</a>
        </div>

        <?php if(count($orders) > 0): ?>
            <?php foreach($orders as $order): ?>
                
                <?php
                    $status_text = "Đang xử lý";
                    $status_color = "#f39c12"; // Màu cam
                    
                    if($order['trangThai'] == 1) {
                        $status_text = "Đã xác nhận";
                        $status_color = "#3498db"; // Màu xanh dương
                    } elseif($order['trangThai'] == 2) {
                        $status_text = "Hoàn thành";
                        $status_color = "#27ae60"; // Màu xanh lá
                    } elseif($order['trangThai'] == -1) {
                        $status_text = "Đã hủy";
                        $status_color = "#e74c3c"; // Màu đỏ
                    }
                ?>

                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <span class="order-id">Mã đơn: #<?= $order['id'] ?></span>
                            <span class="order-date">🕒 <?= date('d/m/Y - H:i', strtotime($order['ngay'])) ?></span>
                        </div>
                        <div class="order-status" style="color: <?= $status_color ?>;">
                            <?= $status_text ?>
                        </div>
                    </div>

                    <div class="order-body">
                        <?php
                            // Móc danh sách sản phẩm của Đơn hàng này ra (Dùng JOIN để lấy Tên và Hình từ bảng sanpham)
                            $sql_details = "SELECT ct.soLuong, ct.gia, sp.ten, sp.hinh 
                                            FROM chitietdonhang ct 
                                            JOIN sanpham sp ON ct.id_sanPham = sp.id 
                                            WHERE ct.id_donHang = :id_donHang";
                            $stmt_details = $conn->prepare($sql_details);
                            $stmt_details->execute(['id_donHang' => $order['id']]);
                            $details = $stmt_details->fetchAll();

                            foreach($details as $item):
                        ?>
                            <div class="product-item">
                                <img src="<?= htmlspecialchars($item['hinh']) ?>" class="product-img" alt="Hình">
                                
                                <div class="product-info">
                                    <div class="product-name"><?= htmlspecialchars($item['ten']) ?></div>
                                    <div class="product-qty">x<?= $item['soLuong'] ?></div>
                                </div>
                                
                                <div class="product-price">
                                    <?= number_format($item['gia'], 0, ',', '.') ?>đ
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="order-footer">
                        <span class="total-label">Thành tiền:</span>
                        <span class="total-price"><?= number_format($order['tongtien'], 0, ',', '.') ?> VNĐ</span>
                    </div>
                </div>

            <?php endforeach; ?>
        <?php else: ?>
            
            <div class="empty-orders">
                <div style="font-size: 60px; margin-bottom: 20px;">🛒</div>
                <h3>Bạn chưa có đơn hàng nào!</h3>
                <p style="color: #888; margin-bottom: 20px;">Hãy khám phá các khóa học thú vị của chúng tôi nhé.</p>
                <a href="index.php">Xem danh sách khóa học</a>
            </div>

        <?php endif; ?>
    </div>

</body>
</html>