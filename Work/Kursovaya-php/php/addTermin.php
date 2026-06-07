<?php
if($_SERVER["REQUEST_METHOD"] !== "POST"){
    http_response_code(405);
    header("location:../termins.php");
    exit();
}

$inputs = [
    "nameOfTermin",
    "descOfTermin"
];

foreach($inputs as $input){
    if(!isset($_POST[$input]) && empty($_POST[$input])){
        $_SESSION['message'] = "заполните все поля";
        header("location:../termins.php");
        exit();
    }
}

$nameOfTermin = trim($_POST["nameOfTermin"]);
$descOfTermin = trim($_POST["descOfTermin"]);

require_once "../db-set/connection.php";

$addTermin = $conn -> prepare("INSERT INTO termins(name, description) VALUES(:name, :desc)");
$addTermin -> execute([
    ":name" => $nameOfTermin,
    ":desc" => $descOfTermin
]);

$_SESSION["message"] = "Термин успешно добавлен";
header("location:../termins.php");
exit();
?>