<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['login'])==0){ 
    header('location:index.php');
    exit;
} else {
?>

<!DOCTYPE HTML>
<html lang="en">
<head>
<title>Car Rental Portal - My Booking</title>
<link rel="stylesheet" href="assets/css/bootstrap.min.css" type="text/css">
<link rel="stylesheet" href="assets/css/style.css" type="text/css">
<link rel="stylesheet" href="assets/css/owl.carousel.css" type="text/css">
<link rel="stylesheet" href="assets/css/owl.transitions.css" type="text/css">
<link href="assets/css/slick.css" rel="stylesheet">
<link href="assets/css/bootstrap-slider.min.css" rel="stylesheet">
<link href="assets/css/font-awesome.min.css" rel="stylesheet">
<link rel="stylesheet" id="switcher-css" type="text/css" href="assets/switcher/css/switcher.css" media="all" />
<link rel="shortcut icon" href="assets/images/favicon-icon/favicon.png">
<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,900" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,900" rel="stylesheet">

<style>
body { font-family: 'Lato', sans-serif; background: #f7f7f7; }
.profile-pic { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 3px solid #007bff; }
.card-booking { border-radius: 15px; overflow: hidden; margin-bottom: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transition: 0.3s; background: #fff; }
.card-booking:hover { transform: translateY(-3px); box-shadow: 0 6px 18px rgba(0,0,0,0.15); }
.card-header-booking { background: linear-gradient(45deg, #007bff, #00c6ff); color: #fff; padding: 12px 20px; display: flex; justify-content: space-between; align-items: center; border-bottom: none; border-radius: 15px 15px 0 0; }
.status-badge { padding: 5px 12px; border-radius: 20px; font-size: 13px; font-weight: 500; }
.status-success { background: #28a745; color: #fff; }
.status-pending { background: #ffc107; color: #000; }
.status-cancel { background: #dc3545; color: #fff; }
.vehicle-img { width: 100%; height: 180px; object-fit: cover; border-radius: 10px; }
.table th, .table td { vertical-align: middle; }
</style>
</head>
<body>

<?php include('includes/colorswitcher.php'); ?>
<?php include('includes/header.php'); ?>

<div class="container my-5">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-3">
      <?php include('includes/sidebar.php'); ?>
   

    <!-- Main Content -->
    <div class="col-md-9">
      <!-- User Profile -->
      <?php 
      $useremail = $_SESSION['login'];
      $sql = "SELECT * FROM tblusers WHERE EmailId=:useremail";
      $query = $dbh->prepare($sql);
      $query->bindParam(':useremail', $useremail, PDO::PARAM_STR);
      $query->execute();
      $user = $query->fetch(PDO::FETCH_OBJ);
      ?>
      <div class="d-flex align-items-center bg-white p-3 mb-4 rounded shadow-sm text-center " style="margin-top: 20px;">
        <div class="me-3">
          <?php
          $img_path = "userimages/".htmlentities($user->Image);
          if($user->Image!="" && file_exists($img_path)){
              echo '<img src="'.$img_path.'" class="profile-pic">';
          } else {
              echo '<img src="assets/images/dealer-logo.jpg" class="profile-pic">';
          }
          ?>
        </div>
        <div>
          <h5 class="mb-1"><?php echo htmlentities($user->FullName); ?></h5>
          <p class="mb-0"><?php echo htmlentities($user->Address); ?>, <?php echo htmlentities($user->City); ?>, <?php echo htmlentities($user->Country); ?></p>
        </div>
      </div>

      <!-- Bookings -->
      <h4 class="mb-4">My Bookings</h4>
      <?php
      $sql = "SELECT 
          b.BookingNumber, b.FromDate, b.ToDate, b.message, b.Status, b.LicenseFile, b.VehicleId,
          v.VehiclesTitle, v.Vimage1, v.PricePerDay, vb.BrandName,
          (SELECT name FROM divisions WHERE id=b.PickupDivision) AS PickupDivisionName,
          (SELECT name FROM districts WHERE id=b.PickupDistrict) AS PickupDistrictName,
          (SELECT name FROM upazilas WHERE id=b.PickupUpazila) AS PickupUpazilaName,
          (SELECT name FROM unions WHERE id=b.PickupUnion) AS PickupUnionName,
          (SELECT name FROM divisions WHERE id=b.DropDivision) AS DropDivisionName,
          (SELECT name FROM districts WHERE id=b.DropDistrict) AS DropDistrictName,
          (SELECT name FROM upazilas WHERE id=b.DropUpazila) AS DropUpazilaName,
          (SELECT name FROM unions WHERE id=b.DropUnion) AS DropUnionName,
          DATEDIFF(b.ToDate,b.FromDate) as totaldays,
          b.PaidAmount, b.DueAmount, b.PaymentStatus
      FROM tblbooking b
      JOIN tblvehicles v ON b.VehicleId=v.id
      JOIN tblbrands vb ON v.VehiclesBrand=vb.id
      WHERE b.userEmail=:useremail
      ORDER BY b.id DESC";
      $query = $dbh->prepare($sql);
      $query->bindParam(':useremail', $useremail, PDO::PARAM_STR);
      $query->execute();
      $bookings = $query->fetchAll(PDO::FETCH_OBJ);

      if($query->rowCount() > 0){
          foreach($bookings as $booking){ 
      ?>

      <div class="card-booking mb-4">
        <div class="card-header-booking">
          <span>Booking #<?php echo htmlentities($booking->BookingNumber); ?></span>
          <?php 
          if($booking->Status==1){
              echo '<span class="status-badge status-success">Confirmed</span>';
          } elseif($booking->Status==2){
              echo '<span class="status-badge status-cancel">Cancelled</span>';
          } elseif($booking->PaymentStatus=="Success"){
              echo '<span class="status-badge status-pending">Paid - Pending Approval</span>';
          } else {
              echo '<span class="status-badge status-pending">Pending</span>';
          }
          ?>
        </div>
        <div class="card-body">
          <div class="row">
            <!-- Vehicle Info -->
            <div class="col-md-4">
              <img src="admin/img/vehicleimages/<?php echo htmlentities($booking->Vimage1); ?>" class="vehicle-img mb-2">
              <h6><?php echo htmlentities($booking->BrandName); ?> - <?php echo htmlentities($booking->VehiclesTitle); ?></h6>
              <p><b>From:</b> <?php echo htmlentities($booking->FromDate); ?><br>
                 <b>To:</b> <?php echo htmlentities($booking->ToDate); ?></p>
              <p><b>Message:</b> <?php echo htmlentities($booking->message); ?></p>
            </div>

            <!-- Booking Details & Invoice -->
            <div class="col-md-8">
              <div class="row mb-2">
                <div class="col-md-6">
                  <h6>Pickup Location</h6>
                  <p><?php echo htmlentities($booking->PickupDivisionName); ?>, <?php echo htmlentities($booking->PickupDistrictName); ?>, <?php echo htmlentities($booking->PickupUpazilaName); ?>, <?php echo htmlentities($booking->PickupUnionName); ?></p>
                </div>
                <div class="col-md-6">
                  <h6>Drop Location</h6>
                  <p><?php echo htmlentities($booking->DropDivisionName); ?>, <?php echo htmlentities($booking->DropDistrictName); ?>, <?php echo htmlentities($booking->DropUpazilaName); ?>, <?php echo htmlentities($booking->DropUnionName); ?></p>
                </div>
              </div>

              <table class="table table-sm mb-2">
                <tr><th>Paid</th><th>Due</th><th>Payment Status</th></tr>
                <tr>
                  <td><?php echo $booking->PaidAmount; ?> BDT</td>
                  <td><?php echo $booking->DueAmount; ?> BDT</td>
                  <td><?php echo $booking->PaymentStatus; ?></td>
                </tr>
              </table>

              <h6>Invoice</h6>
              <table class="table table-bordered table-sm">
                <tr>
                  <th>Car</th><th>Total Days</th><th>Rent/Day</th><th>Grand Total</th>
                </tr>
                <tr>
                  <td><?php echo htmlentities($booking->BrandName)." ".htmlentities($booking->VehiclesTitle); ?></td>
                  <td><?php echo htmlentities($booking->totaldays); ?></td>
                  <td><?php echo htmlentities($booking->PricePerDay); ?> BDT</td>
                  <td><?php echo htmlentities($booking->totaldays * $booking->PricePerDay); ?> BDT</td>
                </tr>
              </table>

              <!-- Actions -->
              <div class="mt-2 ">
               <?php 
if($booking->PaymentStatus == 'Success'){
    // Payment Done, disable cancel button
    echo '<button class="btn btn-secondary btn-sm" disabled>Cannot Cancel - Payment Done</button>';
} elseif($booking->Status == 0){
    // Pending booking, allow cancel
    echo '<a href="cancel-booking.php?bkid='.htmlentities($booking->BookingNumber).'" 
           class="btn btn-danger btn-sm" 
           onclick="return confirm(\'Are you sure you want to cancel this booking?\')">
           Cancel Booking
          </a>';
} elseif($booking->Status == 1){
    echo '<button class="btn btn-success btn-sm" disabled>Confirmed</button>';
} elseif($booking->Status == 2){
    echo '<button class="btn btn-danger btn-sm" disabled>Cancelled</button>';
}
?>
              </div>
            </div>
            <div class="mb-2">
                
            </div>
          </div>
        </div>
      </div>

      <?php
          }
      } else {
          echo "<h5 class='text-center text-danger'>No booking yet</h5>";
      }
      ?>

    </div>
     </div>
  </div>
</div>

<?php include('includes/footer.php'); ?>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script> 
<script src="assets/js/interface.js"></script> 
<script src="assets/switcher/js/switcher.js"></script>
<script src="assets/js/bootstrap-slider.min.js"></script> 
<script src="assets/js/slick.min.js"></script> 
<script src="assets/js/owl.carousel.min.js"></script>

</body>
</html>

<?php } ?>









