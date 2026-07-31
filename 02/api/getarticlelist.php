<?php
    include_once "db.php";
    header("Content-Type:application/json;charset=utf-8");
    $articles = $pdo->query("SELECT * FROM `articles`")->fetchAll();
    $list = [];
    foreach($articles as $row){
        $list[]=[
            "id" => $row['id']
        ];
    }
    echo json_encode([
        "success" => true,
        "data" => $list
    ]);