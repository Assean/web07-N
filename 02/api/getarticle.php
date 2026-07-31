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
    $article = $pdo->query("SELECT * FROM `articles` WHERE `id` = '$id'")->fetch();
    if($article < 1){
        echo json_encode([
            "success" => false,
            "data" => "article not found"
        ]);
        exit;
    }
    $list = [];
    
        $list[]=[
            "id" => $article['id'],
            "title" => $article['title'],
            "createdate" => $article['date'],
            "body" => mb_substr($article['content'],0,100,"UTF-8")
        ];
    
    echo json_encode([
        "success" => true,
        "data" => $list
    ]);