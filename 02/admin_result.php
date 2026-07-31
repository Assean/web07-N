<?php
    include_once "./api/db.php";
    $action = $_GET['action'] ?? [];
    if($action === 'json' OR $action === 'csv'){
        header("content-disposition: attachment;filename=問卷.{$action}");
        $data = $pdo->query("SELECT * FROM `form_result`")->fetchAll();
        if($action === 'json'){
            header("Content-Type: application/json;charset=utf-8");
            echo json_encode($data);
            exit;
        }
        if($action === 'csv'){
            header("Content-Type: text/csv;charset=utf-8");
            $out = fopen('php://output', 'w');
            foreach($data as $re){
                fputcsv($out,$re);
            }
            fclose($out);
            exit;
        }
    }
?>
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
        $result = $pdo->query("SELECT * FROM `form_result`")->fetchAll();
        $num_row = $pdo->query("SELECT COUNT(id) AS num FROM form_result")->fetch();
        $num = $num_row['num'];
    ?>
        <button class="btn btn-info m-1" onclick="location.href='admin.php'">基本設定</button>
        <button class="btn btn-info m-1" onclick="location.href='admin_result.php'">問卷回應</button>
        <button class="btn btn-info m-1" onclick="location.href='admin_imgtable.php'">統計圖表</button>
        <button class="btn btn-info m-1" onclick="location.href='form.php'">問卷</button>
        <button class="btn btn-info m-1" onclick="location.href='?action=json'">匯出JSON</button>
        <button class="btn btn-info m-1" onclick="location.href='?action=csv'">匯出CSV</button>
    </div>
    <h3>回應筆數:<?=$num?>筆</h3>
    <table class="table table-hover">
        <tr>
            <td>id</td>
            <td>遊戲</td>
            <td>姓名</td>
            <td>信箱</td>
            <td>體驗評價</td>
            <td>寶貴意見</td>
            <td>操作</td>
        </tr>
        <?php
            foreach($result as $row){
        ?>
        <tr>
            <td><?=$row['id']?></td>
            <td><?=$row['game']?></td>
            <td><?=$row['name']?></td>
            <td><?=$row['email']?></td>
            <td><?=$row['good_or_nono']?></td>
            <td><?=$row['good_text']?></td>
            <td>
                <button onclick="location.href='api/form_del.php?id=<?=$row['id']?>'">刪除</button>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>