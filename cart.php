<?php
session_start();

// TRẠM GÁC: Chưa đăng nhập cấm vô xem giỏ hàng
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

include "connect.php";
?>

<h2 class="title" style="color: #6a1b9a; text-align:center; margin-top:30px; margin-bottom: 20px;">🛒 GIỎ HÀNG CỦA BẠN</h2>

<style>
body{ font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#f4f6f9; margin: 0; padding-bottom: 50px;}
.cart{ width:90%; max-width: 900px; margin:auto; background:white; padding:30px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.05); }

/* Header của Giỏ hàng chứa nút Lịch sử */
.cart-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 20px; }
.btn-back { text-decoration: none; color: #7f8c8d; font-weight: bold; transition: 0.2s; }
.btn-back:hover { color: #e67e22; }
.btn-history { background: #2980b9; color: white; text-decoration: none; padding: 10px 20px; border-radius: 5px; font-weight: bold; transition: 0.3s; box-shadow: 0 2px 5px rgba(41, 128, 185, 0.3);}
.btn-history:hover { background: #1c5980; transform: translateY(-2px); }

/* Các item trong giỏ */
.item{ display:flex; align-items:center; border-bottom:1px dashed #ddd; padding:20px 0; transition: 0.2s; }
.item:hover { background: #fafafa; }
.item img{ width:120px; height:80px; object-fit:cover; border-radius:6px; margin-right:20px; border: 1px solid #eee; }
.info{ flex:1; }
.name{ font-size:18px; font-weight:bold; margin-bottom:8px; color: #2c3e50; }
.price{ color:#7f8c8d; font-size:15px; font-weight: 500;}

/* Nút tăng giảm số lượng */
.qty{ width:130px; display: flex; align-items: center; justify-content: center; gap: 10px;}
.qty a { text-decoration: none; background: #ecf0f1; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; border-radius: 4px; color: #2c3e50; font-weight: bold; transition: 0.2s;}
.qty a:hover { background: #bdc3c7; }
.qty span { display:inline-block; width:30px; text-align:center; font-weight:bold; font-size: 16px;}

.totalprice{ width:150px; text-align:right; font-weight:bold; color:#e74c3c; font-size:18px; }
.remove { margin-left: 20px; }
.remove a { color: #e74c3c; text-decoration: none; font-weight: bold; padding: 8px 15px; background: #fceceb; border-radius: 5px; transition: 0.3s; font-size: 14px;}
.remove a:hover { background: #e74c3c; color: white; }

/* Tổng kết thanh toán */
.total{ text-align:right; font-size:22px; color:#e74c3c; margin-top:25px; font-weight:bold; border-top: 2px solid #eee; padding-top: 20px;}
.checkout{ margin-top:20px; text-align:right; }
.checkout button{ padding:15px 35px; background:#ee4d2d; color:white; border:none; font-size:18px; border-radius:5px; cursor:pointer; font-weight: bold; transition: 0.3s; box-shadow: 0 4px 10px rgba(238, 77, 45, 0.3);}
.checkout button:hover{ background:#d73211; transform: translateY(-2px); }

/* Giỏ hàng trống */
.empty-cart { text-align: center; padding: 50px 20px; }
.empty-cart img { width: 120px; margin-bottom: 20px; opacity: 0.7; }
.empty-cart h3 { font-size: 24px; margin-bottom: 10px; color: #2c3e50;}
.empty-cart p { color: #7f8c8d; font-size: 16px; margin-bottom: 25px; }
.shop-btn { padding: 12px 30px; background: #ee4d2d; color: white; border: none; border-radius: 6px; font-size: 16px; cursor: pointer; text-decoration: none; display: inline-block; transition: 0.3s; font-weight: bold;}
.shop-btn:hover { background: #d73211; }
</style>

<div class="cart">
    
    <div class="cart-header">
        <a href="index.php" class="btn-back">← Tiếp tục mua sắm</a>
        <a href="orders.php" class="btn-history">📦 Lịch sử mua hàng</a>
    </div>

<?php
// KIỂM TRA GIỎ HÀNG TRỐNG
if(!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0){
?>
    <div class="empty-cart">
        <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png">
        <h3>Giỏ hàng của bạn đang trống</h3>
        <p>Bạn chưa có khóa học nào trong giỏ. Khám phá các khóa học hấp dẫn và bắt đầu hành trình học tập ngay hôm nay!</p>
        <a href="index.php" class="shop-btn">Khám phá khóa học ngay</a>
    </div>
<?php
} else {
    // NẾU CÓ HÀNG THÌ IN DANH SÁCH RA
    $tong = 0;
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
            <div class="price">Đơn giá: <?php echo number_format($row['gia'], 0, ',', '.'); ?>đ</div>
        </div>
        <div class="qty">
            <a href="update_cart.php?id=<?php echo $id ?>&type=decrease">➖</a>
            <span><?php echo $soluong; ?></span>
            <a href="update_cart.php?id=<?php echo $id ?>&type=increase">➕</a>
        </div>
        <div class="totalprice"><?php echo number_format($tien, 0, ',', '.'); ?>đ</div>
        <div class="remove"><a href="remove_cart.php?id=<?php echo $row['id']; ?>">🗑 Xóa</a></div>
    </div>
<?php
    }
?>

    <div class="total">Tổng tiền: <?php echo number_format($tong, 0, ',', '.'); ?> VNĐ</div>

    <div class="checkout">
        <a href="checkout.php"><button>TIẾN HÀNH ĐẶT HÀNG ➔</button></a>
    </div>

<?php } ?>
</div>