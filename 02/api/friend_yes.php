<?php
    include_once "db.php";
    $pdo->exec("UPDATE `friends` SET `status` = 'friend' WHERE `friends`.`id` = '{$_GET['id']}'");
    header("location:../friends.php");