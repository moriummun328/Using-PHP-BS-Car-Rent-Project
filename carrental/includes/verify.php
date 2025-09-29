<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ .'/../config/class.user.php';
$user = new USER();

if(isset($_POST['signup'])) {
    $fname    = trim($_POST['fullname']);
    $email    = trim($_POST['emailid']);
    $mobile   = trim($_POST['mobileno']);
    $password = trim($_POST['password']);

    if($_POST['password'] !== $_POST['confirmpassword']) {
        echo "<script>alert('Password and Confirm Password do not match');</script>";
        exit;
    }

    try {
        $user->register($fname, $email, $password, $mobile);
        echo "<script>alert('Registration successful! Please check your email to verify your account.'); window.location='login.php';</script>";
    } catch (Exception $e) {
        echo "<script>alert('".$e->getMessage()."');</script>";
    }
}
?>
