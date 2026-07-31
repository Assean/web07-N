<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <div id="friends-page">
        <?php
            include_once "./inc/header.php";
            if(!isset($_SESSION['user']))exit(header("location:./login.php"));
            $user = $pdo->query("SELECT * FROM `users` WHERE `username` = '{$_GET['username']}'")->fetch();
        ?>
       
       <div class="profile-header">
            <div class="profile-username"><?=$user['username']?></div>
            <img src="<?=$user['img']?>" alt="" class="profile-avatar">
            <div class="profile-bio"><?=$user['bio']?></div>
       </div>

       <div class="profile-content">
        <?php
            $article = $pdo->query("SELECT * FROM `articles` WHERE `WP` = '{$_GET['username']}'")->fetchAll();
            foreach($article as $row){
        ?>
            <article class="article-item border m-2 p-2">
                <div class="article-title"><?=$row['title']?></div>
                <time class="article-date"><?=$row['date']?></time>
                <div class="article-excerpt"><?=mb_substr($row['content'],0,10)?></div>
                <a href="./article.php?id=<?=$row['id']?>" class="article-readmore">閱讀更多</a>
            </article>
        <?php
            }
        ?>
       </div>
       <div class="profile-friend-actions">
            <?php
                $fetch = $pdo->query("SELECT * FROM `friends` WHERE (`send` = '{$_SESSION['user']}' AND `you` = '{$_GET['username']}') OR (`you` = '{$_SESSION['user']}' AND `send` = '{$_GET['username']}')")->fetch();
                if($user['username'] === $_SESSION['user']){
                    exit;
                }
                if($fetch&&$fetch['status'] === 'friend'){
            ?>
                <button onclick="location.href='./api/friend_no.php?id=<?=$fetch['id']?>'">移除好友</button>
            <?php }elseif($fetch&&$fetch['status'] === 'pending'){ ?>
                <button onclick="location.href='./api/friend_no.php?id=<?=$fetch['id']?>'">移除好友申請</button>
            <?php }else{ ?>
                <button onclick="location.href='./api/friend_add.php?you=<?=$user['username']?>'">申請好友</button>
            <?php } ?>
       </div>

    </div>
    
</body>
</html>