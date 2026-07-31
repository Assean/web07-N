<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>回饋表單</title>
</head>
<body>
    <?php
        include_once "inc/header.php";
    ?>
    <form action="./api/admin_form.php" method="post" class="m-5">
        <div class="game">
            <label for="game">遊戲</label>
            <select name="game" id="game" class="form-control w-25">
                <?php
                    $games = $pdo->query("SELECT * FROM `games`")->fetchAll();
                    foreach($games as $game){
                ?>
                <option value="<?=$game['title']?>"><?=$game['title']?></option>
                <?php } ?>
            </select>
        </div>
        <div class="name">
            <label for="name">姓名</label>
            <input type="text" name="name" class="name form-control w-25">
        </div>
        <div class="email">
            <label for="email">信箱</label>
            <input type="email" name="email" class="email form-control w-25">
        </div>
        <div class="good_or_nono">
            <label for="good_or_nono">體驗評價</label>
            <!-- <input type="text" name="good_or_nono" class="good_or_nono"> -->
            <select name="good_or_nono" id="good_or_nono" class="form-control w-25">
                <option value="好">好</option>
                <option value="不好">不好</option>
            </select>
        </div>
        <div class="good_text">
            <label for="good_text">寶貴意見</label>
            <textarea name="good_text" id="good_text" class="form-control w-25" cols="30" rows="10"></textarea>
        </div>
        <button class="btn btn-info m-3">儲存</button>
    </form>
</body>
</html>