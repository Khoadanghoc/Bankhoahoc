<?php
$conn = connectDB();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_luu'])) {
    $bank_id = strtoupper(trim($_POST['bank_id']));
    $account_no = trim($_POST['account_no']);
    $account_name = strtoupper(trim($_POST['account_name'])); 

    $sql = "UPDATE cauhinh SET bank_id = :bank_id, account_no = :account_no, account_name = :account_name WHERE id = 1";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        'bank_id' => $bank_id,
        'account_no' => $account_no,
        'account_name' => $account_name
    ]);
    
    $msg = "✅ Đã cập nhật thông tin tài khoản nhận tiền thành công!";
}

$stmt = $conn->query("SELECT * FROM cauhinh WHERE id = 1");
$cauhinh = $stmt->fetch();
?>

<h2 style="color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px;">⚙️ CẤU HÌNH THANH TOÁN (MÃ QR)</h2>
<?php if($msg != '') echo "<p style='color:green; font-weight:bold; background: #e8f8f5; padding: 10px; border-left: 4px solid #1abc9c;'>$msg</p>"; ?>

<div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05); max-width: 600px; margin-top: 20px;">
    <h3 style="margin-top:0; color: #e67e22;">🏦 Thông tin Tài khoản Nhận Tiền</h3>
    <p style="color: #7f8c8d; font-size: 14px; margin-bottom: 20px;">Thông tin này sẽ được dùng để tự động tạo mã QR trên trang thanh toán của khách hàng.</p>
    
    <form method="POST" action="index.php?page=cauhinh">
        <div style="margin-bottom: 15px;">
            <label style="font-weight:bold; display:block; margin-bottom:5px;">Mã Ngân Hàng (Viết tắt):</label>
            <input type="text" name="bank_id" value="<?= htmlspecialchars($cauhinh['bank_id']) ?>" required placeholder="VD: MB, VCB, TCB, ACB, VTB..." style="padding:10px; width:100%; border:1px solid #ccc; border-radius:4px; text-transform: uppercase;">
            <small style="color: #95a5a6;">Nhập đúng mã viết tắt (VD: MB Bank nhập là MB, Vietcombank nhập là VCB)</small>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="font-weight:bold; display:block; margin-bottom:5px;">Số Tài Khoản:</label>
            <input type="text" name="account_no" value="<?= htmlspecialchars($cauhinh['account_no']) ?>" required placeholder="Nhập số tài khoản..." style="padding:10px; width:100%; border:1px solid #ccc; border-radius:4px;">
        </div>

        <div style="margin-bottom: 25px;">
            <label style="font-weight:bold; display:block; margin-bottom:5px;">Tên Chủ Tài Khoản (Không dấu):</label>
            <input type="text" name="account_name" value="<?= htmlspecialchars($cauhinh['account_name']) ?>" required placeholder="VD: NGUYEN VAN A" style="padding:10px; width:100%; border:1px solid #ccc; border-radius:4px; text-transform: uppercase;">
        </div>
        
        <button type="submit" name="btn_luu" class="btn btn-primary" style="padding: 12px 25px; font-size: 16px; font-weight: bold; width: 100%;">💾 LƯU CẤU HÌNH</button>
    </form>
</div>