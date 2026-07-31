<?php
    include_once "db.php";
    $user = $pdo->query("SELECT * FROM `users` WHERE `username` = '{$_POST['username']}'")->fetch();
    if($user > 1){
        echo "<script>alert('帳號已存在');location.href='../register.php'</script>";
        exit;
    }
    if($_POST['password'] !== $_POST['c_password']){
        echo "<script>alert('密碼不一致');location.href='../register.php'</script>";
        exit;
    }
    
    $pdo->exec("INSERT INTO `users` (`id`, `username`, `email`, `password`, `img`, `bio`) VALUES (NULL, '{$_POST['username']}', '{$_POST['email']}', '{$_POST['password']}', './assets/img/default.jpg', '尚未填寫自我介紹');");
    echo "<script>location.href='../login.php'</script>";
    exit;