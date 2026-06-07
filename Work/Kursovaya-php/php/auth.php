<?php

if($_SERVER['REQUEST_METHOD'] !== "POST"){
    http_response_code(405);
    header("location:../authPage.php");
    exit();
}

session_start();

$inputs=[
    "login",
    "password"
];

foreach($inputs as $input){
    if(!isset($_POST[$input]) && empty($_POST[$input])){
        $_SESSION['message'] = "Заполните все поля";
        header("location:../authPage.php?stat=error");
        exit();
    };
}

$login = trim($_POST["login"]);
$password = $_POST['password'];

require_once '..\db-set\connection.php';

$checkUser = $conn -> prepare("SELECT * FROM users WHERE login = :login or email = :email");
$checkUser -> execute([
    ":login" => $login,
    ":email" => $login
]);

$checkUser = $checkUser -> fetch(PDO::FETCH_ASSOC);

if(!$checkUser or !password_verify($password, $checkUser['password'])){
    $_SESSION['message'] = "неверные логин/email или пароль";
    header("location:../authPage.php?stat=error");
    exit();
}

session_regenerate_id(true);

$_SESSION['userRole'] = $checkUser["role"];
$_SESSION["login"] = $checkUser["login"];

if($checkUser['role'] === 'user'){
    header("location:../userPage.php");
}
else if($checkUser['role'] === 'admin'){
    header("location:../adminPage.php");
}

?>