<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css\terminsStyle.css">
    <title>Термины</title>
</head>
<body>
    <header>
        <a href="userPage.php"><img src="images/log_blog.png" class="logo"></a>
        <?if(isset($_SESSION["userRole"])):?>
            <nav>
                <a href="php/logOut.php"><button class="button">Выйти</button></a>
            </nav>
           
        <?else:?>
            <nav>
                <a href="authPage.php"><button class="button">Войти</button></a> 
                <a href="regPage.php"><button class="button">Зарегистрироваться</button></a>
            </nav>
        <?endif;?>
    </header>
    <main>
        <?if($_SESSION["userRole"] === 'admin'){?>
            <form action="php/addTermin.php" method="POST">
                <input type="text" placeholder="Введите название термина" name="nameOfTermin" required class="nameTermin">
                <textarea type="text" placeholder="Введите описание термина" name="descOfTermin" required class="descTermin"></textarea>
                <input type="submit" value="Добавить термин" class="button">
            </form>
        <?};?>
        <?include "php/getTermins.php";?> 
    </main>

    <footer>

    </footer>

</body>
</html>