<?php
session_start();

// TRẠM GÁC 3: Cấm vào thẳng trang đặt hàng nếu chưa login
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

include "connect.php";
date_default_timezone_set('Asia/Ho_Chi_Minh');
$order_id = rand(10000,99999);
$date = date("d/m/Y H:i");

$tong = 0;
?>

<style>
body{ font-family:Arial; background:#f5f5f5; }
.success-box{ width:800px; margin:50px auto; background:white; padding:30px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1); }
.success{ text-align:center; color:green; font-size:28px; margin-bottom:20px; font-weight:bold;}
.order-info{ margin-bottom:20px; line-height:1.8; padding: 15px; background: #e8f8f5; border-radius: 8px;}
.product{ display:flex; align-items:center; border-bottom:1px solid #ddd; padding:15px 0; }
.product img{ width:80px; height:60px; object-fit:cover; margin-right:15px; border-radius:6px; }
.name{ flex:1; font-weight:bold; }
.price{ color:#ee4d2d; font-weight:bold;}
.total{ text-align:right; font-size:22px; color:#ee4d2d; margin-top:20px; font-weight:bold; }
.btn{ margin-top:30px; text-align:center; }
.btn a{ padding:12px 25px; background:#ee4d2d; color:white; text-decoration:none; border-radius:6px; font-size: 16px; }
.btn a:hover{ background:#d73211; }
</style>

<div class="success-box">
    <div class="success">✅ Đặt hàng thành công!</div>
    <div class="order-info">
        <b>Mã đơn hàng:</b> #<?php echo $order_id ?><br>
        <b>Khách hàng:</b> <?php echo $_SESSION['user'] ?><br>
        <b>Thời gian đặt:</b> <?php echo $date ?><br>
        <b>Trạng thái:</b> Đang xử lý
    </div>
    <h3>Chi tiết đơn hàng</h3>

    <?php
    if(isset($_SESSION['cart'])){
        foreach($_SESSION['cart'] as $id => $soluong){
            $sql = "SELECT * FROM sanpham WHERE id=$id";
            $result = mysqli_query($conn,$sql);
            $row = mysqli_fetch_assoc($result);
            $tien = $row['gia'] * $soluong;
            $tong += $tien;
    ?>
    <div class="product">
        <img src="<?php echo $row['hinh']; ?>">
        <div class="name">
            <?php echo $row['ten']; ?><br>
            <span style="color:#666; font-weight:normal;">Số lượng: <?php echo $soluong ?></span>
        </div>
        <div class="price"><?php echo number_format($tien) ?> VND</div>
    </div>
    <?php
        }
    }
    ?>
    <div class="total">Tổng thanh toán: <?php echo number_format($tong) ?> VND</div>
    <div class="btn">
        <a href="index.php">Tiếp tục mua khóa học</a>
    </div>
</div>

<?php unset($_SESSION['cart']); ?>