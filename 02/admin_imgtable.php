<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <div id="admin">
    <?php
        include_once "inc/header.php";
        $good_row = $pdo->query("SELECT COUNT(id) AS good FROM form_result WHERE good_or_nono = '好';")->fetch();    
        $good = $good_row['good'];
        $nono_row = $pdo->query("SELECT COUNT(id) AS nono FROM form_result WHERE good_or_nono = '不好';")->fetch();    
        $nono = $nono_row['nono'];
        $toal = $good + $nono;
        $good_p = round(($good / $toal)*100,2);
        $nono_p = round(($nono / $toal)*100,2);
        $num_row = $pdo->query("SELECT COUNT(id) AS num FROM form_result")->fetch();
        $num = $num_row['num'];
    ?>
        <button class="btn btn-info m-1" onclick="location.href='admin.php'">基本設定</button>
        <button class="btn btn-info m-1" onclick="location.href='admin_result.php'">問卷回應</button>
        <button class="btn btn-info m-1" onclick="location.href='admin_imgtable.php'">統計圖表</button>
        <button class="btn btn-info m-1" onclick="location.href='form.php'">問卷</button>
    </div>
    <h3>總回應人數:<?=$num?>人</h3>
    <div class="row">
        <div class="good col">
            <div class="num">
                評價人數:<?=$good?>
            </div>
            <div class="good_p">
                評價比例:<?=str_pad($good_p,5,".00")?>%
            </div>
            <div style="background-color: aqua;width: 10%;height: <?=$good_p?>%;"></div>
        </div>
        <div class="nono col">
            <div class="num">
                評價人數:<?=$nono?>
            </div>
            <div class="nono_p">
                評價比例:<?=str_pad($nono_p,5,".00")?>%
            </div>
            <div style="background-color: aqua;width: 10%;height: <?=$nono_p?>%;"></div>
        </div>
    </div>

</body>
</html>