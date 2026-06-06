<?php
include __DIR__ . "/../../includes/auth-check.php";
include __DIR__ . "/../../includes/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: responses.php");
    exit;
}

$id = intval($_POST["id"] ?? 0);
$form_id = intval($_POST["form_id"] ?? 0);

if ($id > 0) {
    mysqli_query($conn, "DELETE FROM alerts WHERE source_type = 'survey' AND source_id = $id");
    mysqli_query($conn, "DELETE FROM risk_assessments WHERE source_type = 'survey' AND source_id = $id");
    $stmt = mysqli_prepare($conn, "DELETE FROM surveys WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}

$redirect = $form_id > 0 ? "responses.php?id=" . $form_id : "responses.php";
header("Location: " . $redirect);
exit;
?>
