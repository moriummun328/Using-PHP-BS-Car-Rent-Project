<?php
include('../includes/config.php');
if(isset($_GET['district_id'])){
    $district_id = intval($_GET['district_id']);
    $stmt = $dbh->prepare("SELECT * FROM upazilas WHERE district_id =:did");
    $stmt->bindParam(':did',$district_id,PDO::PARAM_INT);
    $stmt->execute();
    echo '<option value="">Select Thana</option>';
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        echo "<option value='{$row['id']}'>{$row['name']}</option>";
    }
}
?>
