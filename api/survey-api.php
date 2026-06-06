<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";
header("Content-Type: application/json; charset=utf-8");
echo json_encode(fetch_one($conn, "SELECT COUNT(*) total, ROUND(AVG(risk_score),1) risk_avg FROM surveys"), JSON_UNESCAPED_UNICODE);
?>
