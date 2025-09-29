<?php
session_start();
/*error_reporting(0);
*/include('includes/config.php');
require_once __DIR__.'/../config/class.user.php';
if(strlen($_SESSION['alogin'])==0)
{   
    header('location:index.php');
}
else{
if(isset($_REQUEST['eid']))
{
    $eid=intval($_GET['eid']);
    $status="2";
    $sql = "UPDATE tblbooking SET Status=:status WHERE id=:eid";
    $query = $dbh->prepare($sql);
    $query -> bindParam(':status',$status, PDO::PARAM_STR);
    $query-> bindParam(':eid',$eid, PDO::PARAM_STR);
    $query -> execute();
    echo "<script>alert('Booking Successfully Cancelled');</script>";
    echo "<script type='text/javascript'> document.location = 'canceled-bookings.php'; </script>";
}

if(isset($_REQUEST['aeid']))
{
    $aeid=intval($_GET['aeid']);
    $status=1;

    // Booking status update
    $sql = "UPDATE tblbooking SET Status=:status WHERE id=:aeid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':status',$status, PDO::PARAM_STR);
    $query->bindParam(':aeid',$aeid, PDO::PARAM_STR);
    $query->execute();

    // Fetch booking & user info for email
   $sql2 = "SELECT u.FullName, u.EmailId, b.BrandName, v.VehiclesTitle, bk.BookingNumber, bk.FromDate, bk.ToDate,
       DATEDIFF(bk.ToDate,bk.FromDate)+1 as total_days, v.PricePerDay, (bk.PaidAmount + bk.DueAmount) as TotalAmount,
       bk.PaidAmount, bk.DueAmount, bk.nid, bk.LicenseFile,
       pd.name as pickup_division_name, pt.name as pickup_district_name, pu.name as pickup_upazila_name, puu.name as pickup_union_name,
       dd.name as drop_division_name, dt.name as drop_district_name, du.name as drop_upazila_name, duu.name as drop_union_name
FROM tblbooking bk
JOIN tblvehicles v ON v.id = bk.VehicleId
JOIN tblusers u ON u.EmailId = bk.userEmail
JOIN tblbrands b ON v.VehiclesBrand = b.id
LEFT JOIN divisions pd ON pd.id = bk.PickupDivision
LEFT JOIN districts pt ON pt.id = bk.PickupDistrict
LEFT JOIN upazilas pu ON pu.id = bk.PickupUpazila
LEFT JOIN unions puu ON puu.id = bk.PickupUnion
LEFT JOIN divisions dd ON dd.id = bk.DropDivision
LEFT JOIN districts dt ON dt.id = bk.DropDistrict
LEFT JOIN upazilas du ON du.id = bk.DropUpazila
LEFT JOIN unions duu ON duu.id = bk.DropUnion
WHERE bk.id=:bid";

    $query2 = $dbh->prepare($sql2);
    $query2->bindParam(':bid',$aeid, PDO::PARAM_STR);
    $query2->execute();
    $booking = $query2->fetch(PDO::FETCH_OBJ);

    if($booking){
        // Prepare receipt HTML
        $receipt = "
            <div style='width:700px; margin:auto; font-family:Arial,sans-serif; border:1px solid #ccc; padding:20px;'>
                <div style='text-align:center; margin-bottom:20px;'>
                    <h1 style='margin:0; color:#2E86C1;'>Car Rental Portal</h1>
                    <p style='margin:0;'>Booking Receipt</p>
                    <hr style='border:1px solid #2E86C1; margin-top:10px;'>
                </div>
                <table style='width:100%; border-collapse: collapse; margin-bottom: 20px;'>
                    <tr><th style='text-align:left; border-bottom:1px solid #ccc; padding:8px;'>Booking Number</th><td style='border-bottom:1px solid #ccc; padding:8px;'>{$booking->BookingNumber}</td></tr>
                    <tr><th style='text-align:left; border-bottom:1px solid #ccc; padding:8px;'>Name</th><td style='border-bottom:1px solid #ccc; padding:8px;'>{$booking->FullName}</td></tr>
                    <tr><th style='text-align:left; border-bottom:1px solid #ccc; padding:8px;'>Vehicle</th><td style='border-bottom:1px solid #ccc; padding:8px;'>{$booking->BrandName}, {$booking->VehiclesTitle}</td></tr>
                    <tr><th style='text-align:left; border-bottom:1px solid #ccc; padding:8px;'>Booking Dates</th><td style='border-bottom:1px solid #ccc; padding:8px;'>{$booking->FromDate} to {$booking->ToDate}</td></tr>
                    <tr><th style='text-align:left; border-bottom:1px solid #ccc; padding:8px;'>Total Days</th><td style='border-bottom:1px solid #ccc; padding:8px;'>{$booking->total_days}</td></tr>
                    <tr><th style='text-align:left; border-bottom:1px solid #ccc; padding:8px;'>Rent Per Day</th><td style='border-bottom:1px solid #ccc; padding:8px;'>{$booking->PricePerDay} BDT</td></tr>
                    <tr><th style='text-align:left; border-bottom:1px solid #ccc; padding:8px;'>Total Amount</th><td style='border-bottom:1px solid #ccc; padding:8px;'>{$booking->TotalAmount} BDT</td></tr>
                    <tr><th style='text-align:left; border-bottom:1px solid #ccc; padding:8px;'>Paid Amount</th><td style='border-bottom:1px solid #ccc; padding:8px;'>{$booking->PaidAmount} BDT</td></tr>
                    <tr><th style='text-align:left; border-bottom:1px solid #ccc; padding:8px;'>Due Amount</th><td style='border-bottom:1px solid #ccc; padding:8px;'>{$booking->DueAmount} BDT</td></tr>
                    <tr><th style='text-align:left; border-bottom:1px solid #ccc; padding:8px;'>NID</th><td style='border-bottom:1px solid #ccc; padding:8px;'>{$booking->nid}</td></tr>
                    <tr><th style='text-align:left; border-bottom:1px solid #ccc; padding:8px;'>Status</th><td style='border-bottom:1px solid #ccc; padding:8px;'>Confirmed</td></tr>
                </table>





                <h3 style='color:#2E86C1; margin-bottom:10px;'>Pickup & Drop Location</h3>
                <table style='width:100%; border-collapse: collapse; margin-bottom: 20px;'>
                    <tr><th style='text-align:left; border-bottom:1px solid #ccc; padding:8px;'>Pickup Division</th><td style='border-bottom:1px solid #ccc; padding:8px;'>{$booking->pickup_division_name}</td></tr>
                    <tr><th style='text-align:left; border-bottom:1px solid #ccc; padding:8px;'>Pickup District</th><td style='border-bottom:1px solid #ccc; padding:8px;'>{$booking->pickup_district_name}</td></tr>
                    <tr><th style='text-align:left; border-bottom:1px solid #ccc; padding:8px;'>Pickup Upazila</th><td style='border-bottom:1px solid #ccc; padding:8px;'>{$booking->pickup_upazila_name}</td></tr>
                    <tr><th style='text-align:left; border-bottom:1px solid #ccc; padding:8px;'>Pickup Union</th><td style='border-bottom:1px solid #ccc; padding:8px;'>{$booking->pickup_union_name}</td></tr>
                    <tr><th style='text-align:left; border-bottom:1px solid #ccc; padding:8px;'>Drop Division</th><td style='border-bottom:1px solid #ccc; padding:8px;'>{$booking->drop_division_name}</td></tr>
                    <tr><th style='text-align:left; border-bottom:1px solid #ccc; padding:8px;'>Drop District</th><td style='border-bottom:1px solid #ccc; padding:8px;'>{$booking->drop_district_name}</td></tr>
                    <tr><th style='text-align:left; border-bottom:1px solid #ccc; padding:8px;'>Drop Upazila</th><td style='border-bottom:1px solid #ccc; padding:8px;'>{$booking->drop_upazila_name}</td></tr>
                    <tr><th style='text-align:left; border-bottom:1px solid #ccc; padding:8px;'>Drop Union</th><td style='border-bottom:1px solid #ccc; padding:8px;'>{$booking->drop_union_name}</td></tr>
                </table>
                <p style='text-align:center; margin-top:30px;'>Thank you for choosing Car Rental Portal. Drive safe!</p>
            </div>
            ";

            $subject = "Booking Confirmed - {$booking->BookingNumber}";
            $message = "<h3>Dear {$booking->FullName},</h3>
                        <p>Your booking has been successfully confirmed. Please find your receipt below:</p>
                        {$receipt}";

        // Send email using existing sendMail function
        $userClass = new User();
        $userClass->sendMail($booking->EmailId, $message, $subject);
    }

    echo "<script>alert('Booking Successfully Confirmed and Email Sent');</script>";
    echo "<script type='text/javascript'> document.location = 'confirmed-bookings.php'; </script>";
}

?>

<!doctype html>
<html lang="en" class="no-js">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Car Rental Portal | Booking Details</title>
<link rel="stylesheet" href="css/font-awesome.min.css">
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
<link rel="stylesheet" href="css/style.css">
<style>
.errorWrap { padding: 10px; margin: 0 0 20px 0; background: #fff; border-left: 4px solid #dd3d36; box-shadow: 0 1px 1px rgba(0,0,0,.1);}
.succWrap{ padding: 10px; margin: 0 0 20px 0; background: #fff; border-left: 4px solid #5cb85c; box-shadow: 0 1px 1px rgba(0,0,0,.1);}


@media print {
    /* Hide everything except the booking table */
    body * {
        visibility: hidden;
    }
    #print, #print * {
        visibility: visible;
    }
    #print {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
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
<h2 class="page-title">Booking Details</h2>

<div class="panel panel-default">
<div class="panel-heading">Bookings Info</div>
<div class="panel-body">
<div id="print">
<table border="1" class="display table table-striped table-bordered table-hover" cellspacing="0" width="100%">
<tbody>
<?php 
$bid=intval($_GET['bid']);
$sql = "SELECT u.*, b.BrandName, v.VehiclesTitle, bk.*, v.PricePerDay,
DATEDIFF(bk.ToDate,bk.FromDate)+1 as totalnodays,

-- Pickup
pd.name as pickup_division_name, pt.name as pickup_district_name, pu.name as pickup_upazila_name, puu.name as pickup_union_name,
-- Drop
dd.name as drop_division_name, dt.name as drop_district_name, du.name as drop_upazila_name, duu.name as drop_union_name

FROM tblbooking bk
JOIN tblvehicles v ON v.id = bk.VehicleId
JOIN tblusers u ON u.EmailId = bk.userEmail
JOIN tblbrands b ON v.VehiclesBrand = b.id

LEFT JOIN divisions pd ON pd.id = bk.PickupDivision
LEFT JOIN districts pt ON pt.id = bk.PickupDistrict
LEFT JOIN upazilas pu ON pu.id = bk.PickupUpazila
LEFT JOIN unions puu ON puu.id = bk.PickupUnion

LEFT JOIN divisions dd ON dd.id = bk.DropDivision
LEFT JOIN districts dt ON dt.id = bk.DropDistrict
LEFT JOIN upazilas du ON du.id = bk.DropUpazila
LEFT JOIN unions duu ON duu.id = bk.DropUnion

WHERE bk.id=:bid";

$query = $dbh -> prepare($sql);
$query -> bindParam(':bid',$bid, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);

if($query->rowCount() > 0)
{
foreach($results as $result)
{ ?>
<h3 style="text-align:center; color:red">#<?php echo htmlentities($result->BookingNumber);?> Booking Details </h3>

<tr><th colspan="4" style="text-align:center;color:blue">User Details</th></tr>
<tr>
<th>Booking No.</th><td>#<?php echo htmlentities($result->BookingNumber);?></td>
<th>Name</th><td><?php echo htmlentities($result->FullName);?></td>
</tr>
<tr>
<th>Email Id</th><td><?php echo htmlentities($result->EmailId);?></td>
<th>Contact No</th><td><?php echo htmlentities($result->ContactNo);?></td>
</tr>
<tr>
<th>Address</th><td><?php echo htmlentities($result->Address);?></td>
<th>City</th><td><?php echo htmlentities($result->City);?></td>
</tr>
<tr>
<th>Country</th><td colspan="3"><?php echo htmlentities($result->Country);?></td>
</tr>

<tr><th colspan="4" style="text-align:center;color:blue">Booking Details</th></tr>
<tr>
<th>Vehicle Name</th>
<td><a href="edit-vehicle.php?id=<?php echo htmlentities($result->VehicleId);?>">
<?php echo htmlentities($result->BrandName);?> , <?php echo htmlentities($result->VehiclesTitle);?></a></td>
<th>Booking Date</th>
<td><?php echo htmlentities($result->PostingDate);?></td>
</tr>
<tr>
<th>From Date</th><td><?php echo htmlentities($result->FromDate);?></td>
<th>To Date</th><td><?php echo htmlentities($result->ToDate);?></td>
</tr>
<tr>
<th>Total Days</th><td><?php echo htmlentities($tdays=$result->totalnodays);?></td>
<th>Rent Per Day</th><td><?php echo htmlentities($ppdays=$result->PricePerDay);?></td>
</tr>
<tr>
<th colspan="3" style="text-align:center">Grand Total</th>
<td><?php echo htmlentities($tdays*$ppdays);?></td>
</tr>

<tr><th colspan="4" style="text-align:center;color:blue">Pickup & Drop Location</th></tr>
<tr>
<th>Pickup Division</th><td><?php echo htmlentities($result->pickup_division_name);?></td>
<th>Pickup District</th><td><?php echo htmlentities($result->pickup_district_name);?></td>
</tr>
<tr>
<th>Pickup Upazila (Thana)</th><td><?php echo htmlentities($result->pickup_upazila_name);?></td>
<th>Pickup Union</th><td><?php echo htmlentities($result->pickup_union_name);?></td>
</tr>
<tr>
<th>Drop Division</th><td><?php echo htmlentities($result->drop_division_name);?></td>
<th>Drop District</th><td><?php echo htmlentities($result->drop_district_name);?></td>
</tr>
<tr>
<th>Drop Upazila (Thana)</th><td><?php echo htmlentities($result->drop_upazila_name);?></td>
<th>Drop Union</th><td><?php echo htmlentities($result->drop_union_name);?></td>
</tr>
<tr><th colspan="4" style="text-align:center;color:blue">User Details</th></tr>
<tr>
    <th>Booking No.</th><td>#<?php echo htmlentities($result->BookingNumber);?></td>
    <th>Name</th><td><?php echo htmlentities($result->FullName);?></td>
</tr>
<tr>
    <th>Email Id</th><td><?php echo htmlentities($result->EmailId);?></td>
    <th>Contact No</th><td><?php echo htmlentities($result->ContactNo);?></td>
</tr>
<tr>
    <th>Address</th><td><?php echo htmlentities($result->Address);?></td>
    <th>City</th><td><?php echo htmlentities($result->City);?></td>
</tr>
<tr>
    <th>Country</th><td colspan="3"><?php echo htmlentities($result->Country);?></td>
</tr>
<tr>
    <th>NID</th><td><?php echo htmlentities($result->nid);?></td>
    <th>License</th><td>
<?php
if(!empty($result->LicenseFile)){
    $path = str_replace('admin/', '', $result->LicenseFile); // extra admin remove
    echo '<a href="'.$path.'" target="_blank">View License</a>';
} else {
    echo 'Not Uploaded';
}
?>





    </td>
</tr>


<tr><th colspan="4" style="text-align:center;color:blue">Payment Details</th></tr>
<tr>
<th>Total Amount</th><td><?php echo htmlentities($result->PaidAmount + $result->DueAmount); ?> BDT</td>
<th>Paid Amount</th><td><?php echo htmlentities($result->PaidAmount); ?> BDT</td>
</tr>
<tr>
<th>Due Amount</th><td colspan="3"><?php echo htmlentities($result->DueAmount); ?> BDT</td>
</tr>

<tr>
<th>Booking Status</th>
<td><?php 
if($result->Status==0){ echo htmlentities('Not Confirmed yet');} 
else if ($result->Status==1){ echo htmlentities('Confirmed');} 
else{ echo htmlentities('Cancelled');}
?></td>
<th>Last Update Date</th><td><?php echo htmlentities($result->LastUpdationDate);?></td>
</tr>

<?php if($result->Status==0){ ?>
<tr>
<td style="text-align:center" colspan="4">
<a href="bookig-details.php?aeid=<?php echo htmlentities($result->id);?>" onclick="return confirm('Do you really want to Confirm this booking')" class="btn btn-primary"> Confirm Booking</a> 
<a href="bookig-details.php?eid=<?php echo htmlentities($result->id);?>" onclick="return confirm('Do you really want to Cancel this Booking')" class="btn btn-danger"> Cancel Booking</a>
</td>
</tr>
<?php } } } ?>
</tbody>
</table>

<form method="post">
<input name="Submit2" type="submit" class="txtbox4" value="Print" onClick="return f3();" style="cursor: pointer;" />
</form>

</div>
</div>
</div>
</div>
</div>
</div>
</div>

<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery.dataTables.min.js"></script>
<script src="js/dataTables.bootstrap.min.js"></script>
<script src="js/main.js"></script>
<script language="javascript" type="text/javascript">
function f3()
{
window.print(); 
}
</script>
</body>
</html>
<?php } ?>
