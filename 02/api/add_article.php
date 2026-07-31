<?php
    include_once "db.php";
    $pdo->exec("INSERT INTO `articles` (`id`, `title`, `content`, `date`, `WP`) VALUES (NULL, '{$_POST['title']}', '{$_POST['content']}', '2026/07/30', '{$_SESSION['user']}')");
    $id = $pdo->query("SELECT * FROM `articles` WHERE `id` ORDER BY `id` DESC;")->fetch()[0];
    echo "<script>alert('發表成功');location.href='../article.php?id=$id'</script>";