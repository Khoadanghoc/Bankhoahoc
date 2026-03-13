<?php
require_once 'index_funs.php';
$latestNews = getLatestNews(5);
?>
<ul style="list-style: none; padding: 0;">
    <?php foreach($latestNews as $news): ?>
        <li style="background: white; padding: 10px; margin-bottom:10px; border-radius: 5px;">
            <a href="index.php?page=detail_news&id=<?= $news['id'] ?>">
                <?= htmlspecialchars($news['tieuDe']) ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>