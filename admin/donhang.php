<?php
$conn = connectDB();
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$msg = '';

// ==========================================
// 1. XỬ LÝ XÓA ĐƠN HÀNG
// ==========================================
if ($action == 'delete' && isset($_GET['id'])) {
    $id_xoa = $_GET['id'];
    
    // Nguyên tắc: Phải xóa Chi tiết đơn hàng trước, rồi mới xóa Đơn hàng (ràng buộc dữ liệu)
    $stmt_ct = $conn->prepare("DELETE FROM chitietdonhang WHERE id_donHang = :id");
    $stmt_ct->execute(['id' => $id_xoa]);
    
    $stmt_dh = $conn->prepare("DELETE FROM donhang WHERE id = :id");
    $stmt_dh->execute(['id' => $id_xoa]);
    
    $msg = "🗑️ Đã xóa đơn hàng thành công!";
    $action = 'list';
}

// ==========================================
// 2. XỬ LÝ CẬP NHẬT TRẠNG THÁI ĐƠN HÀNG
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_capnhat'])) {
    $id_edit = $_POST['id_donhang'];
    $trangThaiMoi = $_POST['trangThai'];
    
    $sql_update = "UPDATE donhang SET trangThai = :trangThai WHERE id = :id";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->execute(['trangThai' => $trangThaiMoi, 'id' => $id_edit]);
    
    $msg = "✅ Cập nhật trạng thái đơn hàng #$id_edit thành công!";
    $action = 'list';
}
?>

<h2 style="color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px;">🛒 QUẢN LÝ ĐƠN HÀNG</h2>
<?php if($msg != '') echo "<p style='color:green; font-weight:bold; background: #e8f8f5; padding: 10px; border-left: 4px solid #1abc9c;'>$msg</p>"; ?>

<?php if ($action == 'detail' && isset($_GET['id'])): ?>
    <?php
    $id_donhang = $_GET['id'];
    
    // 1. Lấy thông tin chung của đơn hàng
    $stmt_dh = $conn->prepare("SELECT * FROM donhang WHERE id = :id");
    $stmt_dh->execute(['id' => $id_donhang]);
    $order = $stmt_dh->fetch();
    
    if($order):
    ?>
    <div style="margin-bottom: 20px;">
        <a href="index.php?page=donhang" class="btn" style="background:#95a5a6; padding: 8px 15px;">← Quay lại danh sách</a>
    </div>

    <div style="display: flex; gap: 20px;">
        <div style="flex: 1;">
            <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05); margin-bottom: 20px;">
                <h3 style="margin-top:0; color: #2980b9; border-bottom: 1px solid #eee; padding-bottom: 10px;">📍 Thông tin Nhận hàng</h3>
                <p><b>Mã đơn hàng:</b> #<?= $order['id'] ?></p>
                <p><b>Tài khoản đặt:</b> <?= htmlspecialchars($order['user']) ?></p>
                <p><b>Họ và tên:</b> <?= htmlspecialchars($order['hoTen']) ?></p>
                <p><b>Số điện thoại:</b> <?= htmlspecialchars($order['sdt']) ?></p>
                <p><b>Địa chỉ/Ghi chú:</b> <?= nl2br(htmlspecialchars($order['diaChi'])) ?></p>
                <p><b>Thời gian đặt:</b> <?= date('d/m/Y H:i', strtotime($order['ngay'])) ?></p>
                <?php if($order['maGiamGia'] != ''): ?>
                    <p><b>Mã giảm giá đã dùng:</b> <span style="color:var(--accent); font-weight:bold;"><?= htmlspecialchars($order['maGiamGia']) ?></span></p>
                <?php endif; ?>
            </div>

            <div style="background: #fff8e1; padding: 20px; border-radius: 8px; border: 1px solid #ffe082;">
                <h3 style="margin-top:0; color: #d35400;">⚙️ Cập nhật trạng thái</h3>
                <form method="POST" action="index.php?page=donhang">
                    <input type="hidden" name="id_donhang" value="<?= $order['id'] ?>">
                    <select name="trangThai" style="width: 100%; padding: 10px; margin-bottom: 15px; border-radius: 5px; font-weight: bold;">
                        <option value="0" <?= ($order['trangThai'] == 0) ? 'selected' : '' ?>>⏳ Đang xử lý</option>
                        <option value="1" <?= ($order['trangThai'] == 1) ? 'selected' : '' ?>>📦 Đã xác nhận (Đang giao)</option>
                        <option value="2" <?= ($order['trangThai'] == 2) ? 'selected' : '' ?>>✅ Hoàn thành</option>
                        <option value="-1" <?= ($order['trangThai'] == -1) ? 'selected' : '' ?>>❌ Đã hủy</option>
                    </select>
                    <button type="submit" name="btn_capnhat" class="btn btn-primary" style="width: 100%; padding: 10px; font-size: 16px;">💾 Lưu Trạng Thái</button>
                </form>
            </div>
        </div>

        <div style="flex: 2; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
            <h3 style="margin-top:0; color: #2980b9; border-bottom: 1px solid #eee; padding-bottom: 10px;">🛍️ Chi tiết Khóa học</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <tr style="background: #f9f9f9;">
                    <th style="padding: 10px; border-bottom: 2px solid #ddd; text-align: left;">Sản phẩm</th>
                    <th style="padding: 10px; border-bottom: 2px solid #ddd; text-align: center; width: 80px;">SL</th>
                    <th style="padding: 10px; border-bottom: 2px solid #ddd; text-align: right; width: 120px;">Đơn giá</th>
                </tr>
                <?php
                // Móc danh sách sản phẩm từ bảng chitietdonhang JOIN với sanpham
                $sql_ct = "SELECT ct.*, sp.ten, sp.hinh FROM chitietdonhang ct JOIN sanpham sp ON ct.id_sanPham = sp.id WHERE ct.id_donHang = :id";
                $stmt_ct = $conn->prepare($sql_ct);
                $stmt_ct->execute(['id' => $id_donhang]);
                $chitiet = $stmt_ct->fetchAll();
                
                foreach($chitiet as $item):
                ?>
                <tr>
                    <td style="padding: 10px; border-bottom: 1px solid #eee; display: flex; align-items: center;">
                        <img src="../<?= $item['hinh'] ?>" style="width: 50px; height: 40px; object-fit: cover; border-radius: 4px; margin-right: 15px;">
                        <b><?= htmlspecialchars($item['ten']) ?></b>
                    </td>
                    <td style="padding: 10px; border-bottom: 1px solid #eee; text-align: center;"><?= $item['soLuong'] ?></td>
                    <td style="padding: 10px; border-bottom: 1px solid #eee; text-align: right; color: #e74c3c; font-weight: bold;">
                        <?= number_format($item['gia'], 0, ',', '.') ?>đ
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
            
            <div style="text-align: right; margin-top: 20px; font-size: 20px;">
                Tổng thanh toán: <b style="color: #e74c3c; font-size: 24px;"><?= number_format($order['tongtien'], 0, ',', '.') ?> VNĐ</b>
            </div>
        </div>
    </div>
    <?php else: ?>
        <p>Không tìm thấy đơn hàng!</p>
    <?php endif; ?>
<?php endif; ?>


<?php if ($action == 'list'): ?>
    <table style="width: 100%; border-collapse: collapse; text-align: left; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
        <tr style="background: #34495e; color: white;">
            <th style="padding: 12px; border: 1px solid #ddd; text-align:center; width: 80px;">Mã ĐH</th>
            <th style="padding: 12px; border: 1px solid #ddd;">Khách hàng</th>
            <th style="padding: 12px; border: 1px solid #ddd; text-align:center;">Thời gian đặt</th>
            <th style="padding: 12px; border: 1px solid #ddd; text-align:right;">Tổng tiền</th>
            <th style="padding: 12px; border: 1px solid #ddd; text-align:center; width: 140px;">Trạng thái</th>
            <th style="padding: 12px; border: 1px solid #ddd; text-align:center; width: 150px;">Thao tác</th>
        </tr>
        <?php
        $sql = "SELECT * FROM donhang ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $donhangs = $stmt->fetchAll();
        
        foreach($donhangs as $dh):
            // Setup màu và chữ cho Trạng thái
            $bg_color = "#f39c12"; $status_text = "Đang xử lý";
            if($dh['trangThai'] == 1) { $bg_color = "#3498db"; $status_text = "Đã xác nhận"; }
            elseif($dh['trangThai'] == 2) { $bg_color = "#27ae60"; $status_text = "Hoàn thành"; }
            elseif($dh['trangThai'] == -1) { $bg_color = "#e74c3c"; $status_text = "Đã hủy"; }
        ?>
        <tr style="border-bottom: 1px solid #eee;">
            <td style="padding: 12px; border-right: 1px solid #eee; text-align:center; font-weight:bold;">#<?= $dh['id'] ?></td>
            
            <td style="padding: 12px; border-right: 1px solid #eee;">
                <b><?= htmlspecialchars($dh['hoTen']) ?></b><br>
                <small style="color: #7f8c8d;">ĐT: <?= htmlspecialchars($dh['sdt']) ?></small>
            </td>
            
            <td style="padding: 12px; border-right: 1px solid #eee; text-align:center; font-size: 14px; color: #555;">
                <?= date('d/m/Y H:i', strtotime($dh['ngay'])) ?>
            </td>
            
            <td style="padding: 12px; border-right: 1px solid #eee; text-align:right; font-weight:bold; color:#e74c3c;">
                <?= number_format($dh['tongtien'], 0, ',', '.') ?>đ
            </td>
            
            <td style="padding: 12px; border-right: 1px solid #eee; text-align:center;">
                <span style="background: <?= $bg_color ?>; color: white; padding: 4px 10px; border-radius: 15px; font-size: 12px; font-weight: bold;">
                    <?= $status_text ?>
                </span>
            </td>
            
            <td style="padding: 12px; text-align:center;">
                <a href="index.php?page=donhang&action=detail&id=<?= $dh['id'] ?>" class="btn btn-primary" style="padding: 6px 12px; font-size: 13px; background: #2980b9;">Xem / Sửa</a>
                <a href="index.php?page=donhang&action=delete&id=<?= $dh['id'] ?>" class="btn btn-danger" style="padding: 6px 12px; font-size: 13px;" onclick="return confirm('CẢNH BÁO: Bạn có chắc chắn muốn xóa đơn hàng này? Thường thì chỉ nên chuyển trạng thái thành Đã Hủy!');">Xóa</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>