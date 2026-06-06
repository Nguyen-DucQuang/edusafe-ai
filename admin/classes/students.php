<?php
$page_title = "Danh sách học sinh";
$page_heading = "Học sinh theo lớp";
include __DIR__ . "/../../includes/admin-layout-start.php";

$class_id = intval($_GET["id"] ?? 0);
$current_role = $_SESSION["role"] ?? "admin";

if ($_SERVER["REQUEST_METHOD"] === "POST" && $current_role === "admin" && ($_POST["action"] ?? "") === "delete") {
    $student_id = intval($_POST["student_id"] ?? 0);
    mysqli_query($conn, "DELETE FROM students WHERE id = $student_id AND class_id = $class_id");
    echo "<div class='success'>Đã xóa học sinh.</div>";
} elseif ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = mysqli_prepare($conn, "INSERT INTO students(class_id, student_code, full_name, gender) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "isss", $class_id, $_POST["student_code"], $_POST["full_name"], $_POST["gender"]);
    mysqli_stmt_execute($stmt);
    echo "<div class='success'>Đã thêm học sinh.</div>";
}

$class = fetch_one($conn, "SELECT * FROM classes WHERE id = $class_id");
$rows = mysqli_query($conn, "SELECT * FROM students WHERE class_id = $class_id ORDER BY full_name");
?>
<h3><?php echo h($class["name"] ?? "Lớp"); ?></h3>
<form method="POST" class="quick-form two-col">
    <input name="student_code" placeholder="Mã học sinh">
    <input name="full_name" placeholder="Họ tên" required>
    <select name="gender"><option>Nam</option><option>Nữ</option><option>Khác</option></select>
    <button>Thêm học sinh</button>
</form>
<div class="table-wrap">
    <table>
        <tr><th>Mã</th><th>Họ tên</th><th>Giới tính</th><th>Trạng thái</th><?php if ($current_role === "admin") { ?><th>Thao tác</th><?php } ?></tr>
        <?php while ($row = mysqli_fetch_assoc($rows)) { ?>
            <tr>
                <td><?php echo h($row["student_code"]); ?></td>
                <td><?php echo h($row["full_name"]); ?></td>
                <td><?php echo h($row["gender"]); ?></td>
                <td><?php echo h($row["status"]); ?></td>
                <?php if ($current_role === "admin") { ?>
                    <td><form method="POST" onsubmit="return confirm('Xóa học sinh này?');"><input type="hidden" name="action" value="delete"><input type="hidden" name="student_id" value="<?php echo intval($row["id"]); ?>"><button class="danger-button" type="submit">Xóa</button></form></td>
                <?php } ?>
            </tr>
        <?php } ?>
    </table>
</div>
<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>