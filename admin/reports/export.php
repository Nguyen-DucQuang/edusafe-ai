<?php
include __DIR__ . "/../../includes/auth-check.php";
include __DIR__ . "/../../includes/db.php";
mysqli_query($conn, "ALTER TABLE surveys ADD COLUMN IF NOT EXISTS submitted_by VARCHAR(80) NULL AFTER form_id");
header("Content-Type: text/csv; charset=utf-8");
header("Content-Disposition: attachment; filename=edusafe-surveys.csv");
echo "\xEF\xBB\xBF";
$out=fopen("php://output","w");
fputcsv($out,["id","form_id","submitted_by","student_code","class_name","safety_score","stress_score","risk_score","risk_level","created_at"]);
$rows=mysqli_query($conn,"SELECT id,form_id,submitted_by,student_code,class_name,safety_score,stress_score,risk_score,risk_level,created_at FROM surveys ORDER BY created_at DESC");
while($r=mysqli_fetch_assoc($rows)) fputcsv($out,$r);
fclose($out);
exit;
?>
