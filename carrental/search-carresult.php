<?php 
session_start();
include('includes/config.php');
error_reporting(0);
?>

<!DOCTYPE HTML>
<html lang="en">
<head>

<title>Car Rental Portal | Car Listing</title>
<!--Bootstrap -->
<link rel="stylesheet" href="assets/css/bootstrap.min.css" type="text/css">
<!--Custome Style -->
<link rel="stylesheet" href="assets/css/style.css" type="text/css">
<!--OWL Carousel slider-->
<link rel="stylesheet" href="assets/css/owl.carousel.css" type="text/css">
<link rel="stylesheet" href="assets/css/owl.transitions.css" type="text/css">
<!--slick-slider -->
<link href="assets/css/slick.css" rel="stylesheet">
<!--bootstrap-slider -->
<link href="assets/css/bootstrap-slider.min.css" rel="stylesheet">
<!--FontAwesome Font Style -->
<link href="assets/css/font-awesome.min.css" rel="stylesheet">

<!-- SWITCHER -->
<link rel="stylesheet" id="switcher-css" type="text/css" href="assets/switcher/css/switcher.css" media="all" />
<link rel="alternate stylesheet" type="text/css" href="assets/switcher/css/red.css" title="red" media="all" data-default-color="true" />
<link rel="alternate stylesheet" type="text/css" href="assets/switcher/css/orange.css" title="orange" media="all" />
<link rel="alternate stylesheet" type="text/css" href="assets/switcher/css/blue.css" title="blue" media="all" />
<link rel="alternate stylesheet" type="text/css" href="assets/switcher/css/pink.css" title="pink" media="all" />
<link rel="alternate stylesheet" type="text/css" href="assets/switcher/css/green.css" title="green" media="all" />
<link rel="alternate stylesheet" type="text/css" href="assets/switcher/css/purple.css" title="purple" media="all" />

<!-- Fav and touch icons -->
<link rel="apple-touch-icon-precomposed" sizes="144x144" href="assets/images/favicon-icon/apple-touch-icon-144-precomposed.png">
<link rel="apple-touch-icon-precomposed" sizes="114x114" href="assets/images/favicon-icon/apple-touch-icon-114-precomposed.html">
<link rel="apple-touch-icon-precomposed" sizes="72x72" href="assets/images/favicon-icon/apple-touch-icon-72-precomposed.png">
<link rel="apple-touch-icon-precomposed" href="assets/images/favicon-icon/apple-touch-icon-57-precomposed.png">
<link rel="shortcut icon" href="assets/images/favicon-icon/favicon.png">
<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,900" rel="stylesheet">
</head>
<body>

<?php include('includes/colorswitcher.php');?>
<?php include('includes/header.php');?>

<!--Page Header-->
<section class="page-header listing_page">
  <div class="container">
    <div class="page-header_wrap">
      <div class="page-heading">
        <h1>Car Listing</h1>
      </div>
      <ul class="coustom-breadcrumb">
        <li><a href="#">Home</a></li>
        <li>Car Listing</li>
      </ul>
    </div>
  </div>
  <div class="dark-overlay"></div>
</section>

<!--Listing-->
<section class="listing-page">
  <div class="container">
    <div class="row">
      <div class="col-md-9 col-md-push-3">
        <div class="result-sorting-wrapper">
          <div class="sorting-count">
<?php 
$brand = isset($_POST['brand']) ? $_POST['brand'] : '';
$fueltype = isset($_POST['fueltype']) ? $_POST['fueltype'] : '';

// Prepare query dynamically
$sql = "SELECT tblvehicles.*, tblbrands.BrandName 
        FROM tblvehicles 
        JOIN tblbrands ON tblbrands.id=tblvehicles.VehiclesBrand ";
$where = [];
if($brand != '') { $where[] = "tblvehicles.VehiclesBrand=:brand"; }
if($fueltype != '') { $where[] = "tblvehicles.FuelType=:fueltype"; }
if(count($where) > 0) { $sql .= " WHERE ".implode(' AND ', $where); }

$query = $dbh -> prepare($sql);
if($brand != '') { $query->bindParam(':brand',$brand,PDO::PARAM_STR); }
if($fueltype != '') { $query->bindParam(':fueltype',$fueltype,PDO::PARAM_STR); }
$query->execute();
$cnt = $query->rowCount();
?>
<p><span><?php echo htmlentities($cnt);?> Listings</span></p>
</div>
</div>

<?php 
$results = $query->fetchAll(PDO::FETCH_OBJ);
if($cnt > 0)
{
foreach($results as $result)
{  ?>
        <div class="product-listing-m gray-bg">
          <div class="product-listing-img">
              <img src="admin/img/vehicleimages/<?php echo htmlentities($result->Vimage1);?>" class="img-responsive" alt="Image" />
          </div>
          <div class="product-listing-content">
            <h5><a href="vehical-details.php?vhid=<?php echo htmlentities($result->id);?>">
                <?php echo htmlentities($result->BrandName);?> , <?php echo htmlentities($result->VehiclesTitle);?>
            </a></h5>
            <p class="list-price">$<?php echo htmlentities($result->PricePerDay);?> Per Day</p>
            <ul>
              <li><i class="fa fa-user"></i><?php echo htmlentities($result->SeatingCapacity);?> seats</li>
              <li><i class="fa fa-calendar"></i><?php echo htmlentities($result->ModelYear);?> model</li>
              <li><i class="fa fa-car"></i><?php echo htmlentities($result->FuelType);?></li>
            </ul>
            <a href="vehical-details.php?vhid=<?php echo htmlentities($result->id);?>" class="btn">View Details <span class="angle_arrow"><i class="fa fa-angle-right"></i></span></a>
          </div>
        </div>
<?php }} else { ?>
<p class="text-danger">No vehicles found</p>
<?php } ?>
         </div>

<!--Side-Bar-->
<aside class="col-md-3 col-md-pull-9">
<div class="sidebar_widget">
  <div class="widget_heading"><h5><i class="fa fa-filter"></i> Find Your  Car </h5></div>
  <div class="sidebar_filter">
    <form action="#" method="post">
      <div class="form-group select">
        <select name="brand" class="form-control">
          <option value="">Select Brand</option>
          <?php $sql = "SELECT * FROM tblbrands"; $query = $dbh->prepare($sql); $query->execute();
          $brands = $query->fetchAll(PDO::FETCH_OBJ);
          foreach($brands as $b) { ?>
            <option value="<?php echo htmlentities($b->id);?>"><?php echo htmlentities($b->BrandName);?></option>
          <?php } ?>
        </select>
      </div>
      <div class="form-group select">
        <select name="fueltype" class="form-control">
          <option value="">Select Fuel Type</option>
          <option value="Petrol">Petrol</option>
          <option value="Diesel">Diesel</option>
          <option value="CNG">CNG</option>
        </select>
      </div>
      <div class="form-group">
        <button type="submit" class="btn btn-block"><i class="fa fa-search"></i> Search Car</button>
      </div>
    </form>
  </div>
</div>

<div class="sidebar_widget">
  <div class="widget_heading"><h5><i class="fa fa-car"></i> Recently Listed Cars</h5></div>
  <div class="recent_addedcars">
    <ul>
<?php $sql="SELECT tblvehicles.*,tblbrands.BrandName FROM tblvehicles JOIN tblbrands ON tblbrands.id=tblvehicles.VehiclesBrand ORDER BY id DESC LIMIT 4";
$query=$dbh->prepare($sql); $query->execute(); $recent=$query->fetchAll(PDO::FETCH_OBJ);
foreach($recent as $r) { ?>
      <li class="gray-bg">
        <div class="recent_post_img"><a href="vehical-details.php?vhid=<?php echo htmlentities($r->id);?>"><img src="admin/img/vehicleimages/<?php echo htmlentities($r->Vimage1);?>" alt="image"></a></div>
        <div class="recent_post_title"><a href="vehical-details.php?vhid=<?php echo htmlentities($r->id);?>"><?php echo htmlentities($r->BrandName);?> , <?php echo htmlentities($r->VehiclesTitle);?></a>
        <p class="widget_price">$<?php echo htmlentities($r->PricePerDay);?> Per Day</p></div>
      </li>
<?php } ?>
    </ul>
  </div>
</div>
</aside>

</div>
</div>
</section>

<?php include('includes/footer.php');?>

<div id="back-top" class="back-top"> <a href="#top"><i class="fa fa-angle-up"></i></a></div>

<?php include('includes/login.php');?>
<?php include('includes/registration.php');?>
<?php include('includes/forgotpassword.php');?>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script> 
<script src="assets/js/interface.js"></script> 
<script src="assets/switcher/js/switcher.js"></script>
<script src="assets/js/bootstrap-slider.min.js"></script> 
<script src="assets/js/slick.min.js"></script> 
<script src="assets/js/owl.carousel.min.js"></script>

</body>
</html>
