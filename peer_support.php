<?php
include "includes/user-auth-check.php";
include "config.php";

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
    $student_code = trim($_POST["student_code"] ?? "");
    $class_name = trim($_POST["class_name"] ?? "");
    $topic = $_POST["topic"] ?? "";
    $preferred_support = $_POST["preferred_support"] ?? "";
    $content = trim($_POST["content"] ?? "");

    $score = textRisk($content);
    if ($score >= 70) $severity = "Khẩn cấp";
    else if ($score >= 40) $severity = "Cao";
    else if ($score >= 20) $severity = "Trung bình";
    else $severity = "Thấp";

    $status = ($severity == "Cao" || $severity == "Khẩn cấp")
        ? "Chuyển chuyên viên/giáo viên phụ trách"
        : "Chờ ghép hỗ trợ đồng đẳng";

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO peer_support_requests
        (student_code, class_name, topic, preferred_support, content, severity, status)
        VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "sssssss", $student_code, $class_name, $topic, $preferred_support, $content, $severity, $status);

    if (mysqli_stmt_execute($stmt)) {
        $message = "Đã gửi yêu cầu hỗ trợ. Trạng thái gợi ý: " . $status;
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
    <title>Peer Support</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Peer Support</h1>
    <p>Kênh yêu cầu hỗ trợ đồng đẳng. Trường hợp nguy cơ cao sẽ được chuyển cho người lớn phụ trách.</p>

    <?php if ($message != "") echo "<div class='success'>$message</div>"; ?>
    <?php if ($error != "") echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
        <input type="text" name="student_code" placeholder="Mã học sinh / sinh viên" required>
        <input type="text" name="class_name" placeholder="Lớp" required>

        <select name="topic">
            <option>Bị cô lập</option>
            <option>Mâu thuẫn bạn bè</option>
            <option>Áp lực học tập</option>
            <option>Bị trêu chọc/bắt nạt</option>
            <option>Cần người lắng nghe</option>
            <option>Khác</option>
        </select>

        <select name="preferred_support">
            <option>Bạn hỗ trợ cùng khối</option>
            <option>Bạn hỗ trợ cùng sở thích</option>
            <option>Giáo viên chủ nhiệm</option>
            <option>Chuyên viên tâm lý</option>
        </select>

        <textarea name="content" placeholder="Bạn muốn chia sẻ điều gì?" required></textarea>
        <button type="submit">Gửi yêu cầu hỗ trợ</button>
    </form>

    <a href="index.php">Quay lại khảo sát</a>
</div>

</body>
</html>
