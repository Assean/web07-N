<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <div id="login">
        <?php
            include_once "./inc/header.php";
        ?>
        <form action="./api/login.php" method="post" class="login-form m-5">
            <div class="username">
                <label for="username">帳號</label>
                <input type="text" name="username" class="username-input form-control w-25">  
            </div>
            <div class="password">
                <label for="password">密碼</label>
                <input type="password" name="password" class="password-input form-control w-25">  
            </div>
            <button class="login-submit-button btn btn-info m-4">送出</button>
        </form>
        </aside>
    </div>
</body>
</html>