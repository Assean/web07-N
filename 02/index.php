<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <div id="home">
        <?php
            include_once "./inc/header.php";
        ?>
        <section class="articles m-3">
        <?php
            $articles = $pdo->query("SELECT * FROM `articles`")->fetchAll();
            foreach($articles as $a){
        ?>
            <article class="article-item border m-2 p-2">
                <div class="article-title p-1">文章標題:<?=$a['title']?></div>
                <time class="article-date p-1">發佈日期:<?=$a['date']?></time>
                <div class="article-excerpt p-1">文章摘要:<?=mb_substr($a['content'],0,10)?></div>
                <a href="./article.php?id=<?=$a['id']?>" class="article-readmore p-1">閱讀更多</a>
            </article>
        <?php } ?>
        </section>
        <aside class="notifications m-3">
            <div class="notification-item border m-2 p-2">
                <div class="notification-title">通知標題:TEST</div>
                <time class="notification-date">發佈日期:2026/07/30</time>
            </div>
            <div class="notification-item border m-2 p-2">
                <div class="notification-title">通知標題:TEST</div>
                <time class="notification-date">發佈日期:2026/07/30</time>
            </div>
            <div class="notification-item border m-2 p-2">
                <div class="notification-title">通知標題:TEST</div>
                <time class="notification-date">發佈日期:2026/07/30</time>
            </div>
            <div class="notification-item border m-2 p-2">
                <div class="notification-title">通知標題:TEST</div>
                <time class="notification-date">發佈日期:2026/07/30</time>
            </div>
            <div class="notification-item border m-2 p-2">
                <div class="notification-title">通知標題:TEST</div>
                <time class="notification-date">發佈日期:2026/07/30</time>
            </div>
        </aside>
    </div>
</body>
</html>