<?php
session_start();

// TRẠM GÁC 2: Chưa đăng nhập cấm vô xem giỏ hàng
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

include "connect.php";
?>

<h2 class="title">Giỏ hàng của bạn</h2>

<style>
body{ font-family:Arial; background:#f5f5f5; }
.title{ text-align:center; margin-top:20px; }
.cart{ width:80%; margin:auto; background:white; padding:20px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1); }
.item{ display:flex; align-items:center; border-bottom:1px solid #ddd; padding:20px 0; }
.item img{ width:120px; height:90px; object-fit:cover; border-radius:8px; margin-right:20px; }
.info{ flex:1; }
.name{ font-size:20px; font-weight:bold; margin-bottom:5px; }
.price{ color:#ee4d2d; font-size:18px; }
.qty{ width:120px; text-align:center; font-size:16px; }
.totalprice{ width:150px; text-align:center; font-weight:bold; color:#ee4d2d; font-size:18px; }
.total{ text-align:right; font-size:22px; color:#ee4d2d; margin-top:20px; font-weight:bold; }
.checkout{ margin-top:20px; text-align:right; }
.checkout button{ padding:12px 25px; background:#ee4d2d; color:white; border:none; font-size:16px; border-radius:5px; cursor:pointer; }
.checkout button:hover{ background:#d73211; }
.remove a { color: red; text-decoration: none; font-weight: bold; }
.remove a:hover { text-decoration: underline; }
.empty-cart { text-align: center; padding: 60px 20px; }
.empty-cart img { width: 150px; margin-bottom: 20px; opacity: 0.8; }
.empty-cart h3 { font-size: 26px; margin-bottom: 10px; }
.empty-cart p { color: #666; font-size: 16px; margin-bottom: 20px; }
.shop-btn { padding: 12px 25px; background: #ee4d2d; color: white; border: none; border-radius: 6px; font-size: 16px; cursor: pointer; }
.shop-btn:hover { background: #d73211; }
</style>

<div class="cart">
<?php
if(!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0){
?>
    <div class="empty-cart">
        <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png">
        <h3>Giỏ hàng của bạn đang trống</h3>
        <p>Bạn chưa có đơn hàng nào trong giỏ. Khám phá các khóa học hấp dẫn và bắt đầu hành trình học tập ngay hôm nay!</p>
        <a href="index.php"><button class="shop-btn">Khám phá khóa học</button></a>
    </div>
<?php
}
?>
<?php
$tong = 0;
if(isset($_SESSION['cart'])){
    foreach($_SESSION['cart'] as $id => $soluong){
        $sql = "SELECT * FROM sanpham WHERE id=$id";
        $result = mysqli_query($conn,$sql);
        $row = mysqli_fetch_assoc($result);
        $tien = $row['gia'] * $soluong;
        $tong += $tien;
?>
    <div class="item">
        <img src="<?php echo $row['hinh']; ?>">
        <div class="info">
            <div class="name"><?php echo $row['ten']; ?></div>
            <div class="price"><?php echo number_format($row['gia']); ?> VND</div>
        </div>
        <div class="qty">
            <a href="update_cart.php?id=<?php echo $id ?>&type=decrease" style="text-decoration:none;">➖</a>
            <span style="display:inline-block; width:30px; text-align:center; font-weight:bold;"><?php echo $soluong; ?></span>
            <a href="update_cart.php?id=<?php echo $id ?>&type=increase" style="text-decoration:none;">➕</a>
        </div>
        <div class="totalprice"><?php echo number_format($tien); ?> VND</div>
        <div class="remove"><a href="remove_cart.php?id=<?php echo $row['id']; ?>">🗑 Xóa</a></div>
    </div>
<?php
    }
}
?>

<div class="total">Tổng tiền: <?php echo number_format($tong); ?> VND</div>

<?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0){ ?>
    <div class="checkout">
        <a href="checkout.php"><button>Đặt hàng</button></a>
    </div>
<?php } ?>
</div>