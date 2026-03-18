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
        .form-box button { width: 100%; padding: 10px; background: var(--primary); color: white; border: none; border-radius: 5px; cursor: pointer; margin-top: 15px; font-size: 16px; }
        .form-box button:hover { opacity: 0.9; }
        
        /* CSS cho thẻ bọc con mắt */
        .password-container { position: relative; width: 100%; }
        .password-container input { 
            padding-right: 40px; /* Chừa chỗ cho con mắt, chữ không bị đè lên icon */ 
        }
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #7f8c8d;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
        }
        .toggle-password:hover { color: var(--primary); }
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

            <div class="password-container">
                <input 
                type="password"
                name="pass"
                id="passInput"
                placeholder="Mật khẩu"
                pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}"
                title="Ít nhất 8 ký tự gồm chữ hoa, chữ thường và số"
                required
                >
                <span class="toggle-password" onclick="togglePassword('passInput', this)">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                </span>
            </div>

            <div class="password-container">
                <input 
                type="password"
                name="repass"
                id="repassInput"
                placeholder="Nhập lại mật khẩu"
                required
                >
                <span class="toggle-password" onclick="togglePassword('repassInput', this)">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                </span>
            </div>

            <button type="submit">Đăng ký ngay</button>

        </form>
        
        <p style="text-align:center; margin-top:15px;">Đã có tài khoản? <a href="login.php" style="color:var(--accent);">Đăng nhập</a></p>
    </div>

    <script>
        function togglePassword(inputId, iconSpan) {
            const input = document.getElementById(inputId);
            
            // Mã SVG con mắt MỞ
            const eyeOpen = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>';
            
            // Mã SVG con mắt NHẮM (gạch chéo)
            const eyeClosed = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>';

            if (input.type === 'password') {
                input.type = 'text'; // Hiện chữ
                iconSpan.innerHTML = eyeClosed; // Đổi sang icon nhắm mắt
            } else {
                input.type = 'password'; // Giấu chữ
                iconSpan.innerHTML = eyeOpen; // Đổi lại icon mở mắt
            }
        }
    </script>
</body>
</html>