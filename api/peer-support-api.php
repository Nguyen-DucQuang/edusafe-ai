<?php
require_once __DIR__ . "/../includes/db.php";
header("Content-Type: application/json; charset=utf-8");
$rows=mysqli_query($conn,"SELECT severity,status,COUNT(*) total FROM peer_support_requests GROUP BY severity,status");
$data=[]; while($r=mysqli_fetch_assoc($rows)) $data[]=$r;
echo json_encode($data, JSON_UNESCAPED_UNICODE);
?>
