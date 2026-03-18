<?php
session_start();

// TRẠM GÁC 1: Bắt buộc đăng nhập mới cho thêm vào giỏ
if(!isset($_SESSION['user'])){
    echo "not_logged_in";
    exit;
}

$id = $_GET['id'];

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

if(isset($_SESSION['cart'][$id])){
    $_SESSION['cart'][$id]++;
}else{
    $_SESSION['cart'][$id] = 1;
}

echo "success";
?>