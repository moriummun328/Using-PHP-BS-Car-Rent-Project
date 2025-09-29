<?php
require_once __DIR__.'/../config/class.user.php';
$user = new USER();

if(isset($_GET['token']) && isset($_GET['email'])){
    try {
        $user->verify($_GET['email'], $_GET['token']);
        echo "Account verified successfully. <a href='../index.php'>Login Here</a>";
    } catch(Exception $e){
        echo $e->getMessage();
    }
} else {
    echo "Invalid verification link.";
}
?>
