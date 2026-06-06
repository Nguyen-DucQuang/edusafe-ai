<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";
header("Content-Type: application/json; charset=utf-8");

$summary = [
    "low" => intval(fetch_one($conn, "SELECT COUNT(*) total FROM risk_assessments WHERE risk_score < 40")["total"] ?? 0),
    "medium" => intval(fetch_one($conn, "SELECT COUNT(*) total FROM risk_assessments WHERE risk_score BETWEEN 40 AND 70")["total"] ?? 0),
    "high" => intval(fetch_one($conn, "SELECT COUNT(*) total FROM risk_assessments WHERE risk_score > 70")["total"] ?? 0),
    "pending_verification" => intval(fetch_one($conn, "SELECT COUNT(*) total FROM alerts WHERE status IN ('Cho xac minh','Dang xu ly','Can thiep khan cap')")["total"] ?? 0),
];

echo json_encode($summary, JSON_UNESCAPED_UNICODE);
?>
