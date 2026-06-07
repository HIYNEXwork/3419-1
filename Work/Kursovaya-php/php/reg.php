<?php
if($_SERVER['REQUEST_METHOD'] !== "POST"){
    http_response_code(405);
    header("location:../regPage.php");
    exit();
}

session_start();

$inputs=[
    "login",
    "password",
    "rePassword",
    "email",
    "tel",
    "fio"
];

foreach($inputs as $input){
    if(!isset($_POST[$input]) && empty($_POST[$input])){
        $_SESSION['message'] = "Заполните все поля";
        header("location:../regPage.php?stat=error");
        exit();
    };
}

if($_POST["password"] !== $_POST['rePassword']){
    $_SESSION['message'] = "Пароли не совпадают";
    header("location:../regPage.php?stat=error");
    exit();
}

$login = trim($_POST["login"]);
$password = $_POST['password'];
$email = trim($_POST['email']);
$tel = trim($_POST['tel']);
$fio = trim($_POST['fio']);

if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    $_SESSION['message'] = "Неккоректный email";
    header("location:../regPage.php?stat=error");
    exit();
}

require_once '..\db-set\connection.php';

$check=$conn ->prepare("SELECT login, email FROM users where login = :login or email = :email");
$check->execute([
    ":login" => $login,
    ":email" => $email
]);


while($elem = $check -> fetch(PDO::FETCH_ASSOC)){
    if($elem['login'] === $login){
        $_SESSION['message'] = "Пользователь с таким логином уже есть";
        header("location:../regPage.php?stat=error");
        exit();
    }
    if($elem["email"] === $email){
        $_SESSION['message'] = "Пользователь с таким email уже есть";
        header("location:../regPage.php?stat=error");
        exit();
    }
};

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$createUser = $conn -> prepare("INSERT INTO users (login, password, email, tel, fio) VALUES(:login, :password, :email, :tel, :fio)");
$createUser -> execute([
    ":login" => $login,
    ":password" => $passwordHash,
    ":email" => $email,
    ":tel" => $tel,
    ":fio" => $fio
]);

$_SESSION['message'] = "Вы успешно зарегистрировались";
header("location:../authPage.php?stat=ok");
exit();
?>