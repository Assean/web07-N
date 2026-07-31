<?php
    include_once "db.php";
    header("Content-Type: application/json;charset=UTF-8");
    $id = $_GET['id'] ?? '';        
    if($id === ''){
        echo json_encode([
            "success" => false,
            "data" => "request query params not found"
        ]);
        exit;
    }   
    $user = $pdo->query("SELECT * FROM `users` WHERE `id` = '$id'")->fetch();
    if($user < 1){
        echo json_encode([
            "success" => false,
            "data" => "user not found"
        ]);
        exit;
    }
    $requested = [];
    $padding = [];
    $friend = [];
    $requested1 = $pdo->query("SELECT * FROM `friends` WHERE `send` = '{$user['username']}' AND `status` = 'pending'")->fetchAll();
    foreach($requested1 as $row){
        $p1 = $pdo->query("SELECT * FROM `users` WHERE `username` = '{$row['you']}'")->fetch();
        $requested[]=[
            "id" => $p1['id'],
            "username" => $p1['username'] 
        ];
    }

    $padding1 = $pdo->query("SELECT * FROM `friends` WHERE `you` = '{$user['username']}' AND `status` = 'pending'")->fetchAll();
    foreach($padding1 as $row){
        $p2 = $pdo->query("SELECT * FROM `users` WHERE `username` = '{$row['send']}'")->fetch();
        $padding[]=[
            "id" => $p2['id'],
            "username" => $p2['username'] 
        ];
    }

    $friend1 = $pdo->query("SELECT * FROM `friends` WHERE (`send` = '{$user['username']}' OR `you` = '{$user['username']}') AND `status` = 'friend'")->fetchAll();
    foreach($friend1 as $row){
        if($user['username'] === $row['send']){
            $you = $row['you'];
        }else{
            $you = $row['send'];
        }
        $p3 = $pdo->query("SELECT * FROM `users` WHERE `username` = '$you'")->fetch();
        $friend[]=[
            "id" => $p3['id'],
            "username" => $p3['username'] 
        ];
    }


    echo json_encode([
        "success" => true,
        "requested" => $requested,
        "padding" => $padding,
        "friend" => $friend,
    ]);