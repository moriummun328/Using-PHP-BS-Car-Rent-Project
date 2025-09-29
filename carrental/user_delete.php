<?php
session_start();
include('includes/config.php');

if(strlen($_SESSION['login'])==0) {   
    header('location:index.php');
    exit;
} 
else 
{ 
    $useremail = $_SESSION['login'];

    // Get user ID from email
    $stmt = $dbh->prepare("SELECT id FROM tblusers WHERE EmailId = :email");
    $stmt->bindParam(':email', $useremail, PDO::PARAM_STR);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_OBJ);

    if($user){
        // Delete user
        $sql = "DELETE FROM tblusers WHERE id = ?";
        $query = $dbh->prepare($sql);
        $query->execute([$user->id]);

        // Destroy session after delete
        session_destroy();

        // Redirect to homepage
        header('location:index.php');
        exit;
    } else {
        echo "User not found!";
        exit;
    }
}
?>
