<?php
    include_once "db.php";
    header("Content-Type: application/json;charset=utf-8");
    
    $list = [];
    $gameid = $_GET['gameid'] ?? '';
    $user   = $_GET['user']   ?? '';
    $score  = $_GET['score']  ?? '';

    if ($gameid === '' OR $user === '' OR $score === '') {
        echo json_encode([
            "success" => false,
            "data" => "request query params not found"
        ]);
        exit;
    }
    
    if (!is_numeric($gameid) OR $gameid >= 6 OR $gameid <= 0) {
        echo json_encode([
            "success" => false,
            "data" => "game not found"
        ]);
        exit;    
    }

    if (!is_numeric($score) OR $score <= 0) {
        echo json_encode([
            "success" => false,
            "data" => "score is below zero or invalid"
        ]);
        exit;
    }

    if (strpos((string)$score, '.') !== false) {
        echo json_encode([
            "success" => false,
            "data" => "score is not an integer"
        ]);
        exit;
    }
    $pdo->exec("INSERT INTO `scores` (`id`, `game_id`, `player_name`, `score`, `created_at`) VALUES (NULL, '$gameid', '$user', '$score', current_timestamp());");
    
    echo json_encode([
        "success" => true,
        "data" => ""
    ]);
    exit;