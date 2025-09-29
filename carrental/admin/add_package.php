
<?php
session_start();
include('../includes/config.php');

if(isset($_POST['submit'])){
    $vehicle_id = $_POST['vehicle_id'];
    $package_name = $_POST['package_name'];
    $price_per_day = $_POST['price_per_day'];
    $duration_days = $_POST['duration_days'];
    $insurance = isset($_POST['insurance']) ? 1 : 0;
    $offer_percentage = $_POST['offer_percentage'];
    $start_date = $_POST['start_date'] ?: null;
    $end_date = $_POST['end_date'] ?: null;
    $description = $_POST['description'];
    $status = $_POST['status'];

    $sql = "INSERT INTO rental_packages(vehicle_id, package_name, price_per_day, duration_days, insurance_included, offer_percentage, start_date, end_date, description, status)
            VALUES(:vehicle_id, :package_name, :price_per_day, :duration_days, :insurance_included, :offer_percentage, :start_date, :end_date, :description, :status)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':vehicle_id',$vehicle_id,PDO::PARAM_INT);
    $query->bindParam(':package_name',$package_name,PDO::PARAM_STR);
    $query->bindParam(':price_per_day',$price_per_day,PDO::PARAM_STR);
    $query->bindParam(':duration_days',$duration_days,PDO::PARAM_INT);
    $query->bindParam(':insurance_included',$insurance,PDO::PARAM_INT);
    $query->bindParam(':offer_percentage',$offer_percentage,PDO::PARAM_INT);
    $query->bindParam(':start_date',$start_date,PDO::PARAM_STR);
    $query->bindParam(':end_date',$end_date,PDO::PARAM_STR);
    $query->bindParam(':description',$description,PDO::PARAM_STR);
    $query->bindParam(':status',$status,PDO::PARAM_INT);
    $query->execute();
    
    echo "<script>alert('Package added successfully!');</script>";
     header("Location: manage-packages.php");
    exit();
}
?>

 ?>

<!doctype html>
<html lang="en" class="no-js">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="theme-color" content="#3e454c">
    
    <title>Car Rental Portal |Admin Manage Subscribers   </title>

    <!-- Font awesome -->
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <!-- Sandstone Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Bootstrap Datatables -->
    <link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
    <!-- Bootstrap social button library -->
    <link rel="stylesheet" href="css/bootstrap-social.css">
    <!-- Bootstrap select -->
    <link rel="stylesheet" href="css/bootstrap-select.css">
    <!-- Bootstrap file input -->
    <link rel="stylesheet" href="css/fileinput.min.css">
    <!-- Awesome Bootstrap checkbox -->
    <link rel="stylesheet" href="css/awesome-bootstrap-checkbox.css">
    <!-- Admin Stye -->
    <link rel="stylesheet" href="css/style.css">

</head>

<body>
    <?php include('includes/header.php');?>

    <div class="ts-main-content">
        <?php include('includes/leftbar.php');?>
        <div class="content-wrapper">
            <div class="container-fluid">

               <form method="post" class="p-3 border rounded">
    <div class="container-fluid mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Add Rental Package</h5>
        </div>
        <div class="card-body">
            <form method="post" id="addPackageForm">
                <!-- Vehicle -->
                <div class="form-group">
                    <label for="vehicle">Vehicle</label>
                    <select id="vehicle" name="vehicle_id" class="form-control">
                        <option value="0">All Vehicles</option>
                        <?php foreach($dbh->query("SELECT id, VehiclesTitle FROM tblvehicles") as $v){
                            echo "<option value='{$v['id']}'>{$v['VehiclesTitle']}</option>";
                        } ?>
                    </select>
                </div>

                <!-- Package Name -->
                <div class="form-group">
                    <label for="package_name">Package Name</label>
                    <input type="text" id="package_name" name="package_name" class="form-control" placeholder="Enter package name" required>
                </div>

                <!-- Price, Duration, Insurance -->
                <div class="form-row">
                    <div class="form-group col-md-3">
                        <label for="price_per_day">Price Per Day</label>
                        <input type="number" id="price_per_day" name="price_per_day" class="form-control" placeholder="0" required>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="duration_days">Duration (days)</label>
                        <input type="number" id="duration_days" name="duration_days" class="form-control" value="1" required>
                    </div>
                      <!-- Offer Percentage -->
                 <div class="form-group col-md-3 d-flex align-items-center">
                <div class="form-group">
                    <label for="offer_percentage">Offer %</label>
                    <input type="number" id="offer_percentage" name="offer_percentage" class="form-control" value="0" placeholder="0%">
                </div>
            </div>
                    <div class="form-group col-md-3 d-flex align-items-center">
                        <div class="form-check ">
                            <input type="checkbox" name="insurance" class="form-check-input " id="insurance" style="margin-top: 40px;">
                            <label class="form-check-label" for="insurance">Insurance Included</label>
                        </div>
                    </div>
                </div>

              

                <!-- Offer Dates -->
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="start_date">Start Date (Offer)</label>
                        <input type="date" id="start_date" name="start_date" class="form-control">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="end_date">End Date (Offer)</label>
                        <input type="date" id="end_date" name="end_date" class="form-control">
                    </div>
                </div>

                <!-- Description -->
                <div class="form-row">
                    <div class="form-group col-md-9">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="4" placeholder="Enter package description"></textarea>
                </div>

                <!-- Status -->
                <div class="form-group col-md-3">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="form-control">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                    
                </div>
                
                <!-- Submit Button -->
                <button type="submit" name="submit" class="btn btn-success btn-block">Add Package</button>
            </form>
        </div>
    </div>
</div>

        </form>
    </div>
</div>

    </div>

    <!-- Loading Scripts -->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap-select.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.dataTables.min.js"></script>
    <script src="js/dataTables.bootstrap.min.js"></script>
    <script src="js/Chart.min.js"></script>
    <script src="js/fileinput.js"></script>
    <script src="js/chartData.js"></script>
    <script src="js/main.js"></script>
</body>
</html>

