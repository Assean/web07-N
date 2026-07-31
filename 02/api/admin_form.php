<?php
    include_once "db.php";
    $form = $pdo->query("SELECT * FROM `admin_set` WHERE `id` = 1")->fetch();
    // $now = file_get_contents(new Datetime());
    if($form['T_F'] === '否'){
        echo "<script>alert('表單目前不接受回應');location.href='../form.php'</script>";
        exit;
    }
    // if($form['start_time'] > $now OR $form['end_time'] < $now){
    //     echo "<script>alert('目前不在回應時間內');location.href='../form.php'</script>";
    //     exit;
    // }
    $pdo->exec("INSERT INTO `form_result` (`id`, `game`, `name`, `email`, `good_or_nono`, `good_text`) VALUES (NULL, '{$_POST['game']}', '{$_POST['name']}', '{$_POST['email']}', '{$_POST['good_or_nono']}', '{$_POST['good_text']}');");
    echo "<script>alert('已送出回應');location.href='../form.php'</script>";
    