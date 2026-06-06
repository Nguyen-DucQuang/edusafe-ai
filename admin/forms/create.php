<?php
$page_title = "Tạo form khảo sát - EduSafe AI";
$page_heading = "Tạo form khảo sát cảm xúc";
include __DIR__ . "/../../includes/admin-layout-start.php";

$message = "";
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $target_group = trim($_POST["target_group"] ?? "");
    $token = bin2hex(random_bytes(16));
    if ($title == "") {
        $error = "Vui lòng nhập tên form.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO survey_forms(title, description, target_group, public_token, status, created_by) VALUES (?, ?, ?, ?, 'active', ?)");
        mysqli_stmt_bind_param($stmt, "sssss", $title, $description, $target_group, $token, $_SESSION["admin"]);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: share.php?id=" . mysqli_insert_id($conn));
            exit;
        }
        $error = mysqli_error($conn);
    }
}
?>
<?php if ($error) echo "<div class='error'>" . h($error) . "</div>"; ?>
<form method="POST" class="quick-form two-col">
    <input type="text" name="title" placeholder="Tên form khảo sát" required>
    <input type="text" name="target_group" placeholder="Lớp/Nhóm áp dụng">
    <textarea name="description" placeholder="Mô tả form">Khảo sát ngắn về cảm xúc, an toàn, tôn trọng, căng thẳng và nhu cầu hỗ trợ.</textarea>
    <button type="submit">Tạo form và sinh link</button>
</form>
<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
