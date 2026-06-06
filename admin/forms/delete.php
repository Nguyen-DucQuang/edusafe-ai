<?php
include __DIR__ . "/../../includes/auth-check.php";
include __DIR__ . "/../../includes/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = intval($_POST["id"] ?? 0);

if ($id > 0) {
    $survey_ids = [];
    $survey_rows = mysqli_query($conn, "SELECT id FROM surveys WHERE form_id = $id");
    while ($survey_rows && ($survey = mysqli_fetch_assoc($survey_rows))) {
        $survey_ids[] = intval($survey["id"]);
    }
    if ($survey_ids) {
        $ids = implode(",", $survey_ids);
        mysqli_query($conn, "DELETE FROM alerts WHERE source_type = 'survey' AND source_id IN ($ids)");
        mysqli_query($conn, "DELETE FROM risk_assessments WHERE source_type = 'survey' AND source_id IN ($ids)");
    }
    $stmt = mysqli_prepare($conn, "DELETE FROM surveys WHERE form_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $stmt = mysqli_prepare($conn, "DELETE FROM survey_forms WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}

header("Location: index.php");
exit;
?>
