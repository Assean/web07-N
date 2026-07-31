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
    ?>
        <button class="btn btn-info m-1" onclick="location.href='admin.php'">基本設定</button>
        <button class="btn btn-info m-1" onclick="location.href='admin_result.php'">問卷回應</button>
        <button class="btn btn-info m-1" onclick="location.href='admin_imgtable.php'">統計圖表</button>
        <button class="btn btn-info m-1" onclick="location.href='form.php'">問卷</button>
    </div>
    <form action="./api/admin_set.php" class="m-5" method="post">
        <div class="T_F">
            <label for="T_F">是否啟用表單</label>
            <select name="T_F" id="T_F" class="form-control w-25">
                <option value="是">是</option>
                <option value="否">否</option>
            </select>
        </div>
        <div class="start_time">
            <label for="start_time">開始時間</label>
            <input type="datetime-local" name="start_time" id="start_time" class="form-control w-25" required>
        </div>
        <div class="end_time">
            <label for="end_time">開始時間</label>
            <input type="datetime-local" name="end_time" id="end_time" class="form-control w-25" required>
        </div>
        <button class="btn btn-info m-2">儲存</button>
    </form>
</body>
</html>