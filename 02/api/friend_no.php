<?php
    include_once "db.php";
    $pdo->exec("DELETE FROM friends WHERE `friends`.`id` = '{$_GET['id']}'");
    header("location:../friends.php");