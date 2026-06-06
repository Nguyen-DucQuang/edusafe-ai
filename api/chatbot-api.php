<?php
require_once __DIR__ . "/../includes/functions.php";
require_once __DIR__ . "/../includes/openai.php";

header("Content-Type: application/json; charset=utf-8");

$message = $_POST["message"] ?? "";
echo json_encode(openai_analyze_student_message($message), JSON_UNESCAPED_UNICODE);
?>
