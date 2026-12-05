  <?php
ini_set('display_errors','On');
    error_reporting(E_ALL);
session_start();
require_once 'conexion.php';

if(isset($_SESSION['session_id'])){
header('Location: mailbox.php');
exit;
}
  

if(isset($_POST['login'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '' ;

if(empty($username) || empty($password)){
$msg = 'insert user and pass';
}else {
    $query = "SELECT id, nick, password FROM utenti WHERE nick = :username";

    
$check = $pdo->prepare($query);
$check->bindParam(':username',$username, PDO::PARAM_STR);
$check->execute();

$user = $check->fetch(PDO::FETCH_ASSOC);
/*  esto es un fallo que podemos encontrr mucho mas de lo que se crees, sa pajina no tiene un limite de peticiones que se pueden enviar en un intervallo de tiempo es muy facil deducir el nombre de un usuario con un simple ataque de dictionario */ 
if(!$user){
    $msg = "user errato"; 
} else if (password_verify($password,$user['password'])===false) {
$msg = "password errata";
}else {
    session_regenerate_id();
$_SESSION['session_id'] = session_id();
$_SESSION['session_user'] = $user['id'];

header('Location: mailbox.php'); 
exit; 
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