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
            <div class="form-group" style="margin-bottom: 20px;">  
    <div style="position: relative;">
        <input type="password" name="pass" id="matkhau_login" required placeholder="Nhập mật khẩu..." style="width: 100%; padding: 12px; padding-right: 45px; border: 1px solid #ccc; border-radius: 5px; font-size: 15px; box-sizing: border-box;">
        
        <span id="eye_login" onclick="togglePasswordLogin()" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #888; font-size: 18px; user-select: none;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                <circle cx="12" cy="12" r="3"></circle>
            </svg>
        </span>
    </div>
</div>
            <button type="submit">Đăng nhập</button>
        </form>
        <p style="text-align:center; margin-top:15px;">Chưa có tài khoản? <a href="register.php" style="color:var(--accent);">Đăng ký ngay</a></p>
    </div>
    <script>
    function togglePasswordLogin() {
        var inputPass = document.getElementById("matkhau_login");
        var eyeIconSpan = document.getElementById("eye_login");

        const iconShow = `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>`;
 
        const iconHide = `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.32m3.12-1.53c1.05-.28 2.15-.43 3.3-.43 7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>`;

        if (inputPass.type === "password") {
            inputPass.type = "text";
            eyeIconSpan.innerHTML = iconHide; 
        } else {
            inputPass.type = "password";
            eyeIconSpan.innerHTML = iconShow; 
        }
    }
</script>
</body>
</html>