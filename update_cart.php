<?php
session_start();

$id = $_GET['id'];
$type = $_GET['type'];

if($type == "increase"){
$_SESSION['cart'][$id]++;
}

if($type == "decrease"){
$_SESSION['cart'][$id]--;

if($_SESSION['cart'][$id] <= 0){
unset($_SESSION['cart'][$id]);
}
}

header("Location: cart.php");
?>