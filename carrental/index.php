<?php  
session_start();
error_reporting(0);
include('includes/config.php');
?>

<!DOCTYPE HTML>
<html lang="en">
<head>
<title>Car Rental Portal</title>
<!--Bootstrap -->
<link rel="stylesheet" href="assets/css/bootstrap.min.css" type="text/css">
<link rel="stylesheet" href="assets/css/style.css" type="text/css">
<link rel="stylesheet" href="assets/css/owl.carousel.css" type="text/css">
<link rel="stylesheet" href="assets/css/owl.transitions.css" type="text/css">
<link href="assets/css/slick.css" rel="stylesheet">
<link href="assets/css/bootstrap-slider.min.css" rel="stylesheet">
<link href="assets/css/font-awesome.min.css" rel="stylesheet">
<link rel="stylesheet" id="switcher-css" type="text/css" href="assets/switcher/css/switcher.css" media="all" />
<link rel="alternate stylesheet" type="text/css" href="assets/switcher/css/red.css" title="red" media="all" data-default-color="true" />
<link rel="alternate stylesheet" type="text/css" href="assets/switcher/css/orange.css" title="orange" media="all" />
<link rel="alternate stylesheet" type="text/css" href="assets/switcher/css/blue.css" title="blue" media="all" />
<link rel="alternate stylesheet" type="text/css" href="assets/switcher/css/pink.css" title="pink" media="all" />
<link rel="alternate stylesheet" type="text/css" href="assets/switcher/css/green.css" title="green" media="all" />
<link rel="alternate stylesheet" type="text/css" href="assets/switcher/css/purple.css" title="purple" media="all" />
<link rel="apple-touch-icon-precomposed" sizes="144x144" href="assets/images/favicon-icon/apple-touch-icon-144-precomposed.png">
<link rel="apple-touch-icon-precomposed" sizes="114x114" href="assets/images/favicon-icon/apple-touch-icon-114-precomposed.html">
<link rel="apple-touch-icon-precomposed" sizes="72x72" href="assets/images/favicon-icon/apple-touch-icon-72-precomposed.png">
<link rel="apple-touch-icon-precomposed" href="assets/images/favicon-icon/apple-touch-icon-57-precomposed.png">
<link rel="shortcut icon" href="assets/images/favicon-icon/favicon.png">
<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,900" rel="stylesheet">

<style>
/* Card wrapper */
.col-list-3 {
  margin-bottom: 30px;
}

/* Card style */
.recent-car-list {
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  border-radius: 12px;
  padding: 12px;
  background: #fff;
  transition: transform 0.3s, box-shadow 0.3s;
  height: 100%;
  position: relative;
}

.recent-car-list:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 25px rgba(0,0,0,0.18);
}

/* Car image */
.car-info-box img {
  width: 100%;
  height: 180px;
  object-fit: cover;
  border-radius: 10px;
  transition: transform 0.3s;
}

.recent-car-list:hover .car-info-box img {
  transform: scale(1.05);
}

/* Icons list */
.car-info-box ul {
  padding: 0;
  margin: 10px 0 0 0;
  text-align: center;
}

.car-info-box ul li {
  display: inline-block;
  margin: 0 10px;
  font-size: 13px;
  color:white ;
}

/* Title & Price */
.car-title-m h6 a {
  text-decoration: none;
  color: #333;
  font-weight: 600;
}

.car-title-m .price {
  color: #28a745;
  font-weight: bold;
}

/* Description */
.inventory_info_m p {
  font-size: 14px;
  color: #555;
  margin: 8px 0 0 0;
  text-align: center;
}

/* Booked badge */
.booked-badge {
  position: absolute;
  top: 15px;
  right: 15px;
  background-color: #dc3545;
  color: #fff;
  font-size: 13px;
  font-weight: 600;
  padding: 6px 10px;
  border-radius: 6px;
  z-index: 10;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

/* Buttons full width */
.recent-car-list .btn {
  width: 100%;
  font-size: 14px;
  border-radius: 6px;
  transition: background 0.3s;
}

.recent-car-list .btn-success:hover {
  background-color: #218838;
}

/* Responsive adjustments */
@media (max-width: 991px) {
  .car-info-box img {
    height: 160px;
  }
}

@media (max-width: 767px) {
  .car-info-box img {
    height: 140px;
  }
  .car-info-box ul li {
    display: block;
    margin: 5px 0;
  }
  .inventory_info_m p {
    font-size: 13px;
  }
}
</style>

</head>
<body>

<!-- Start Switcher -->
<?php include('includes/colorswitcher.php');?>
<!-- /Switcher -->  

<!--Header-->
<?php include('includes/header.php');?>
<!-- /Header --> 

<!-- Banners -->
<section id="banner" class="banner-section">
  <div class="container">
    <div class="div_zindex">
      <div class="row">
        <div class="col-md-5 col-md-push-7">
          <div class="banner_content">
            <h1>&nbsp;</h1>
            <p>&nbsp;</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- /Banners --> 

<!-- Resent Cat-->
<section class="section-padding gray-bg">
  <div class="container">
    <div class="section-header text-center">
      <h2>Find the Best <span>CarForYou</span></h2>
      <p>There are many variations of passages of Lorem Ipsum available...</p>
    </div>
    <div class="row"> 
      <div class="recent-tab">
        <ul class="nav nav-tabs" role="tablist">
          <li role="presentation" class="active"><a href="#resentnewcar" role="tab" data-toggle="tab">New Car</a></li>
        </ul>
      </div>

      <!-- Recently Listed Cars -->
      <div class="tab-content">
        <div role="tabpanel" class="tab-pane active" id="resentnewcar">

<?php 
date_default_timezone_set('Asia/Dhaka');
$limit = 9;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

$sql = "SELECT tblvehicles.VehiclesTitle, tblbrands.BrandName, tblvehicles.PricePerDay, 
        tblvehicles.FuelType, tblvehicles.ModelYear, tblvehicles.id, tblvehicles.SeatingCapacity,
        tblvehicles.VehiclesOverview, tblvehicles.Vimage1
        FROM tblvehicles
        JOIN tblbrands ON tblbrands.id=tblvehicles.VehiclesBrand
        LIMIT :limit OFFSET :offset";
$query = $dbh->prepare($sql);
$query->bindParam(':limit', $limit, PDO::PARAM_INT);
$query->bindParam(':offset', $offset, PDO::PARAM_INT);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);

$today = date('Y-m-d');

if($query->rowCount() > 0) {
  foreach($results as $result) {  

    // Booking check
    $sqlBooking = "SELECT * FROM tblbooking WHERE VehicleId=:vid AND FromDate<=:today AND ToDate>=:today";
    $queryBooking = $dbh->prepare($sqlBooking);
    $queryBooking->bindParam(':vid', $result->id, PDO::PARAM_INT);
    $queryBooking->bindParam(':today', $today, PDO::PARAM_STR);
    $queryBooking->execute();
    $isBooked = ($queryBooking->rowCount() > 0);
?>  

<div class="col-md-4 col-list-3" style="height: 350px;">
  <div class="recent-car-list shadow-sm position-relative">
    <div class="car-info-box">
      <a href="vehical-details.php?vhid=<?php echo htmlentities($result->id);?>">
        <img src="admin/img/vehicleimages/<?php echo htmlentities($result->Vimage1);?>" alt="Car Image">
      </a>

      <ul class="list-inline mt-2 mb-0 text-center">
        <li class="list-inline-item"><i class="fa fa-car"></i> <?php echo htmlentities($result->FuelType); ?></li>
        <li class="list-inline-item"><i class="fa fa-calendar"></i> <?php echo htmlentities($result->ModelYear); ?> Model</li>
        <li class="list-inline-item"><i class="fa fa-user"></i> <?php echo htmlentities($result->SeatingCapacity); ?> seats</li>
      </ul>
    </div>

    <div class="car-title-m mt-2 text-center">
      <h6><a href="vehical-details.php?vhid=<?php echo htmlentities($result->id);?>">
        <?php echo htmlentities($result->VehiclesTitle); ?>
      </a></h6>
      <span class="price fw-bold">$<?php echo htmlentities($result->PricePerDay); ?> /Day</span>
    </div>

    <div class="inventory_info_m mt-2 text-center">
      <p><?php echo substr($result->VehiclesOverview,0,70); ?>...</p>
    </div>

    <?php if($isBooked): ?>
      <span class="booked-badge">Already Booked</span>
      <a href="#" class="btn btn-secondary btn-sm mt-2 w-100 disabled">View Details</a>
    <?php else: ?>
      <a href="vehical-details.php?vhid=<?php echo htmlentities($result->id); ?>" class="btn btn-success btn-sm mt-2 w-100">View Details</a>
    <?php endif; ?>
  </div>
</div>

<?php }} ?>

<!-- Pagination -->
<?php
$total_sql = "SELECT COUNT(*) FROM tblvehicles";
$total_query = $dbh->prepare($total_sql);
$total_query->execute();
$total_vehicles = $total_query->fetchColumn();
$total_pages = ceil($total_vehicles / $limit);

if($total_pages > 1){
    echo '<nav aria-label="Page navigation">';
    echo '<ul class="pagination justify-content-center mt-4">';
    for($i = 1; $i <= $total_pages; $i++){
        $active = ($i == $page) ? 'active' : '';
        echo '<li class="page-item '.$active.'"><a class="page-link" href="?page='.$i.'">'.$i.'</a></li>';
    }
    echo '</ul>';
    echo '</nav>';
}
?>
        </div>
      </div>
    </div>
</section>
<!-- /Resent Cat --> 

<!-- Fun Facts-->
<?php include('includes/login.php'); ?>
<?php include('includes/registration.php'); ?>
<!--Testimonial -->
<?php include('includes/testimonial.php'); ?>
<!--Footer -->
<?php include('includes/footer.php');?>

<!-- Scripts --> 
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script> 
<script src="assets/js/interface.js"></script> 
<script src="assets/switcher/js/switcher.js"></script>
<script src="assets/js/bootstrap-slider.min.js"></script> 
<script src="assets/js/slick.min.js"></script> 
<script src="assets/js/owl.carousel.min.js"></script>

<?php if(isset($_GET['loginerror'])): ?>
<script>
$(document).ready(function(){
    $('#loginform').modal('show');
});
</script>
<?php endif; ?>

</body>
</html>
