<?php
    include_once "db.php";
    $user = $pdo->query("SELECT * FROM `users` WHERE `username` = '{$_POST['username']}'")->fetch();
    $pass = $pdo->query("SELECT * FROM `users` WHERE `password` = '{$_POST['password']}' AND `username` = '{$_POST['username']}'")->fetch();
    if($user < 1){
        echo "<script>alert('帳號密碼錯誤');location.href='../login.php'</script>";
        exit;
    }
    if($pass < 1){
        echo "<script>alert('帳號密碼錯誤');location.href='../login.php'</script>";
        exit;
    }
    
    
    // $pdo->exec("INSERT INTO `users` (`id`, `username`, `email`, `password`, `img`, `bio`) VALUES (NULL, '{$_POST['username']}', '{$_POST['email']}', '{$_POST['password']}', './assets/img/default.jpg', '尚未填寫自我介紹');");
    $_SESSION['user'] = $_POST['username'];
    echo "<script>location.href='../profile.php'</script>";
    exit;