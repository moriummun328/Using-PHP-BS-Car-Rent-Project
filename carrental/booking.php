<?php
session_start();
include('includes/config.php');
error_reporting(0);

$package = null;
$vehicle = null;
$pkgid = isset($_GET['pkgid']) ? intval($_GET['pkgid']) : 0;
$vhid  = isset($_GET['vhid']) ? intval($_GET['vhid']) : 0;

// ---------------- PACKAGE BOOKING ---------------- //
if($pkgid){
    $sql = "SELECT rp.*, tv.VehiclesTitle, tv.PricePerDay as vehicle_price, tv.id as vehicle_id
            FROM rental_packages rp 
            LEFT JOIN tblvehicles tv ON rp.vehicle_id = tv.id 
            WHERE rp.id=:pkgid AND rp.status=1";
    $query = $dbh->prepare($sql);
    $query->bindParam(':pkgid',$pkgid,PDO::PARAM_INT);
    $query->execute();
    $package = $query->fetch(PDO::FETCH_OBJ);

    if(!$package){
        header('location:rental-packages.php');
        exit;
    }
}

// ---------------- VEHICLE BOOKING ---------------- //
if($vhid && !$pkgid){
    $sql = "SELECT * FROM tblvehicles WHERE id=:vhid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':vhid',$vhid,PDO::PARAM_INT);
    $query->execute();
    $vehicle = $query->fetch(PDO::FETCH_OBJ);

    if(!$vehicle){
        header('location:car-listing.php');
        exit;
    }
}

// ---------------- BOOKING FORM SUBMIT ---------------- //
if(isset($_POST['submit'])){
    $fromdate = $_POST['fromdate'];
    $todate   = $_POST['todate'];
    $message  = $_POST['message'];
    $useremail = $_SESSION['login'];
    $bookingno = mt_rand(100000000,999999999);

    // License upload
    $license_path = '';
    if(isset($_FILES['license']) && $_FILES['license']['error']==0){
        $target_dir = "admin/img/licenses/";
        $license_path = $target_dir . time() . '_' . basename($_FILES["license"]["name"]);
        move_uploaded_file($_FILES["license"]["tmp_name"], $license_path);
    }

    // Pickup & Drop info
    $pickup_division = $_POST['pickup_division'];
    $pickup_district = $_POST['pickup_district'];
    $pickup_upazila  = $_POST['pickup_upazila'];
    $pickup_union    = $_POST['pickup_union'];
    $drop_division   = $_POST['drop_division'];
    $drop_district   = $_POST['drop_district'];
    $drop_upazila    = $_POST['drop_upazila'];
    $drop_union      = $_POST['drop_union'];
    $nid = $_POST['nid'];

    // Rent calculation
    if($package){ 
        // Package booking calculation
        $total_days = $package->duration_days;
        $base_rent = $package->price_per_day * $total_days;
        $discount = ($package->offer_percentage / 100) * $base_rent;
        $total_rent = $base_rent - $discount;
        $vehicle_id = $package->vehicle_id;
        $pkg_id = $package->id;
    } else {
        // Vehicle booking calculation (simple day difference)
        $date1 = new DateTime($fromdate);
        $date2 = new DateTime($todate);
        $diff = $date1->diff($date2)->days + 1;
        $total_days = $diff;
        $base_rent = $vehicle->PricePerDay * $total_days;
        $discount = 0;
        $total_rent = $base_rent;
        $vehicle_id = $vehicle->id;
        $pkg_id = $package ? $package->id : 0;
    }

    // Insert booking
    $sql="INSERT INTO tblbooking(
        BookingNumber, userEmail, VehicleId, FromDate, ToDate, message, Status, LicenseFile, nid,
        PickupDivision, PickupDistrict, PickupUpazila, PickupUnion,
        DropDivision, DropDistrict, DropUpazila, DropUnion,
        PaidAmount, DueAmount, PaymentStatus, PackageId
    ) VALUES (
        :bookingno, :useremail, :vehicleid, :fromdate, :todate, :message, 0, :license, :nid,
        :pickup_division, :pickup_district, :pickup_upazila, :pickup_union,
        :drop_division, :drop_district, :drop_upazila, :drop_union,
        0, :due, 'Pending', :pkgid
    )";

    $query = $dbh->prepare($sql);
    $query->bindParam(':bookingno',$bookingno,PDO::PARAM_STR);
    $query->bindParam(':useremail',$useremail,PDO::PARAM_STR);
    $query->bindParam(':vehicleid',$vehicle_id,PDO::PARAM_INT);
    $query->bindParam(':fromdate',$fromdate,PDO::PARAM_STR);
    $query->bindParam(':todate',$todate,PDO::PARAM_STR);
    $query->bindParam(':message',$message,PDO::PARAM_STR);
    $query->bindParam(':license',$license_path,PDO::PARAM_STR);
    $query->bindParam(':nid',$nid,PDO::PARAM_STR);
    $query->bindParam(':pickup_division',$pickup_division,PDO::PARAM_STR);
    $query->bindParam(':pickup_district',$pickup_district,PDO::PARAM_STR);
    $query->bindParam(':pickup_upazila',$pickup_upazila,PDO::PARAM_STR);
    $query->bindParam(':pickup_union',$pickup_union,PDO::PARAM_STR);
    $query->bindParam(':drop_division',$drop_division,PDO::PARAM_STR);
    $query->bindParam(':drop_district',$drop_district,PDO::PARAM_STR);
    $query->bindParam(':drop_upazila',$drop_upazila,PDO::PARAM_STR);
    $query->bindParam(':drop_union',$drop_union,PDO::PARAM_STR);
    $query->bindParam(':due', $total_rent, PDO::PARAM_STR);
    $query->bindParam(':pkgid', $pkg_id, PDO::PARAM_INT);
    $query->execute();

    $lastInsertId = $dbh->lastInsertId();
    if($lastInsertId){
        $_SESSION['booking_id'] = $lastInsertId;
        $_SESSION['total_amount'] = $total_rent;
        echo "<script>alert('Booking Accepted! Total Amount: ৳$total_rent');</script>";
        echo "<script>window.location.href='payment.php';</script>";
    } else {
        echo "<script>alert('Something went wrong. Try again');</script>";
        echo "<script>window.location.href='car-listing.php';</script>";
    }
}
?>


<!DOCTYPE HTML>
<html lang="en">
<head>
<title>Car Rental | Book Package</title>
<link rel="stylesheet" href="assets/css/bootstrap.min.css" type="text/css">
<link rel="stylesheet" href="assets/css/style.css" type="text/css">
<link href="assets/css/font-awesome.min.css" rel="stylesheet">

<script src="assets/js/bootstrap.min.js"></script>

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

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            
            <!-- Package Info Card -->
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-body text-center">
                    <h2 class="text-primary mb-3">
                        Book Package: <?php echo htmlentities($package->package_name); ?>
                    </h2>
                    <h5 class="text-muted">
                        Vehicle: <?php echo htmlentities($package->VehiclesTitle ?: 'All Vehicles') ?>
                    </h5>
                    <hr>
                    <p><strong>Price/Day:</strong> ৳<?php echo htmlentities($package->price_per_day); ?></p>
                    <p><strong>Duration:</strong> <?php echo htmlentities($package->duration_days); ?> day(s)</p>
                    <?php if($package->offer_percentage>0): ?>
                        <p class="text-success"><strong>Offer:</strong> <?php echo htmlentities($package->offer_percentage); ?>% OFF</p>
                    <?php endif; ?>
                    <?php if($package->insurance_included): ?>
                        <p class="text-info"><strong>Insurance:</strong> Included</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Booking Form Card -->
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0 text-center">Booking Details</h5>
                </div>
                <div class="card-body">
                    <form method="post" enctype="multipart/form-data">
                        
                        <!-- Dates -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>From Date</label>
                                <input type="date" name="fromdate" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>To Date</label>
                                <input type="date" name="todate" class="form-control" required>
                            </div>
                        </div>

                        <!-- Pickup Location -->
<!-- Pickup Location -->
<h5 class="mt-4 text-secondary">Pickup Location</h5>
<div class="row g-3"> <!-- g-3: row gap for better spacing -->
    <div class="col-md-6">
        <select id="pickup_division" name="pickup_division" class="form-control" required>
            <option value="">Select Division</option>
            <?php foreach($dbh->query("SELECT * FROM divisions") as $div){
                echo "<option value='{$div['id']}'>{$div['name']}</option>";
            } ?>
        </select>
    </div>
    <div class="col-md-6">
        <select id="pickup_district" name="pickup_district" class="form-control" required>
            <option value="">Select District</option>
        </select>
    </div>
    <div class="col-md-6" style=" margin-top: 10px;">
        <select id="pickup_upazila" name="pickup_upazila" class="form-control" required>
            <option value="">Select Upazila</option>
        </select>
    </div>
    <div class="col-md-6"style=" margin-top: 10px;">
        <select id="pickup_union" name="pickup_union" class="form-control" required>
            <option value="">Select Union</option>
        </select>
    </div>
</div>

<hr class="my-4"> <!-- Pickup এবং Drop-off আলাদা করার জন্য horizontal line -->

<!-- Drop-off Location -->
<h5 class="mt-4 text-secondary">Drop-off Location</h5>
<div class="row g-3"> <!-- g-3: row gap for better spacing -->
    <div class="col-md-6">
        <select id="drop_division" name="drop_division" class="form-control" required>
            <option value="">Select Division</option>
            <?php foreach($dbh->query("SELECT * FROM divisions") as $div){
                echo "<option value='{$div['id']}'>{$div['name']}</option>";
            } ?>
        </select>
    </div>
    <div class="col-md-6">
        <select id="drop_district" name="drop_district" class="form-control" required>
            <option value="">Select District</option>
        </select>
    </div>
    <div class="col-md-6" style=" margin-top: 10px;">
        <select id="drop_upazila" name="drop_upazila" class="form-control" required>
            <option value="">Select Upazila</option>
        </select>
    </div>
    <div class="col-md-6" style=" margin-top: 10px;">
        <select id="drop_union" name="drop_union" class="form-control" required>
            <option value="">Select Union</option>
        </select>
    </div>
</div>


                        <!-- Upload + NID -->
                        <div class="row mt-5">
                            <div class="col-md-6 mb-3" style="margin-top: 20px;">
                                <label>Upload Driving License (optional)</label>
                                <input type="file" name="license" class="form-control"style="margin-top: 10px;">
                            </div>
                            <div class="col-md-6 mb-3" style="margin-top: 20px;">
                                <label>NID <span class="text-danger">*</span></label>
                                <input type="text" name="nid" class="form-control" required style="margin-top: 10px;">
                            </div>
                        </div>

                        <!-- Message -->
                        <div class="form-group">
                            <label>Message</label>
                            <textarea name="message" class="form-control" rows="3" placeholder="Write a message"></textarea>
                        </div>

                        <!-- Submit -->
                        <div class="text-center mt-4  ">
                            <button type="submit" name="submit" class="btn btn-lg btn-success px-5" style=" margin-bottom: 20px;">
                                <i class="fa fa-car"></i> Book Now
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>


<?php include('includes/footer.php'); ?>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script> 
<script src="assets/js/interface.js"></script> 
<script src="assets/switcher/js/switcher.js"></script>
<script src="assets/js/bootstrap-slider.min.js"></script> 
<script src="assets/js/slick.min.js"></script> 
<script src="assets/js/owl.carousel.min.js"></script>
 
<script>
$('#pickup_division').change(function(){
    var id = $(this).val();
    $.get('ajax/get_districts.php?division_id='+id,function(data){
        $('#pickup_district').html(data);
        $('#pickup_upazila').html('<option>Select Upazila</option>');
        $('#pickup_union').html('<option>Select Union</option>');
    });
});
$('#pickup_district').change(function(){
    var id = $(this).val();
    $.get('ajax/get_upazilas.php?district_id='+id,function(data){
        $('#pickup_upazila').html(data);
        $('#pickup_union').html('<option>Select Union</option>');
    });
});
$('#pickup_upazila').change(function(){
    var id = $(this).val();
    $.get('ajax/get_unions.php?upazila_id='+id,function(data){
        $('#pickup_union').html(data);
    });
});

$('#drop_division').change(function(){
    var id = $(this).val();
    $.get('ajax/get_districts.php?division_id='+id,function(data){
        $('#drop_district').html(data);
        $('#drop_upazila').html('<option>Select Upazila</option>');
        $('#drop_union').html('<option>Select Union</option>');
    });
});
$('#drop_district').change(function(){
    var id = $(this).val();
    $.get('ajax/get_upazilas.php?district_id='+id,function(data){
        $('#drop_upazila').html(data);
        $('#drop_union').html('<option>Select Union</option>');
    });
});
$('#drop_upazila').change(function(){
    var id = $(this).val();
    $.get('ajax/get_unions.php?upazila_id='+id,function(data){
        $('#drop_union').html(data);
    });
});
</script>

</body>
</html>
