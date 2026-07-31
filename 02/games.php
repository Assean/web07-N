<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <div id="games">
        <?php
            include_once "./inc/header.php";
        ?>
        <section class="game-list">
            <?php
                $games = $pdo->query("SELECT * FROM `games`")->fetchAll();
                foreach($games as $row){
            ?>
            <div class="game-item border m-5 p-3">
                <img src="<?=$row['cover']?>" alt="" class="game-cover">
                <div class="game-title"><?=$row['title']?></div>
                <div class="game-description"><?=$row['description']?></div>
                <a href="game-play.php?id=<?=$row['id']?>" class="play-game-link">開始遊戲</a>
            </div>
            <?php } ?>
        </section>
    </div>
</body>
</html>