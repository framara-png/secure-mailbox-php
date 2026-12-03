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
}
if(empty($username) || empty($password)){
$msg = 'insert user and pass';
}else {
    $query = "SELECT nick, password FROM cliente WHERE nick = :username";

    
$check = $pdo->prepare($query);
$check->bindParam(':username',$username, PDO::PARAM_STR);
$check->execute();

$user = $check->fetch(PDO::FETCH_ASSOC);

if(!$user || password_verify($password,$user['password'])===false){
    $msg = "credenziali errate"; 
}else {
    session_regenerate_id();
$_SESSION['session_id'] = session_id();
$_SESSION['session_user'] = $user['nick'];

header('Location: mailbox.php'); 
exit; 
}
} 

 ?>
