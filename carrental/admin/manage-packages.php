<?php
session_start();
include('../includes/config.php');

if(strlen($_SESSION['alogin'])==0){ 
    header('location:index.php');
    exit;
}

// Delete package
if(isset($_GET['del'])){
    $delid = intval($_GET['del']);
    $sql = "DELETE FROM rental_packages WHERE id=:id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':id',$delid,PDO::PARAM_INT);
    $query->execute();
    $msg = "Package deleted successfully!";
}

// Fetch all packages
$sql = "SELECT rp.*, tv.VehiclesTitle FROM rental_packages rp LEFT JOIN tblvehicles tv ON rp.vehicle_id = tv.id";
$query = $dbh->prepare($sql);
$query->execute();
$packages = $query->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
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
            <div class="container-fluid">
                <div class="container my-5">
    <h2 class="mb-4">Manage Rental Packages</h2>
    
    <?php if(isset($msg)){ ?>
        <div class="alert alert-success"><?php echo htmlentities($msg); ?></div>
    <?php } ?>

    <a href="add_package.php" class="btn btn-success mb-3">Add New Package</a>

    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Vehicle</th>
                <th>Package Name</th>
                <th>Price/Day</th>
                <th>Duration</th>
                <th>Insurance</th>
                <th>Offer %</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php $cnt=1; foreach($packages as $pkg){ ?>
            <tr>
                <td><?php echo $cnt++; ?></td>
                <td><?php echo htmlentities($pkg->VehiclesTitle ?: 'All Vehicles'); ?></td>
                <td><?php echo htmlentities($pkg->package_name); ?></td>
                <td>৳<?php echo htmlentities($pkg->price_per_day); ?></td>
                <td><?php echo htmlentities($pkg->duration_days); ?> day(s)</td>
                <td><?php echo $pkg->insurance_included ? 'Yes' : 'No'; ?></td>
                <td><?php echo htmlentities($pkg->offer_percentage); ?>%</td>
                <td><?php echo $pkg->status ? 'Active' : 'Inactive'; ?></td>
                <td>
                    <a href="edit-package.php?id=<?php echo $pkg->id; ?>" class="btn btn-sm btn-primary">Edit</a>
                    <a href="?del=<?php echo $pkg->id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete this package?')">Delete</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>


    </div>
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
</body>
</html>









