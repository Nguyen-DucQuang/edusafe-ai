<?php
$page_title = "Chỉnh sửa form - EduSafe AI";
$page_heading = "Chỉnh sửa form khảo sát";
include __DIR__ . "/../../includes/admin-layout-start.php";

$id = intval($_GET["id"] ?? 0);
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $target_group = trim($_POST["target_group"] ?? "");
    $status = $_POST["status"] ?? "active";
    $feedback = trim($_POST["admin_feedback"] ?? "");
    $stmt = mysqli_prepare($conn, "UPDATE survey_forms SET title=?, description=?, target_group=?, status=?, admin_feedback=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sssssi", $title, $description, $target_group, $status, $feedback, $id);
    mysqli_stmt_execute($stmt);
    echo "<div class='success'>Đã cập nhật form.</div>";
}
$form = fetch_one($conn, "SELECT * FROM survey_forms WHERE id = $id");
?>
<form method="POST" class="quick-form two-col">
    <input type="text" name="title" value="<?php echo h($form["title"] ?? ""); ?>" required>
    <input type="text" name="target_group" value="<?php echo h($form["target_group"] ?? ""); ?>">
    <select name="status">
        <option value="active" <?php if (($form["status"] ?? "") == "active") echo "selected"; ?>>Đang mở</option>
        <option value="closed" <?php if (($form["status"] ?? "") == "closed") echo "selected"; ?>>Đã đóng</option>
    </select>
    <textarea name="description"><?php echo h($form["description"] ?? ""); ?></textarea>
    <textarea name="admin_feedback" placeholder="Phản hồi/hướng xử lý của Admin"><?php echo h($form["admin_feedback"] ?? ""); ?></textarea>
    <button type="submit">Lưu thay đổi</button>
</form>
<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
