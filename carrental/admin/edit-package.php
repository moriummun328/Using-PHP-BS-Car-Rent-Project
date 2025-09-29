<?php
session_start();
include('../includes/config.php');

if(strlen($_SESSION['alogin'])==0){ 
    header('location:index.php');
    exit;
}

$id = intval($_GET['id']);

// Fetch package details
$sql = "SELECT * FROM rental_packages WHERE id=:id";
$query = $dbh->prepare($sql);
$query->bindParam(':id',$id,PDO::PARAM_INT);
$query->execute();
$package = $query->fetch(PDO::FETCH_OBJ);

if(isset($_POST['update'])){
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

    $sql = "UPDATE rental_packages SET vehicle_id=:vehicle_id, package_name=:package_name, price_per_day=:price_per_day, duration_days=:duration_days, insurance_included=:insurance_included, offer_percentage=:offer_percentage, start_date=:start_date, end_date=:end_date, description=:description, status=:status WHERE id=:id";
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
    $query->bindParam(':id',$id,PDO::PARAM_INT);
    $query->execute();

    $msg = "Package updated successfully!";

    header("Location: manage-packages.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Package</title>

     <meta charset="UTF-8">
    <title>Manage Rental Packages</title>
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
            <div class="container my-5">
    <h2>Edit Package</h2>

    <?php if(isset($msg)){ ?>
        <div class="alert alert-success"><?php echo htmlentities($msg); ?></div>
    <?php } ?>

    <form method="post">
        <div class="mb-3">
            <label>Vehicle</label>
            <select name="vehicle_id" class="form-control">
                <option value="0">All Vehicles</option>
                <?php foreach($dbh->query("SELECT id, VehiclesTitle FROM tblvehicles") as $v){
                    $selected = ($v['id'] == $package->vehicle_id) ? "selected" : "";
                    echo "<option value='{$v['id']}' $selected>{$v['VehiclesTitle']}</option>";
                } ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Package Name</label>
            <input type="text" name="package_name" class="form-control" value="<?php echo htmlentities($package->package_name); ?>" required>
        </div>
        <div class="mb-3">
            <label>Price Per Day</label>
            <input type="number" name="price_per_day" class="form-control" value="<?php echo htmlentities($package->price_per_day); ?>" required>
        </div>
        <div class="mb-3">
            <label>Duration (days)</label>
            <input type="number" name="duration_days" class="form-control" value="<?php echo htmlentities($package->duration_days); ?>" required>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="insurance" class="form-check-input" id="insurance" <?php echo $package->insurance_included ? 'checked' : ''; ?>>
            <label class="form-check-label" for="insurance">Insurance Included</label>
        </div>
        <div class="mb-3">
            <label>Offer %</label>
            <input type="number" name="offer_percentage" class="form-control" value="<?php echo htmlentities($package->offer_percentage); ?>">
        </div>
        <div class="mb-3">
            <label>Start Date</label>
            <input type="date" name="start_date" class="form-control" value="<?php echo htmlentities($package->start_date); ?>">
        </div>
        <div class="mb-3">
            <label>End Date</label>
            <input type="date" name="end_date" class="form-control" value="<?php echo htmlentities($package->end_date); ?>">
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"><?php echo htmlentities($package->description); ?></textarea>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="1" <?php echo $package->status ? 'selected' : ''; ?>>Active</option>
                <option value="0" <?php echo !$package->status ? 'selected' : ''; ?>>Inactive</option>
            </select>
        </div>
        <button type="submit" name="update" class="btn btn-primary">Update Package</button>
        <a href="manage-packages.php" class="btn btn-warning btn-sm">
    <i class="fa fa-arrow-left"></i> Back
        </a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
            

    </div>
</div>

</body>
</html>




