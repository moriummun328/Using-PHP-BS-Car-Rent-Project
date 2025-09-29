<?php
require_once __DIR__.'/../config/class.user.php';
$user = new USER();

if (isset($_GET['token']) && isset($_GET['email'])) {
    $token = $_GET['token'];
    $email = $_GET['email'];

    try {
        $user->verify($email, $token);
        echo "<script>alert('Email verified successfully!'); window.location='login.php';</script>";
    } catch (Exception $e) {
        echo "<script>alert('".$e->getMessage()."'); window.location='login.php';</script>";
    }
} else {
    echo "<script>alert('Invalid link'); window.location='login.php';</script>";
}
?>
