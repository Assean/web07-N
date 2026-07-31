<?php
    include_once "db.php";
    $pdo->exec("INSERT INTO `friends` (`id`, `send`, `you`, `status`) VALUES (NULL, '{$_SESSION['user']}', '{$_GET['you']}', 'pending');");
    header("location:../friends.php");