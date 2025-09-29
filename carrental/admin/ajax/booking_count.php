



 <?php
if(session_status() === PHP_SESSION_NONE) session_start();

header('Content-Type: application/json');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

/*if(empty($_SESSION['admin_id'])) 
	{ 
		echo json_encode(['count' => 0]);
		exit; 
	}*/

	include __DIR__.'/../includes/config.php';

	

	$row = $dbh->query("SELECT COUNT(*) AS c FROM tblbooking WHERE Status = 0")->fetch(PDO::FETCH_ASSOC);

	echo json_encode(['count' => (int)($row['c'] ?? 0 )]);




?>