<?php
session_start();
include('includes/config.php');

if (strlen($_SESSION['alogin']) == 0) {   
    header('location:index.php');
    exit;
}

$type  = $_GET['type']  ?? 'daily';
$date  = $_GET['date']  ?? date('Y-m-d');
$month = $_GET['month'] ?? date('Y-m');

// Fetch Report Data
function getReportData($dbh, $type, $date, $month) {
    if ($type == 'daily') {
        $sql = "SELECT DATE(PostingDate) as day, 
                       SUM(PaidAmount) as paid, 
                       SUM(DueAmount) as due, 
                       COUNT(id) as total_bookings
                FROM tblbooking
                WHERE DATE(PostingDate) = :date
                GROUP BY DATE(PostingDate)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':date', $date, PDO::PARAM_STR);
    } else {
        $sql = "SELECT DATE_FORMAT(PostingDate,'%Y-%m-%d') as day, 
                       SUM(PaidAmount) as paid, 
                       SUM(DueAmount) as due, 
                       COUNT(id) as total_bookings
                FROM tblbooking
                WHERE DATE_FORMAT(PostingDate,'%Y-%m') = :month
                GROUP BY DATE_FORMAT(PostingDate,'%Y-%m-%d')";
        $query = $dbh->prepare($sql);
        $query->bindParam(':month', $month, PDO::PARAM_STR);
    }
    $query->execute();
    return $query->fetchAll(PDO::FETCH_OBJ);
}

$reportData = getReportData($dbh, $type, $date, $month);

// Chart data prepare
$labels = [];
$paidData = [];
$dueData = [];
$totalData = [];
foreach ($reportData as $row) {
    $labels[]    = $row->day;
    $paidData[]  = $row->paid;
    $dueData[]   = $row->due;
    $totalData[] = $row->paid + $row->due;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Car Rental Portal | Booking Report</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/style.css">

<style>
/* --- Print mode: শুধু টেবিল আসবে --- */
@media print {
    body * {
        visibility: hidden;
    }
    .print-area, .print-area * {
        visibility: visible;
    }
    .print-area {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
    }
    button, form, .report-chart {
        display: none !important;
    }
}
</style>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<?php include('includes/header.php'); ?>
<div class="ts-main-content">
<?php include('includes/leftbar.php'); ?>
<div class="content-wrapper">
<div class="container-fluid">

    <h2 class="page-title">Booking Report</h2>

    <!-- Filter Form -->
    <form method="get" class="form-inline mb-3">
        <label>Report Type:&nbsp;</label>
        <select name="type" class="form-control" onchange="this.form.submit()">
            <option value="daily"   <?= $type=='daily' ? 'selected' : '' ?>>Daily</option>
            <option value="monthly" <?= $type=='monthly' ? 'selected' : '' ?>>Monthly</option>
        </select>
        <?php if ($type=='daily') { ?>
            <input type="date" name="date" value="<?= $date ?>" class="form-control" onchange="this.form.submit()">
        <?php } else { ?>
            <input type="month" name="month" value="<?= $month ?>" class="form-control" onchange="this.form.submit()">
        <?php } ?>
    </form>

    <div class="row">
        <!-- Report Table -->
        <div class="col-md-7 print-area">
            <table class="table table-bordered table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th>Date</th>
                        <th>Paid Amount (৳)</th>
                        <th>Due Amount (৳)</th>
                        <th>Total Amount (৳)</th>
                        <th>Total Bookings</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($reportData) { 
                    foreach($reportData as $row) { ?>
                    <tr>
                        <td><?= htmlentities($row->day) ?></td>
                        <td><?= number_format($row->paid, 2) ?></td>
                        <td><?= number_format($row->due, 2) ?></td>
                        <td><?= number_format($row->paid + $row->due, 2) ?></td>
                        <td><?= htmlentities($row->total_bookings) ?></td>
                    </tr>
                <?php } } else { ?>
                    <tr>
                        <td colspan="5" class="text-center text-danger">No records found</td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
            <button onclick="window.print()" class="btn btn-success mb-3">Print Report</button>
        </div>

        <!-- Report Chart -->
        <div class="col-md-5 report-chart">
            <canvas id="bookingChart"></canvas>
        </div>
    </div>

</div>
</div>
</div>

<script>
// Initialize Chart
const ctx = document.getElementById('bookingChart').getContext('2d');
const bookingChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [
            {
                label: 'Paid Amount',
                data: <?= json_encode($paidData) ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderColor: 'rgba(54, 162, 235,1)',
                borderWidth: 1
            },
            {
                label: 'Due Amount',
                data: <?= json_encode($dueData) ?>,
                backgroundColor: 'rgba(255, 99, 132, 0.7)',
                borderColor: 'rgba(255, 99, 132,1)',
                borderWidth: 1
            },
            {
                label: 'Total Amount',
                type:'line',
                data: <?= json_encode($totalData) ?>,
                borderColor: 'rgba(0, 200, 83,1)',
                borderWidth: 2,
                fill:false,
                tension:0.2
            }
        ]
    },
    options: {
        responsive:true,
        plugins:{
            legend:{ position:'top' },
            tooltip:{ mode:'index', intersect:false }
        },
        scales:{
            y:{ beginAtZero:true, title:{display:true,text:'Amount (৳)'} },
            x:{ title:{display:true,text:'Date'} }
        }
    }
});
</script>

</body>
</html>
