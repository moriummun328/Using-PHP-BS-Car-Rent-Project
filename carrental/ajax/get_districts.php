<?php
include('../includes/config.php');
if(isset($_GET['division_id'])){
    $division_id = intval($_GET['division_id']);
    $stmt = $dbh->prepare("SELECT * FROM districts WHERE division_id=:did");
    $stmt->bindParam(':did',$division_id,PDO::PARAM_INT);
    $stmt->execute();
    echo '<option value="">Select District</option>';
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        echo "<option value='{$row['id']}'>{$row['name']}</option>";
    }
}
?>
