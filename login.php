<?php
session_start(); 
require_once 'index_funs.php';
$error = '';
$msg = isset($_GET['msg']) ? "Đăng ký thành công! Vui lòng đăng nhập." : "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['user'];
    $pass = $_POST['pass'];

    
    $account = loginUser($user, $pass);
    
    if ($account) {
        
        $_SESSION['user'] = $account['user'];
        $_SESSION['quyen'] = $account['quyen'];
        
       
        header("Location: index.php");
        exit;
    } else {
        $error = "Sai tên đăng nhập hoặc mật khẩu!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Đăng nhập - TwoKademy</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-box { width: 400px; margin: 50px auto; padding: 30px; background: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .form-box input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        .form-box button { width: 100%; padding: 10px; background: var(--primary); color: white; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2 style="text-align:center; color: var(--primary);">ĐĂNG NHẬP</h2>
        
        <?php if($msg != '') echo "<p style='color:green; text-align:center;'>$msg</p>"; ?>
        <?php if($error != '') echo "<p style='color:red; text-align:center;'>$error</p>"; ?>
        
        <form method="POST" action="">
            <input type="text" name="user" placeholder="Tên đăng nhập" required>
            <input type="password" name="pass" placeholder="Mật khẩu" required>
            <button type="submit">Đăng nhập</button>
        </form>
        <p style="text-align:center; margin-top:15px;">Chưa có tài khoản? <a href="register.php" style="color:var(--accent);">Đăng ký ngay</a></p>
    </div>
</body>
</html>