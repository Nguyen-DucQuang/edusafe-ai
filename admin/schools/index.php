<?php
$page_title = "Trường học";
$page_heading = "Quản lý danh sách trường học";
include __DIR__ . "/../../includes/admin-layout-start.php";

$current_role = $_SESSION["role"] ?? "admin";
if ($_SERVER["REQUEST_METHOD"] === "POST" && $current_role === "admin" && ($_POST["action"] ?? "") === "delete") {
    $school_id = intval($_POST["school_id"] ?? 0);
    mysqli_query($conn, "DELETE st FROM students st JOIN classes c ON c.id = st.class_id WHERE c.school_id = $school_id");
    mysqli_query($conn, "UPDATE admins SET school_id = NULL, class_id = NULL WHERE school_id = $school_id");
    mysqli_query($conn, "DELETE FROM classes WHERE school_id = $school_id");
    mysqli_query($conn, "DELETE FROM schools WHERE id = $school_id");
    echo "<div class='success'>Đã xóa trường học và dữ liệu lớp/học sinh bên dưới.</div>";
}

$rows = mysqli_query(
    $conn,
    "SELECT s.*, COUNT(DISTINCT c.id) AS class_total, COUNT(DISTINCT a.id) AS account_total, COUNT(DISTINCT st.id) AS student_total
     FROM schools s
     LEFT JOIN classes c ON c.school_id = s.id
     LEFT JOIN students st ON st.class_id = c.id
     LEFT JOIN admins a ON a.school_id = s.id
     GROUP BY s.id
     ORDER BY s.created_at DESC"
);
?>

<a class="button-link" href="create.php"><span class="material-symbols-outlined button-icon">add</span>Thêm trường học</a>

<div class="table-wrap">
    <table>
        <tr><th>Tên trường</th><th>Địa chỉ</th><th>Liên hệ</th><th>Lớp/Tài khoản</th><th>Học sinh</th><th>Thao tác</th></tr>
        <?php while ($row = mysqli_fetch_assoc($rows)) { ?>
            <tr>
                <td><strong><?php echo h($row["name"]); ?></strong></td>
                <td><?php echo h($row["address"]); ?></td>
                <td><?php echo h($row["contact_email"]); ?><br><small><?php echo h($row["contact_phone"]); ?></small></td>
                <td><strong><?php echo intval($row["class_total"]); ?></strong> lớp<br><small><?php echo intval($row["account_total"]); ?> tài khoản đã gắn</small></td>
                <td><?php echo intval($row["student_total"]); ?></td>
                <td>
                    <div class="row-actions">
                        <a class="action-button edit-action" href="edit.php?id=<?php echo intval($row["id"]); ?>">Sửa</a>
                        <a class="action-button" href="../classes/index.php?school_id=<?php echo intval($row["id"]); ?>">Xem lớp</a>
                        <a class="action-button" href="../classes/create.php?school_id=<?php echo intval($row["id"]); ?>">Tạo lớp</a>
                        <?php if ($current_role === "admin") { ?>
                            <form method="POST" onsubmit="return confirm('Xóa trường học này cùng lớp và học sinh bên dưới?');"><input type="hidden" name="action" value="delete"><input type="hidden" name="school_id" value="<?php echo intval($row["id"]); ?>"><button class="action-button delete-action" type="submit">Xóa</button></form>
                        <?php } ?>
                    </div>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>

<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>