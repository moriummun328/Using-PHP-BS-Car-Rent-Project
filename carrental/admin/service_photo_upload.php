<?php
require_once __DIR__.'/../config/dbConfig.php';
$conn = (new Database())->dbConnection();

// ফর্ম submit হলে
if(isset($_POST['upload'])){
    $from_division = $_POST['from_division'];
    $to_division   = $_POST['to_division'];
    $price_per_day = $_POST['price_per_day'];

    // 1️⃣ Update RentPrice table (if exists)
    $stmt = $conn->prepare("
        UPDATE RentPrice 
        SET price_per_day = ? 
        WHERE from_division = ? AND to_division = ?
    ");
    $stmt->execute([$price_per_day, $from_division, $to_division]);

    // 2️⃣ Get rent_id for selected division pair
    $stmtId = $conn->prepare("
        SELECT id FROM RentPrice 
        WHERE from_division = ? AND to_division = ?
        LIMIT 1
    ");
    $stmtId->execute([$from_division, $to_division]);
    $rent_id = $stmtId->fetchColumn();

    // 3️⃣ Upload multiple images
    $total = count($_FILES['images']['name']);
    for($i=0; $i<$total; $i++){
        $tmpFilePath = $_FILES['images']['tmp_name'][$i];
        if($tmpFilePath != ""){
            $newFileName = 'admin/uploads/'.time().'_'.$_FILES['images']['name'][$i];
            move_uploaded_file($tmpFilePath, $newFileName);

            $stmtImg = $conn->prepare("INSERT INTO RentImages (rent_id, image_url) VALUES (?, ?)");
            $stmtImg->execute([$rent_id, $newFileName]);
        }
    }

    $successMsg = "Division, Price & Images updated successfully!";
}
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
  <style>
		.errorWrap {
    padding: 10px;
    margin: 0 0 20px 0;
    background: #fff;
    border-left: 4px solid #dd3d36;
    -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
    box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
}
.succWrap{
    padding: 10px;
    margin: 0 0 20px 0;
    background: #fff;
    border-left: 4px solid #5cb85c;
    -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
    box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
}
		</style>

</head>

<body>
	<?php include('includes/header.php');?>

	<div class="ts-main-content">
		<?php include('includes/leftbar.php');?>
		<div class="content-wrapper">
			<div class="container-fluid">

				<div class="row">
					<div class="col-md-12">

						<h2 class="page-title">	Service Photo</h2>

						<!-- Zero Configuration Table -->
						<div class="panel panel-default">
							<div class="panel-heading">Service Photo Uploads</div>
							<div class="panel-body">
								<div class="main-content">
                <?php if(isset($successMsg)) {
                        echo '<div class="alert alert-success">'.$successMsg.'</div>';
                    } ?>

                    <form method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Select From Division</label>
                            <select name="from_division" class="form-control" required>
                                <option value="">Select From Division</option>
                                <?php
                                $stmt = $conn->query("SELECT DISTINCT from_division FROM RentPrice");
                                while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                                    echo "<option value='".$row['from_division']."'>".$row['from_division']."</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Select To Division</label>
                            <select name="to_division" class="form-control" required>
                                <option value="">Select To Division</option>
                                <?php
                                $stmt = $conn->query("SELECT DISTINCT to_division FROM RentPrice");
                                while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                                    echo "<option value='".$row['to_division']."'>".$row['to_division']."</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Price Per Day (BDT)</label>
                            <input type="number" name="price_per_day" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Upload Images</label>
                            <input type="file" name="images[]" multiple class="form-control" required>
                        </div>

                        <button type="submit" name="upload" class="btn btn-primary">Upload Images & Save Price</button>
                    </form>

                </div>

							</div>
						</div>

					

					</div>
				</div>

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

