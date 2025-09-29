<?php
include('../includes/config.php');
if(isset($_GET['upazila_id'])){
    $upazilla_id = intval($_GET['upazila_id']);
    $stmt = $dbh->prepare("SELECT * FROM unions WHERE upazilla_id=:did");
    $stmt->bindParam(':did',$upazilla_id,PDO::PARAM_INT);
    $stmt->execute();
    echo '<option value="">Select Union</option>';
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        echo "<option value='{$row['id']}'>{$row['name']}</option>";
    }
}
?>
