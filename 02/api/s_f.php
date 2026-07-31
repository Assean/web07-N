<?php
    include_once "db.php";
    $_SESSION['key'] = $pdo->query("SELECT * FROM `users` WHERE `username` LIKE '%{$_POST['key']}%'")->fetchAll();
    // print_r($_SESSION['key']);
    header("location:../friends.php");