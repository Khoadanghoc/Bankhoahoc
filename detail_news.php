<?php
require_once 'index_funs.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$newsDetail = getNewsDetail($id);

// Mở kết nối DB trực tiếp ở đây để xử lý truy vấn Bình Luận
$conn = connectDB(); 

// ==========================================
// XỬ LÝ KHI NGƯỜI DÙNG BẤM NÚT "GỬI BÌNH LUẬN"
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_binhluan'])) {
    // Trạm gác: Chắc chắn đã đăng nhập mới cho lưu
    if (isset($_SESSION['user'])) {
        $noidung = trim($_POST['noidung']);
        
        if ($noidung != '') {
            $user = $_SESSION['user'];
            
            // Lưu vào database (dùng NOW() để lấy giờ hệ thống hiện tại)
            $sql_insert = "INSERT INTO binhluan (id_tinTuc, user, noidung, ngay_bl) VALUES (:id_tinTuc, :user, :noidung, NOW())";
            $stmt_insert = $conn->prepare($sql_insert);
            $stmt_insert->execute([
                'id_tinTuc' => $id, 
                'user' => $user, 
                'noidung' => $noidung
            ]);
            
            // Lưu xong thì dùng JS F5 lại trang để hiện bình luận mới, tránh bị gửi trùng 2 lần khi ấn F5
            echo "<script>window.location.href='index.php?page=detail_news&id=$id';</script>";
            exit;
        }
    }
}

if($newsDetail):
?>
    <div class="dynamic-content-area" style="background: white; border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
        
        <h2 style="color: var(--primary); font-size: 28px; margin-bottom: 15px;"><?= htmlspecialchars($newsDetail['tieuDe']) ?></h2>
        
        <div class="content" style="line-height: 1.8; font-size: 16px; color: #333; text-align: justify;">
            <?= $newsDetail['NoiDung'] ?>
        </div>
        
        <hr style="margin: 40px 0 20px; border: 0; border-top: 2px solid #eee;">
        
        <div class="comment-section">
            <h3 style="color: var(--primary); margin-bottom: 20px; border-left: 4px solid var(--accent); padding-left: 10px;">💬 Bình luận bài viết</h3>
            
            <?php if(isset($_SESSION['user'])): ?>
                <form method="POST" action="" style="margin-bottom: 30px; background: #f9f9f9; padding: 15px; border-radius: 8px; border: 1px solid #eee;">
                    <p style="font-weight: bold; margin-bottom: 10px; color: #2980b9;">👤 <?= $_SESSION['user'] ?></p>
                    <textarea name="noidung" rows="3" placeholder="Chia sẻ suy nghĩ của bạn về bài viết này..." required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; resize: vertical; font-family: inherit; font-size: 15px;"></textarea>
                    <button type="submit" name="btn_binhluan" style="margin-top: 10px; padding: 10px 25px; background: var(--primary); color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 15px; font-weight: bold; transition: 0.2s;" onmouseover="this.style.background='var(--primary-light)'" onmouseout="this.style.background='var(--primary)'">🚀 Gửi bình luận</button>
                </form>
            <?php else: ?>
                <div style="background: #fdf2e9; padding: 15px; border-radius: 8px; margin-bottom: 30px; border-left: 4px solid var(--accent);">
                    <p style="margin: 0;">🔒 Bạn cần <a href="login.php" style="color: var(--accent); font-weight: bold; text-decoration: underline;">Đăng nhập</a> để tham gia bình luận.</p>
                </div>
            <?php endif; ?>

            <div class="comment-list">
                <?php
                // Móc toàn bộ bình luận của bài viết này ra, thằng nào comment sau (mới nhất) thì nổi lên đầu (DESC)
                $sql_bl = "SELECT * FROM binhluan WHERE id_tinTuc = :id ORDER BY ngay_bl DESC";
                $stmt_bl = $conn->prepare($sql_bl);
                $stmt_bl->execute(['id' => $id]);
                $binhluans = $stmt_bl->fetchAll();
               if (count($binhluans) > 0):
                    foreach($binhluans as $bl):
                ?>
                    <div style="margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #f0f0f0;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                            <strong style="color: #2c3e50; font-size: 15px;">👤 <?= htmlspecialchars($bl['user']) ?></strong>
                            <small style="color: #95a5a6; font-style: italic;">🕒 <?= date('d/m/Y - H:i', strtotime($bl['ngay_bl'])) ?></small>
                        </div>
                        <p style="color: #444; margin: 0; line-height: 1.5; font-size: 15px;"><?= nl2br(htmlspecialchars($bl['noidung'])) ?></p>
                        
                        <?php if (!empty($bl['phanhoi'])): ?>
                            <div style="margin-top: 10px; margin-left: 20px; padding: 12px; background: #ebf5fb; border-left: 4px solid #2980b9; border-radius: 4px;">
                                <strong style="color: #2980b9; font-size: 14px;">👑 Admin TwoKademy</strong>
                                <p style="color: #333; margin: 5px 0 0 0; font-size: 14px;"><?= nl2br(htmlspecialchars($bl['phanhoi'])) ?></p>
                            </div>
                        <?php endif; ?>
                        
                    </div>
                <?php 
                    endforeach;
                else: 
                ?>
                    <p style="color: #7f8c8d; font-style: italic; text-align: center; padding: 20px; background: #fafafa; border-radius: 5px;">Chưa có bình luận nào. Hãy trở thành người đầu tiên bóc tem bài viết này! 🏆</p>
                <?php endif; ?>
            </div>
        </div>

    </div>
<?php else: ?>
    <div style="text-align: center; padding: 50px;">
        <h2>Trang không tồn tại hoặc đã bị xóa.</h2>
    </div>
<?php endif; ?>