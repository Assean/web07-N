<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <div id="profile-page">
        <?php
            include_once "./inc/header.php";
            if(!isset($_SESSION['user']))exit(header("location:./login.php"));
            $user = $pdo->query("SELECT * FROM `users` WHERE `username` = '{$_SESSION['user']}'")->fetch();
            // print_r($_SERVER);
            if($_SERVER['REQUEST_METHOD'] === "POST"){
                if($_FILES['header'] OR $_FILES['header']['tmp_name']){
                    $max = 1*1024*1024;
                    if($_FILES['header']['size'] > $max OR $_FILES['header']['error'] === UPLOAD_ERR_INI_SIZE){
                        echo "<script>alert('頭像上傳失敗');location.href='./profile.php'</script>";
                        exit;
                    }
                    $ext = strtolower(pathinfo($_FILES['header']['name'],PATHINFO_EXTENSION));
                    if(!in_array($ext,['jpeg','jpg','png'])){
                        echo "<script>alert('頭像上傳失敗');location.href='./profile.php'</script>";
                        exit;
                    }
                    $filename = $_SESSION['user'] . "." . $ext;
                    $ok = move_uploaded_file($_FILES['header']['tmp_name'],"./assets/img/$filename");
                    if($ok){
                        $pdo->exec("UPDATE `users` SET `img` = './assets/img/$filename' WHERE `users`.`username` = '{$_SESSION['user']}'");
                        echo "<script>location.href='./profile.php'</script>";
                        exit;    
                    }
                }
                if(isset($_POST['bio'])){
                    $bio = $_POST['bio'];
                    if($bio === ''){
                        echo "<script>alert('簡介更新失敗');location.href='./profile.php'</script>";
                        exit;
                    }
                    $pdo->exec("UPDATE `users` SET `bio` = '$bio' WHERE `users`.`username` = '{$_SESSION['user']}'");
                    echo "<script>location.href='./profile.php'</script>";
                    exit;
                }      
            }
        ?>
        <section class="profile-header m-5">
            <form enctype="multipart/form-data" method="post">
                <label for="file">
                    <input type="file" name="header" id="file" class="d-none" onchange="this.form.submit()">
                    <img src="<?=$user['img']?>" width="100" class="profile-avatar">
                </label>
            </form>
            <div class="profile-username"><?=$user['username']?></div>

            <form enctype="multipart/form-data" method="post">    
                <div class="profile-bio">
                    <textarea name="bio" id="bio" cols="30" rows="10" class="profile-bio-input form-control w-25" readonly maxlength="300" placeholder="尚未填寫自我介紹"><?=$user['bio']?></textarea>
                </div>
            </form> 

        </section>
        <a href="./add_article.php" class="new-post-link btn btn-info ml-5 mb-4">發表文章</a>

        <section class="profile-articles">
            <?php
                $articles = $pdo->query("SELECT * FROM `articles` WHERE `WP` = '{$_SESSION['user']}'")->fetchAll();
                if(count($articles) >= 1){
                foreach($articles as $article){
            ?>
            <div class="article-item m-4 p-2 border w-25">
                <div class="article-title">文章標題:<?=$article['title']?></div>
                <time class="article-date">發佈日期:<?=$article['date']?></time>
                <a href="./article.php?id=<?=$article['id']?>" class="article-readmore">閱讀文章</a>
            </div>
            <?php }}else{ ?>
                <div class="empty-article-message">目前尚無文章</div>
            <?php } ?>
        </section>

    </div>
    <script>
        const $bio = $('#bio');
        $bio.on('click',()=>$bio.prop('readonly',false));
        $bio.on('keydown',(e)=>{
            if(e.key === 'Enter') e.preventDefault();
            e.key === 'Enter' ? $bio.closest('form').submit() : null;
        });
        if($bio.val() === '尚未填寫自我介紹'){
            $bio.val('');
        }
    </script>
</body>
</html>