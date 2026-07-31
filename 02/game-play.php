<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <div id="game-play">
        <?php
            include_once "./inc/header.php";
            $id = $_GET['id'];
            $game = $pdo->query("SELECT * FROM `games` WHERE `id` = '{$id}'")->fetch();
            $json = json_decode(file_get_contents("assets/games/{$id}/game.json"),true);
            $game_url = "assets/" . $json['entry']['url'];
            $api_url = "http://{$_SERVER['HTTP_HOST']}" . dirname($_SERVER['PHP_SELF']) . "/assets/" . $json['score']['pullUrl'];
            $scores = json_decode(file_get_contents($api_url),true);
        ?>
        <div class="current-game-title h1"><?=$game['title']?></div>
        <section class="game-area">
            <iframe src="<?=$game_url?>" width="500" height="500" frameborder="0" class="game-frame"></iframe>
        </section>
    </div>
    <aside class="game-leaderboard">
        <div class="leaderboard-title">排行榜</div>
        <?php
            $i = 1;
            foreach($scores as $row){
        ?>
        <div class="leaderboard-item">
            <div class="player-rank">
                名次:<?=$i++?>  |  玩家名稱:<?=$row['玩家名稱']?>  |  分數:<?=$row['分數']?>
            </div>
        </div>
        <?php } ?>
    </aside>
</html>