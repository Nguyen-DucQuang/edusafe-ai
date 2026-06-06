<?php
require_once __DIR__ . "/../includes/db.php";
header("Content-Type: application/json; charset=utf-8");
$rows=mysqli_query($conn,"SELECT area, COUNT(*) total FROM area_marks GROUP BY area ORDER BY total DESC");
$data=[]; while($r=mysqli_fetch_assoc($rows)) $data[]=$r;
echo json_encode($data, JSON_UNESCAPED_UNICODE);
?>
