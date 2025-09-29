<?php
session_start();
include('includes/config.php');

if(!isset($_SESSION['booking_id']) || !isset($_SESSION['total_amount'])){
    header('Location: car-listing.php');
    exit;
}

$booking_id = $_SESSION['booking_id'];
$total_amount = $_SESSION['total_amount'];

// Fetch booking info from DB
$sql="SELECT * FROM tblbooking WHERE id=:bid";
$query=$dbh->prepare($sql);
$query->bindParam(':bid',$booking_id,PDO::PARAM_STR);
$query->execute();
$booking=$query->fetch(PDO::FETCH_OBJ);

// Handle fake payment form submission
if(isset($_POST['pay'])){
    $paid_amount = $_POST['paid_amount'];
    $due_amount = $total_amount - $paid_amount;

    // Update DB
    $sql="UPDATE tblbooking SET PaidAmount=:paid, DueAmount=:due, PaymentStatus='Success' WHERE id=:bid";
    $query=$dbh->prepare($sql);
    $query->bindParam(':paid',$paid_amount,PDO::PARAM_STR);
    $query->bindParam(':due',$due_amount,PDO::PARAM_STR);
    $query->bindParam(':bid',$booking_id,PDO::PARAM_STR);
    $query->execute();

    unset($_SESSION['booking_id']);
    unset($_SESSION['total_amount']);

    echo "<script>alert('Payment Successful!');</script>";
    echo "<script>window.location.href='my-booking.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Demo Payment</title>
<link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h3>Demo Payment</h3>
    <p>Booking Number: <?php echo $booking->BookingNumber; ?></p>
    <p>Total Amount: <?php echo $total_amount; ?> BDT</p>
    <form method="post">
        <div class="form-group">
            <label>Amount to Pay</label>
            <input type="number" name="paid_amount" class="form-control" required max="<?php echo $total_amount; ?>" value="<?php echo $total_amount; ?>">
        </div>
        <button type="submit" name="pay" class="btn btn-success">Pay Now (Demo)</button>
    </form>
</div>
</body>
</html>
