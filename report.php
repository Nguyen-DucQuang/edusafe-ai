<?php
include "includes/user-auth-check.php";
include "config.php";
require_once __DIR__ . "/includes/functions.php";

function textRisk($text) {
    $keywords = ["đánh", "đe dọa", "bắt nạt", "cô lập", "chửi", "sợ", "khóc", "tẩy chay", "bạo lực", "xúc phạm"];
    $score = 0;
    $text = mb_strtolower($text ?? "", "UTF-8");

    foreach ($keywords as $word) {
        if (mb_strpos($text, $word) !== false) {
            $score += 10;
        }
    }

    return min($score, 100);
}

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $class_name = trim($_POST["class_name"] ?? "");
    $area = $_POST["area"] ?? "";
    $content = trim($_POST["content"] ?? "");

    $text_risk = textRisk($content);

    if ($text_risk >= 70) $severity = "Khẩn cấp";
    else if ($text_risk >= 40) $severity = "Cao";
    else if ($text_risk >= 20) $severity = "Trung bình";
    else $severity = "Thấp";

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO reports (class_name, area, content, severity)
        VALUES (?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "ssss", $class_name, $area, $content, $severity);

    if (mysqli_stmt_execute($stmt)) {
        create_risk_assessment($conn, "anonymous_report", mysqli_insert_id($conn), "", $class_name, $content, $text_risk);
        $message = "Gửi phản ánh thành công!";
    } else {
        $error = "Lỗi: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phản ánh ẩn danh</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Phản ánh ẩn danh</h1>

    <?php if ($message != "") echo "<div class='success'>$message</div>"; ?>
    <?php if ($error != "") echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
        <input type="text" name="class_name" placeholder="Lớp liên quan" required>

        <select name="area">
            <option>Lớp học</option>
            <option>Hành lang</option>
            <option>Cầu thang</option>
            <option>Nhà vệ sinh</option>
            <option>Sân trường</option>
            <option>Nhà xe</option>
            <option>Khác</option>
        </select>

        <textarea name="content" placeholder="Nội dung phản ánh" required></textarea>

        <button type="submit">Gửi phản ánh</button>
    </form>

    <a href="index.php">Quay lại khảo sát</a>
    <a href="safety_map.php">Đánh dấu khu vực không an toàn</a>
    <a href="peer_support.php">Yêu cầu hỗ trợ đồng đẳng</a>
</div>

</body>
</html>
