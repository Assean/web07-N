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
            $user = $pdo->query("SELECT * FROM `users` WHERE `username` = '{$_SESSION['user']}'")->fetch();
        ?>
       
       <!-- 搜尋 -->
       <div class="friend-search-section">
            <form action="./api/s_f.php" method="post" class="friend-search-form m-3">
                <input type="text" name="key" class="search-input form-control w-25">
                <button class="search-submit-button btn btn-info m-2">搜尋</button>
            </form>
            <div class="search-result-list">
                <?php
                // $key = [];
                    $key = $_SESSION['key'] ?? [];
                    foreach($key as $k){
                ?>
                <div class="search-result-item m-3 p-2">
                    <div class="result-username m-1"><?=$k['username']?></div>
                    <a href="./friend-page.php?username=<?=$k['username']?>" class="view-profile-link">前往個人頁面</a>
                </div>
                <?php } ?>
            </div>
       </div>

       <!-- 好友 -->
       <div class="friend-list-section">
            <div class="section-title h1 d-flex justify-content-center">好友列表</div>
            <?php
                $friends = $pdo->query("SELECT * FROM `friends` WHERE (`send` = '{$_SESSION['user']}' OR `you` = '{$_SESSION['user']}') AND `status` = 'friend'")->fetchAll();
                foreach($friends as $row){
                if($row['send'] === $_SESSION['user']){
                    $you = $row['you'];
                }else{
                    $you = $row['send'];
                }
                $row_img = $pdo->query("SELECT * FROM `users` WHERE `username` = '$you'")->fetch();
            ?>
            <a href="./friend-page.php?username=<?=$you?>">
                <div class="friend-item">
                    <img src="<?=$row_img['img']?>" width="100" class="friend-avatar">
                    <div class="friend-name"><?=$you?></div>
                </div>
            </a>
            <?php } ?>
       </div>

       <!-- 我收到 -->
       <div class="incoming-requests-section">
       <div class="section-title h1 d-flex justify-content-center">收到的好友申請</div>
            <?php
                $requests = $pdo->query("SELECT * FROM `friends` WHERE `you` = '{$_SESSION['user']}' AND `status` = 'pending'")->fetchAll();
                foreach($requests as $row2){
                $row_img2 = $pdo->query("SELECT * FROM `users` WHERE `username` = '{$row2['send']}'")->fetch();
            ?>
            <div class="request-item">
                <img src="<?=$row_img2['img']?>" width="100" class="request-avatar">
                <div class="request-username"><?=$row_img2['username']?></div>
                <button class="accept-request-button" onclick="location.href='./api/friend_yes.php?id=<?=$row2['id']?>'">接受</button>
                <button class="reject-request-button" onclick="location.href='./api/friend_no.php?id=<?=$row2['id']?>'">拒絕</button>
            </div>
            <?php } ?>
       </div>

       <!-- 我發送 -->
       <div class="sent-requests-section">
       <div class="section-title h1 d-flex justify-content-center">發送的好友申請</div>
            <?php
                $requests2 = $pdo->query("SELECT * FROM `friends` WHERE `send` = '{$_SESSION['user']}' AND `status` = 'pending'")->fetchAll();
                foreach($requests2 as $row3){
                $row_img3 = $pdo->query("SELECT * FROM `users` WHERE `username` = '{$row3['you']}'")->fetch();
            ?>
            <div class="request-item">
                <img src="<?=$row_img3['img']?>" width="100" class="request-avatar">
                <div class="request-username"><?=$row_img3['username']?></div>
                <button class="cancel-request-button" onclick="location.href='./api/friend_no.php?id=<?=$row3['id']?>'">取消</button>
            </div>
            <?php } ?>
       </div>

    </div>
    
</body>
</html>