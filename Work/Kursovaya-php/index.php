<?
session_start();
if(isset($_SESSION["userRole"])){
    session_unset();
    session_destroy();
}?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/mainStyle.css">
    <title>Главная страница</title>
</head>
<body>
    <div class="container">
        <header>
            <img src="images/log_blog.png" class="logo">
            <nav>
                <a href="authPage.php"><button class="button">Войти</button></a> 
                <a href="regPage.php"><button class="button">Зарегистрироваться</button></a> 
            </nav>
        </header>
        <div class="sidebar">
            <button class="button">Специальности</button>
            <a href="termins.php"><button class="button">Термины</button></a>
        </div>
        <main>
            <div class="SomeTextBox">
                <h3>Что нового в колледже?</h3>
                <p>Что-то новое или не очень новое</p><br>
                <h3>Срочные новости!</h3>
                <p>Новостей нет :D</p>
                <!-- Заглушка -->
            </div>
        </main>
        <footer>

        </footer>
    </div>
</body>
</html>