<?php
session_start();
include('includes/config.php');

if(strlen($_SESSION['login'])==0){ 
    header('location:index.php');
    exit;
}

if(isset($_GET['bkid'])){
    $bkid = intval($_GET['bkid']);
    $useremail = $_SESSION['login'];

    // শুধু নিজের বুকিং ক্যান্সেল করতে পারবে, আর সেটা যদি Not Confirm (Status=0) থাকে
    $sql = "UPDATE tblbooking 
            SET Status=2 
            WHERE BookingNumber=:bkid 
              AND userEmail=:useremail 
              AND Status=0";

    $query = $dbh->prepare($sql);
    $query->bindParam(':bkid',$bkid,PDO::PARAM_INT);
    $query->bindParam(':useremail',$useremail,PDO::PARAM_STR);
    $query->execute();

    echo "<script>alert('Booking cancelled successfully!');window.location='my-booking.php';</script>";
}
?>
