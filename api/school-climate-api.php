<?php
require_once __DIR__ . "/../includes/db.php";
header("Content-Type: application/json; charset=utf-8");

$data = [];
$camera_sources = [];
$table_check = mysqli_query($conn, "SHOW TABLES LIKE 'classroom_climate_sessions'");
$camera_table_check = mysqli_query($conn, "SHOW TABLES LIKE 'classroom_camera_sources'");

if ($table_check && mysqli_num_rows($table_check) > 0) {
    $rows = mysqli_query(
        $conn,
        "SELECT class_name, period_label, participation_score, attention_score, isolation_signal,
                conflict_signal, harmony_score, engagement_score, source_type, created_at
         FROM classroom_climate_sessions
         ORDER BY created_at DESC
         LIMIT 20"
    );

    while ($rows && $row = mysqli_fetch_assoc($rows)) {
        $data[] = $row;
    }
}

if ($camera_table_check && mysqli_num_rows($camera_table_check) > 0) {
    $camera_rows = mysqli_query(
        $conn,
        "SELECT class_name, camera_name, source_url, source_type, ai_service_url, status, last_connected_at
         FROM classroom_camera_sources
         WHERE status = 'active'
         ORDER BY created_at DESC
         LIMIT 20"
    );

    while ($camera_rows && $row = mysqli_fetch_assoc($camera_rows)) {
        $camera_sources[] = $row;
    }
}

if (!$data) {
    $data = [
        [
            "class_name" => "Lớp 10A",
            "period_label" => "Tiết 3",
            "participation_score" => 78,
            "attention_score" => 64,
            "isolation_signal" => "Trung bình",
            "conflict_signal" => "Thấp",
            "harmony_score" => 72,
            "engagement_score" => 81,
            "source_type" => "YOLO Pose + OpenCV demo",
            "created_at" => "2026-06-03 09:30:00"
        ]
    ];
}

echo json_encode([
    "privacy" => [
        "face_recognition" => false,
        "identity_storage" => false,
        "temporary_person_ids_only" => true
    ],
    "pipeline" => ["droidcam_or_ip_camera", "opencv_frame", "yolo_pose", "gesture_rules", "classroom_scores", "dashboard"],
    "camera_sources" => $camera_sources,
    "data" => $data
], JSON_UNESCAPED_UNICODE);
?>
