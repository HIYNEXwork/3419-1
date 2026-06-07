<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css\authReg.css">
    <title>Авторизация</title>
</head>
<body>
    <div class="wrapper">
        <div class="innerWrapper">
            <form action="php/auth.php" method="POST">
                <?=$_SESSION['message']?>
                <label for="">Логин/Email</label>
                <input type="text" name="login" required placeholder="Введите логин">

                <label for="">Пароль</label>
                <input type="text" name="password" required placeholder="Введите пароль">

                <input type="submit" value="Авторизоваться" class="button">
            
            </form>
            <a href="regPage.php"><button class="button">Зарегистрироваться</button></a>
            <a href="index.php"><button class="button">На главную</button></a>
        </div>
    </div>
</body>
</html>