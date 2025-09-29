

 <?php
if(session_status() === PHP_SESSION_NONE) session_start();

header('Content-Type: application/json');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

	include __DIR__.'/../includes/config.php';

	

	$row = $dbh->query("SELECT COUNT(*) AS c FROM tblusers ")->fetch(PDO::FETCH_ASSOC);

	echo json_encode(['count' => (int)($row['c'] ?? 0 )]);

?>