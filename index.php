<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start(); 
require_once 'index_funs.php';
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TwoKademy - Khóa học Lập trình & Thiết kế</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo"><a href="index.php">TwoKademy</a></div>
        <nav>
            <a href="index.php">Trang chủ</a>
            <?php
            $menus = getMenu();
            foreach($menus as $menu) {
                echo "<a href='#'>{$menu['ten']}</a>";
            }
            ?>
            
            <?php if(isset($_SESSION['user'])): ?>
                <a href="#" style="color: var(--accent); font-weight: bold;">Chào, <?= $_SESSION['user'] ?></a>
                <a href="logout.php">Đăng xuất</a>
            <?php else: ?>
                <a href="register.php">Đăng ký</a>
                <a href="login.php">Đăng nhập</a>
            <?php endif; ?>
            <?php
                $count = 0;

                if(isset($_SESSION['cart'])){
                foreach($_SESSION['cart'] as $sl){
                $count += $sl;
                }
                }
                ?>

                <a href="cart.php">
                🛒 Giỏ hàng (<?php echo $count; ?>)
                </a>
            <a href="#">Tin tức</a>
        </nav>
    </header>

    <div class="container">
        <h2 class="section-title">Sản phẩm mới nhất</h2>
        
        <div class="slider-wrapper">
            <div class="slides" id="slide-container">
                <img class="slide" src="https://images.unsplash.com/photo-1618761714954-0b8cd0026356?q=80&w=1000&auto=format&fit=crop" alt="Slide 1">
                <img class="slide" src="https://images.unsplash.com/photo-1611162617474-5b21e879e113?q=80&w=1000&auto=format&fit=crop" alt="Slide 2">
            </div>
        </div>

        <div style="margin-top: 20px;">
            <?php include 'newproducts.php'; ?>
        </div>

        <div class="main-layout">
            
            <div class="left-col">
                <?php
                if ($page == 'home') {
                    include 'hotproducts.php';
                } elseif ($page == 'detail_news') {
                    include 'detail_news.php';
                } elseif ($page == 'detail_products') {
                    include 'detail_products.php';
                } else {
                    echo "<p>Trang không tồn tại.</p>";
                }
                ?>
            </div>

            <div class="right-col">
                <h2 class="news-title">Tin tức mới</h2>
                <?php include 'right.php'; ?>
            </div>

        </div>
    </div>

    <footer>
        Khang and Khoa &copy; 2026
    </footer>

    <script src="script.js"></script>
</body>
</html>
<script>
function addCart(id){

fetch("addcart.php?id="+id)

.then(response => response.text())

.then(data =>{

alert("Đã thêm vào giỏ hàng");

location.reload();

})

}
</script>