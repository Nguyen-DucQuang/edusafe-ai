<?php
$token = $_GET["token"] ?? "";
header("Location: student/survey.php?token=" . urlencode($token));
exit;
?>
