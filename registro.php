<?php
ini_set('display_errors','On');
    error_reporting(E_ALL);
session_start();
require_once ('conexion.php');


if(isset($_POST['registro'])){
    $username = $_POST['username'] ?? '' ; 
    $mail = $_POST['mail'] ?? '' ;
    $password = $_POST['password'] ?? '' ; 
 $isUserMailVaild = filter_var( $mail, FILTER_VALIDATE_EMAIL) !== false; 
$passLenght = mb_strlen($password);
if (empty($username) || empty($password)){
    $msg = "faltan cosas"; 
} else if ($isUserMailVaild === false){
    $msg = 'pon una mail en condiciones'; 
} else if ($passLenght < 8 || $passLenght > 20 ){
    $msg = ' la pass min 8 max 20 '; 
} else {
/* devo controllare se il nick o la mail sono gia prsenti nel databse*/ 
$query = " SELECT id FROM utenti WHERE nick = :username OR mail = :mail";
 $check = $pdo->prepare($query);
        $check->bindParam(':username', $username,  PDO::PARAM_STR);
         
        $check->bindParam(':mail', $mail, PDO::PARAM_STR);
        $check->execute();

    $user = $check-> fetchAll(PDO :: FETCH_ASSOC); 

    if(count($user)>0){
        $msg = " user o mail ya registrada"; 
    }else {
    $password_hash = password_hash($password, PASSWORD_BCRYPT);     
    $query = "INSERT INTO utenti VALUES (0, :username, :mail, :password)";
        $check = $pdo->prepare($query);
        /* bindParam non "prende" il valore fino a prima dell'execute, mentre bindVaule lo fissa dal momento della sua "digitazione" */    
        $check->bindParam(':username', $username, PDO::PARAM_STR);
           $check -> bindParam(':mail', $mail,PDO::PARAM_STR);
            $check->bindParam(':password', $password_hash, PDO::PARAM_STR);
            $check->execute();
            
            if ($check->rowCount() > 0) {
                $msg = 'Registrazione eseguita con successo';
            } else {
                $msg = 'Problemi con l\'inserimento dei dati %s';
            }
    }

}

}

?>  



<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Registrazione</title>
</head>
<body>
    <p><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></p>
    <p><a href="registro.html">Torna alla registrazione</a> | <a href="login.html">Vai al login</a></p>
</body>
</html>