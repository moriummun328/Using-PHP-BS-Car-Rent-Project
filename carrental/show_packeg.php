<?php

session_start();
error_reporting(0);
include('includes/config.php');
include('includes/login.php'); 
include('includes/registration.php'); 

// সব অ্যাকটিভ প্যাকেজ এবং গাড়ি নিয়ে আসা
$sql = "SELECT rp.*, tv.VehiclesTitle, tv.Vimage1 
        FROM rental_packages rp 
        LEFT JOIN tblvehicles tv ON rp.vehicle_id = tv.id 
        WHERE rp.status = 1";
$query = $dbh->prepare($sql);
$query->execute();
$packages = $query->fetchAll(PDO::FETCH_OBJ);


?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rental Packages</title>

  <!--Bootstrap -->
<link rel="stylesheet" href="assets/css/bootstrap.min.css" type="text/css">
<!--Custom Style -->
<link rel="stylesheet" href="assets/css/style.css" type="text/css">
<!--FontAwesome -->
<link href="assets/css/font-awesome.min.css" rel="stylesheet">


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


<style>
    body {
        background-color: #f4f6f9;
    }
    .package-card {
        margin-top: 20px;
        margin-bottom: 20px;
        border-radius: 15px;
        overflow: hidden;
        transition: transform 0.3s, box-shadow 0.3s;
        border: none;
    }
    .package-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }
    .package-img {
        height: 220px;
        object-fit: cover;
    }
    .card-header {
        font-weight: bold;
        font-size: 1.3rem;
        background-color: #007bff;
        color: #fff;
        text-align: center;
    }
    .badge {
        font-size: 0.85em;
        margin-right: 5px;
        padding: 5px 8px;
    }
    .card-body p {
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
    }
    .book-btn {
        transition: 0.3s;
    }
    .book-btn:hover {
        transform: scale(1.05);
    }
    .card-footer {
        background-color: #fff;
        text-align: center;
        border-top: none;
    }
    @media (max-width: 767px){
        .package-img{
            height: 180px;
        }
    }
</style>
</head>
<body>
    <!-- Start Switcher -->
<?php include('includes/colorswitcher.php'); ?>
<!-- /Switcher --> 

<?php include('includes/header.php'); ?>

<div class="container my-5">
    <h2 class="mb-5 text-center fw-bold">🚗 Our Exclusive Rental Packages</h2>
    <div class="row g-4">
        <?php if($query->rowCount() > 0): ?>
            <?php foreach($packages as $pkg): ?>
                <div class="col-lg-4 col-md-6 ">
                    <div class="card package-card h-100 shadow-sm ">
                        <?php if($pkg->Vimage1): ?>
                            <img src="admin/img/vehicleimages/<?php echo htmlentities($pkg->Vimage1); ?>" class="card-img-top package-img" alt="<?php echo htmlentities($pkg->VehiclesTitle); ?>">
                        <?php else: ?>
                            <img src="images/no-image.png" class="card-img-top package-img" alt="No Image">
                        <?php endif; ?>
                        <div class="card-header">
                            <?php echo htmlentities($pkg->package_name); ?>
                        </div>
                        <div class="card-body">
                            <p><strong>Vehicle:</strong> <?php echo htmlentities($pkg->VehiclesTitle ?: 'All Vehicles'); ?></p>
                            <p><strong>Price/Day:</strong> ৳<?php echo htmlentities($pkg->price_per_day); ?></p>
                            <p><strong>Duration:</strong> <?php echo htmlentities($pkg->duration_days); ?> day(s)</p>
                            <?php if($pkg->insurance_included): ?>
                                <span class="badge bg-success">Insurance Included</span>
                            <?php endif; ?>
                            <?php if($pkg->offer_percentage > 0): ?>
                                <span class="badge bg-warning text-dark"><?php echo htmlentities($pkg->offer_percentage); ?>% OFF</span>
                            <?php endif; ?>
                            <p class="mt-3"><?php echo htmlentities($pkg->description); ?></p>
                        </div>
                        <div class="card-footer">
                            <?php if ($_SESSION['login']): ?>
                                <a href="booking.php?pkgid=<?php echo $pkg->id; ?>" class="btn btn-primary  book-btn btn-" style='width: 100%;'>Book Now</a>
                            <?php else: ?>
                                <a href="#loginform" class="btn btn-warning w-100" data-toggle="modal" data-dismiss="modal">Login to Book</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info text-center">No packages available right now.</div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include('includes/footer.php'); ?>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script> 
<script src="assets/js/interface.js"></script> 
<!--Switcher-->
<script src="assets/switcher/js/switcher.js"></script>
<!--bootstrap-slider-JS--> 
<script src="assets/js/bootstrap-slider.min.js"></script> 
<!--Slider-JS--> 
<script src="assets/js/slick.min.js"></script> 
<script src="assets/js/owl.carousel.min.js"></script>
</body>
</html>
