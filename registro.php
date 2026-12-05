<?php
ini_set('display_errors','On');
    error_reporting(E_ALL);
session_start();
require_once ('conexion.php');


if(isset($_POST['registro'])){
    $username = $_POST['username'] ?? '' ; 
    $mail = $_POST['mail'] ?? '' ;
    $password = $_POST['password'] ?? '' ; 
 $isUserMailVaild = flter_var( $mail, FILTER_VALIDATE_EMAIL) !== false; 
$passLenght = mb_strlen($password);
if (empty($username) || empty($password)){
    $msg = "faltan cosas"; 
} else if ($isUserMailVaild === false){
    $msg = 'pon una mail en condiciones'; 
} else if ($passLenght < 8 || $passLenght > 20 ){
    $msg = ' la pass min 8 max 20 '; 
} else {
    $password_hash = password_hash($password, PASSWORD_BCRYPT); 
/* devo controllare se il nick o la mail sono gia prsenti nel databse*/ 

$query = " SELECT id FROM utenti WHERE nick = :username OR mail = :mail";

}

}

?>