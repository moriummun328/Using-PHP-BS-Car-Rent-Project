<?php
require_once __DIR__ .'/../config/class.user.php';
$user = new USER();

if(isset($_POST['signup'])){
    $fname = $_POST['fullname'];
    $email = $_POST['emailid'];
    $mobile = $_POST['mobileno'];
    $password = $_POST['password'];

    try{
        $user->register($fname, $email, $password, $mobile);
        echo "<script>alert('Registration successful! Check your email to verify your account.');</script>";
    } catch(Exception $e){
        echo "<script>alert('".$e->getMessage()."');</script>";
    }
}
?>
