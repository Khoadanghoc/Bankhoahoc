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
    
    <style>
     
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
        .dropdown { position: relative; display: flex; align-items: center; height: 100%; }
        .dropdown-content { display: none; position: absolute; background-color: white; min-width: 250px; box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.15); z-index: 101; border-radius: 6px; top: 100%; left: 0; overflow: hidden; border: 1px solid #eee; flex-direction: column; }
        .dropdown:hover .dropdown-content { display: flex; animation: fadeIn 0.2s; }
        .dropdown-content a { color: #333 !important; padding: 12px 16px; text-decoration: none; display: block; font-weight: normal; border-bottom: 1px solid #f5f5f5; transition: 0.2s; white-space: nowrap; }
        .dropdown-content a:last-child { border-bottom: none; }
        .dropdown-content a:hover { background-color: #f3e5f5 !important; color: #6a1b9a !important; padding-left: 20px; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-5px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>
    <header>
        <div class="logo"><a href="index.php">TwoKademy</a></div>
        <nav>
            <a href="index.php">Trang chủ</a>
            <div class="dropdown">
                <a href="#" class="dropbtn" style="cursor: default; padding-bottom: 20px; margin-bottom: -20px;">Danh mục khóa học ▾</a>
                <div class="dropdown-content">
                    <?php
                    $menus = getMenu();
                    foreach($menus as $menu) {
                        echo "<a href='index.php?page=category&id={$menu['id']}'>{$menu['ten']}</a>";
                    }
                    ?>
                </div>
            </div>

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
            <a href="cart.php">🛒 Giỏ hàng (<?php echo $count; ?>)</a>
            <a href="index.php?page=news">Tin tức</a>
        </nav>
    </header>

    <div class="container">
        <?php if($page == 'home'): ?>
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
        <?php endif; ?>

        <div class="main-layout">
            <div class="left-col">
                <?php
                if ($page == 'home') { include 'hotproducts.php'; } 
                elseif ($page == 'detail_news') { include 'detail_news.php'; } 
                elseif ($page == 'detail_products') { include 'detail_products.php'; } 
                elseif ($page == 'category') { include 'category.php'; } 
                elseif ($page == 'news') { include 'news.php'; } 
                else { echo "<p>Trang không tồn tại.</p>"; }
                ?>
            </div>
            <div class="right-col">
                <h2 class="news-title">Tin tức mới</h2>
                <?php include 'right.php'; ?>
            </div>
        </div>
    </div>
    <footer>Khang and Khoa &copy; 2026</footer>

    <script src="script.js"></script>
    <script>
    function addCart(id){
        fetch("addcart.php?id="+id)
        .then(response => response.text())
        .then(data =>{
            if(data.trim() === "not_logged_in") {
                alert("Vui lòng đăng nhập để thêm khóa học vào giỏ!");
                window.location.href = "login.php";
            } else {
                alert("Đã thêm vào giỏ hàng");
                location.reload();
            }
        })
    }
    </script>
</body>
</html>