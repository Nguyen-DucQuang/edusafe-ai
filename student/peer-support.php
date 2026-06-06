<?php
require_once __DIR__ . "/../includes/user-auth-check.php";
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";
require_once __DIR__ . "/../includes/openai.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_code = trim($_POST["student_code"] ?? "");
    $class_name = trim($_POST["class_name"] ?? "");
    $topic = trim($_POST["topic"] ?? "");
    $preferred_support = trim($_POST["preferred_support"] ?? "");
    $content = trim($_POST["content"] ?? "");
    $assessment = openai_assess_peer_support($content);
    $severity = $assessment["severity"];
    $status = "Đã gửi tới Super Admin";

    $stmt = mysqli_prepare($conn, "INSERT INTO peer_support_requests(student_code, class_name, topic, preferred_support, content, severity, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssssss", $student_code, $class_name, $topic, $preferred_support, $content, $severity, $status);
    mysqli_stmt_execute($stmt);
    $request_id = mysqli_insert_id($conn);

    $base_score = text_risk_score($content);
    if ($severity === "Khẩn cấp") {
        $base_score = max($base_score, 75);
    } elseif ($severity === "Cao") {
        $base_score = max($base_score, 60);
    }
    create_risk_assessment($conn, "peer_support", $request_id, $student_code, $class_name, $topic . ". " . $content, $base_score);
    notify_role_accounts(
        $conn,
        "super_admin",
        "Yêu cầu hỗ trợ mới",
        "Học sinh/tài khoản " . ($student_code ?: "ẩn danh") . " vừa gửi yêu cầu hỗ trợ: " . ($topic ?: "Chưa có chủ đề") . ". Vui lòng kiểm tra mục Hỗ trợ bạn bè.",
        "EduSafe AI"
    );
    $message = "Đã gửi yêu cầu hỗ trợ đến Super Admin.";
}

$page_title = "Hỗ trợ bạn bè";
include __DIR__ . "/../includes/header.php";
?>
<main class="container">
    <h1>Hỗ trợ bạn bè</h1>
    <p>Gửi yêu cầu hỗ trợ đến Super Admin khi bạn cần được lắng nghe.</p>
    <?php if ($message) echo "<div class='success'>" . h($message) . "</div>"; ?>
    <form method="POST">
        <input type="text" name="student_code" placeholder="Mã học sinh" required>
        <input type="text" name="class_name" placeholder="Lớp" required>
        <input type="text" name="topic" placeholder="Vấn đề cần hỗ trợ" required>
        <select name="preferred_support"><option>Super Admin</option><option>Giáo viên chủ nhiệm</option><option>Chuyên viên tâm lý</option></select>
        <textarea name="content" placeholder="Bạn muốn chia sẻ điều gì?" required></textarea>
        <button type="submit">Gửi yêu cầu</button>
    </form>
</main>
<?php include __DIR__ . "/../includes/footer.php"; ?>