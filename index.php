<?php
session_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar MVC</title>
    <link rel="stylesheet" href="src/style.css">
</head>
<body>
    <div class="container">
        <div class="wrap">
            <h1 class="title">Dashboard admin</h1>
            <h3>metode MVC tambah atau CREATE</h3>
        </div>

        <form action="action/tambah.php" method="post">
            <input name="username" type="text" placeholder="tambahkan data">
            <button type="submit" name='simpan'>add</button>
        </form>
    </div>
</body>
</html>