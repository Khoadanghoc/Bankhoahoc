<?php
require_once 'index_funs.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$newsDetail = getNewsDetail($id);

if($newsDetail):
?>
    <div class="dynamic-content-area">
        <h2 style="color: var(--primary);"><?= htmlspecialchars($newsDetail['tieuDe']) ?></h2>
        <hr style="margin: 10px 0; border: 0; border-top: 1px solid var(--accent);">
        <div class="content">
            <?= $newsDetail['NoiDung'] ?>
        </div>
    </div>
<?php else: ?>
    <p>Tin tức không tồn tại.</p>
<?php endif; ?>