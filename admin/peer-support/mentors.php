<?php
$page_title = "Mentor Hỗ Trợ";
$page_heading = "Mentor Hỗ Trợ";
include __DIR__ . "/../../includes/admin-layout-start.php";

mysqli_query($conn, "ALTER TABLE peer_support_requests ADD COLUMN IF NOT EXISTS assigned_to VARCHAR(80) NULL AFTER status");
mysqli_query($conn, "ALTER TABLE peer_support_requests ADD COLUMN IF NOT EXISTS assigned_mentor_id INT NULL AFTER assigned_to");

$current_role = $_SESSION["role"] ?? "admin";
$current_user = $_SESSION["admin"] ?? "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && $current_role === "admin" && ($_POST["action"] ?? "") === "delete") {
    $id = intval($_POST["id"] ?? 0);
    mysqli_query($conn, "UPDATE peer_support_requests SET assigned_mentor_id = NULL WHERE assigned_mentor_id = $id");
    mysqli_query($conn, "DELETE FROM peer_mentors WHERE id = $id");
    echo "<div class='success'>Đã xóa Mentor Hỗ Trợ.</div>";
} elseif ($current_role !== "student" && $_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = mysqli_prepare($conn, "INSERT INTO peer_mentors(student_code, full_name, class_name, strengths, status) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssss", $_POST["student_code"], $_POST["full_name"], $_POST["class_name"], $_POST["strengths"], $_POST["status"]);
    mysqli_stmt_execute($stmt);
    echo "<div class='success'>Đã thêm Mentor Hỗ Trợ.</div>";
}

if ($current_role === "student") {
    $safe_user = mysqli_real_escape_string($conn, $current_user);
    $rows = mysqli_query(
        $conn,
        "SELECT p.topic, p.priority, p.admin_note, p.created_at, m.*
         FROM peer_support_requests p
         LEFT JOIN peer_mentors m ON m.id = p.assigned_mentor_id
         WHERE p.assigned_to = '$safe_user'
         ORDER BY p.created_at DESC"
    );
} else {
    $rows = mysqli_query($conn, "SELECT * FROM peer_mentors ORDER BY created_at DESC");
}
?>

<?php if ($current_role !== "student") { ?>
    <form method="POST" class="quick-form two-col">
        <input name="student_code" placeholder="Mã mentor">
        <input name="full_name" placeholder="Họ tên Mentor Hỗ Trợ" required>
        <input name="class_name" placeholder="Lớp">
        <input name="strengths" placeholder="Thế mạnh hỗ trợ">
        <select name="status">
            <option>Sẵn sàng</option>
            <option>Tạm dừng</option>
        </select>
        <button>Thêm Mentor Hỗ Trợ</button>
    </form>
<?php } ?>

<div class="table-wrap">
    <table>
        <?php if ($current_role === "student") { ?>
            <tr><th>Yêu cầu</th><th>Độ ưu tiên</th><th>Mentor Hỗ Trợ</th><th>Lớp mentor</th><th>Thế mạnh</th><th>Thông báo</th><th>Thời gian</th></tr>
            <?php while ($r = mysqli_fetch_assoc($rows)) { ?>
                <tr><td><?php echo h($r["topic"]); ?></td><td><?php echo h($r["priority"]); ?></td><td><?php echo h($r["full_name"] ?: "Chưa chỉ định"); ?></td><td><?php echo h($r["class_name"]); ?></td><td><?php echo h($r["strengths"]); ?></td><td><?php echo h($r["admin_note"]); ?></td><td><?php echo h($r["created_at"]); ?></td></tr>
            <?php } ?>
        <?php } else { ?>
            <tr><th>Mã</th><th>Họ tên</th><th>Lớp</th><th>Thế mạnh</th><th>Trạng thái</th><?php if ($current_role === "admin") { ?><th>Thao tác</th><?php } ?></tr>
            <?php while ($r = mysqli_fetch_assoc($rows)) { ?>
                <tr>
                    <td><?php echo h($r["student_code"]); ?></td><td><?php echo h($r["full_name"]); ?></td><td><?php echo h($r["class_name"]); ?></td><td><?php echo h($r["strengths"]); ?></td><td><?php echo h($r["status"]); ?></td>
                    <?php if ($current_role === "admin") { ?>
                        <td><form method="POST" onsubmit="return confirm('Xóa Mentor Hỗ Trợ này?');"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?php echo intval($r["id"]); ?>"><button class="danger-button" type="submit">Xóa</button></form></td>
                    <?php } ?>
                </tr>
            <?php } ?>
        <?php } ?>
    </table>
</div>

<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>