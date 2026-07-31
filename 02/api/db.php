<?php
    $dsn = "mysql:host=localhost;charset=utf8;dbname=web07_db";
    $pdo=new PDO($dsn,'web07','1234');
    session_start();
    date_default_timezone_set("Asia/Taipei");