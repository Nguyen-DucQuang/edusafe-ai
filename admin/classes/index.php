<?php
$page_title = "Lớp học";
$page_heading = "Quản lý lớp học";
include __DIR__ . "/../../includes/admin-layout-start.php";

$current_role = $_SESSION["role"] ?? "admin";
$school_id = intval($_GET["school_id"] ?? 0);

if ($_SERVER["REQUEST_METHOD"] === "POST" && $current_role === "admin" && ($_POST["action"] ?? "") === "delete") {
    $class_id = intval($_POST["class_id"] ?? 0);
    mysqli_query($conn, "DELETE FROM students WHERE class_id = $class_id");
    mysqli_query($conn, "UPDATE admins SET class_id = NULL WHERE class_id = $class_id");
    mysqli_query($conn, "DELETE FROM classes WHERE id = $class_id");
    echo "<div class='success'>Đã xóa lớp học.</div>";
}

$where = $school_id > 0 ? "WHERE c.school_id = $school_id" : "";
$selected_school = $school_id > 0 ? fetch_one($conn, "SELECT * FROM schools WHERE id = $school_id") : null;
$rows = mysqli_query(
    $conn,
    "SELECT c.*, s.name AS school_name, COUNT(DISTINCT a.id) AS account_total, COUNT(DISTINCT st.id) AS student_total
     FROM classes c
     LEFT JOIN schools s ON s.id = c.school_id
     LEFT JOIN admins a ON a.class_id = c.id
     LEFT JOIN students st ON st.class_id = c.id
     $where
     GROUP BY c.id
     ORDER BY c.created_at DESC"
);
?>

<div class="nav-links">
    <a href="create.php<?php echo $school_id > 0 ? '?school_id=' . intval($school_id) : ''; ?>">Tạo lớp học</a>
    <?php if ($school_id > 0) { ?><a href="index.php">Tất cả lớp học</a><?php } ?>
</div>

<?php if ($selected_school) { ?>
    <div class="notice">Đang xem các lớp của trường: <strong><?php echo h($selected_school["name"]); ?></strong></div>
<?php } ?>

<div class="table-wrap">
    <table>
        <tr><th>Lớp</th><th>Trường</th><th>Giáo viên</th><th>Năm học</th><th>Tài khoản</th><th>Học sinh</th><?php if ($current_role === "admin") { ?><th>Thao tác</th><?php } ?></tr>
        <?php while ($row = mysqli_fetch_assoc($rows)) { ?>
            <tr>
                <td><strong><?php echo h($row["name"]); ?></strong></td>
                <td><?php echo h($row["school_name"]); ?></td>
                <td><?php echo h($row["teacher_name"]); ?></td>
                <td><?php echo h($row["school_year"]); ?></td>
                <td><?php echo intval($row["account_total"]); ?> tài khoản<br><a href="../users/index.php">Phân bổ tài khoản</a></td>
                <td><?php echo intval($row["student_total"]); ?> học sinh<br><a href="students.php?id=<?php echo intval($row["id"]); ?>">Xem</a></td>
                <?php if ($current_role === "admin") { ?>
                    <td><form method="POST" onsubmit="return confirm('Xóa lớp học này và học sinh bên dưới?');"><input type="hidden" name="action" value="delete"><input type="hidden" name="class_id" value="<?php echo intval($row["id"]); ?>"><button class="danger-button" type="submit">Xóa</button></form></td>
                <?php } ?>
            </tr>
        <?php } ?>
    </table>
</div>

<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>