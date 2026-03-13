<?php
require_once 'index_funs.php';
$error = '';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $user = $_POST['user'];
    $pass = $_POST['pass'];
    $repass = $_POST['repass'];

    if ($pass != $repass) {
        $error = "Mật khẩu nhập lại không khớp!";
    } else {

        $result = registerUser($user, $pass);

        if ($result === true) {

            header("Location: login.php?msg=success");
            exit;

        } else {

            $error = $result;

        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Đăng ký - TwoKademy</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-box { width: 400px; margin: 50px auto; padding: 30px; background: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .form-box input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        .form-box button { width: 100%; padding: 10px; background: var(--primary); color: white; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2 style="text-align:center; color: var(--primary);">ĐĂNG KÝ</h2>
        <?php if($error != '') echo "<p style='color:red; text-align:center;'>$error</p>"; ?>
        <form method="POST" action="" id="registerForm">

        <input 
        type="text" 
        name="user" 
        placeholder="Tên đăng nhập"
        pattern="^[A-Za-z][A-Za-z0-9_]{3,19}$"
        title="4-20 ký tự, bắt đầu bằng chữ"
        required
        >

        <input 
        type="password"
        name="pass"
        placeholder="Mật khẩu"
        pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}"
        title="Ít nhất 8 ký tự gồm chữ hoa, chữ thường và số"
        required
        >

        <input 
        type="password"
        name="repass"
        placeholder="Nhập lại mật khẩu"
        required
        >

        <button type="submit">Đăng ký ngay</button>

        </form>
        
        <p style="text-align:center; margin-top:15px;">Đã có tài khoản? <a href="login.php" style="color:var(--accent);">Đăng nhập</a></p>
    </div>
</body>
</html>