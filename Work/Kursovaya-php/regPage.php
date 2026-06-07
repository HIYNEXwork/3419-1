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
    <title>Регистрация</title>
</head>
<body>

<div class="wrapper">
        <div class="innerWrapper">
                <form action="php/reg.php" method="POST">
                <?=$_SESSION['message']?>
                <label for="">Логин</label>
                <input type="text" name="login" required placeholder="Введите логин">

                <label for="">Пароль</label>
                <input type="text" name="password" required placeholder="Введите пароль">
                <input type="text" name="rePassword" required placeholder="Повторите пароль">

                <label for="">Email</label>
                <input type="text" name="email" required placeholder="Введите email">

                <label for="">Телефон</label>
                <input type="text" name="tel" required placeholder="Введите номер телефона">

                <label for="">Фио</label>
                <input type="text" name="fio" required placeholder="Введите фио">

                <input type="submit" class="button" value="Зарегистрироваться">
            </form>
            <a href="authPage.php"><button class="button">Авторизоваться</button></a>
            <a href="index.php"><button class="button">На главную</button></a>
        </div>
    </div>
    
</body>
</html>