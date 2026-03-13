<?php
function connectDB() {
    $host = 'localhost';
    $dbname = 'twokademy';
    $user = 'root';
    $pass = ''; 
    try {
        $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch(PDOException $e) {
        die("Kết nối thất bại: " . $e->getMessage());
    }
}

function getMenu() {
    $conn = connectDB();
    $sql = "SELECT * FROM loai ORDER BY thuTu ASC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getLatestNews($n) {
    $conn = connectDB();
    $sql = "SELECT * FROM tinTuc ORDER BY id DESC LIMIT :n";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':n', $n, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getNewsDetail($idTinTuc) {
    $conn = connectDB();
    $sql = "SELECT * FROM tinTuc WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $idTinTuc, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getLatestProducts($n) {
    $conn = connectDB();
    $sql = "SELECT id, ten, gia, hinh FROM sanPham ORDER BY id DESC LIMIT :n";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':n', $n, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getFeaturedGroups() {
    $conn = connectDB();
    $sql = "SELECT * FROM loai WHERE noiBat = 1 ORDER BY thuTu ASC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getProductsByGroup($idLoai, $n) {
    $conn = connectDB();
    $sql = "SELECT id, ten, gia, hinh FROM sanPham WHERE loai = :loai ORDER BY id DESC LIMIT :n";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':loai', $idLoai, PDO::PARAM_INT);
    $stmt->bindParam(':n', $n, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getProductDetail($idSanPham) {
    $conn = connectDB();
    $sql = "SELECT * FROM sanPham WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $idSanPham, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function registerUser($user, $pass) {
    $conn = connectDB();

    $user = trim($user);
    $pass = trim($pass);

   
    if (!preg_match('/^[A-Za-z][A-Za-z0-9_]{3,19}$/', $user)) {
        return "Tên đăng nhập phải 4-20 ký tự, bắt đầu bằng chữ và không chứa ký tự đặc biệt!";
    }

    
    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/', $pass)) {
        return "Mật khẩu phải ≥8 ký tự, gồm chữ hoa, chữ thường và số!";
    }

    
    $stmt = $conn->prepare("SELECT user FROM taiKhoan WHERE user = :user");
    $stmt->bindParam(':user', $user);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        return "Tên đăng nhập đã tồn tại!";
    }

    
    $hash = password_hash($pass, PASSWORD_DEFAULT);

    $sql = "INSERT INTO taiKhoan (user, pass, quyen) VALUES (:user, :pass, 0)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':user', $user);
    $stmt->bindParam(':pass', $hash);

    if ($stmt->execute()) {
        return true;
    }

    return "Đăng ký thất bại!";
}



function loginUser($user, $pass) {
    $conn = connectDB();

    $sql = "SELECT * FROM taiKhoan WHERE user = :user";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':user', $user);
    $stmt->execute();

    $account = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($account && password_verify($pass, $account['pass'])) {
        return $account;
    }

    return false;
}
?>