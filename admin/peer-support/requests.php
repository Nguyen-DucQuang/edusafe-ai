<?php
$page_title = "Yêu cầu hỗ trợ";
$page_heading = "Danh sách yêu cầu hỗ trợ";
include __DIR__ . "/../../includes/admin-layout-start.php";

mysqli_query($conn, "ALTER TABLE peer_support_requests ADD COLUMN IF NOT EXISTS assigned_to VARCHAR(80) NULL AFTER status");
mysqli_query($conn, "ALTER TABLE peer_support_requests ADD COLUMN IF NOT EXISTS assigned_mentor_id INT NULL AFTER assigned_to");
mysqli_query($conn, "ALTER TABLE peer_support_requests ADD COLUMN IF NOT EXISTS priority VARCHAR(30) DEFAULT 'Bình thường' AFTER assigned_mentor_id");
mysqli_query($conn, "ALTER TABLE peer_support_requests ADD COLUMN IF NOT EXISTS admin_note TEXT NULL AFTER priority");
mysqli_query($conn, "ALTER TABLE peer_support_requests ADD COLUMN IF NOT EXISTS assigned_by VARCHAR(80) NULL AFTER admin_note");

$current_role = $_SESSION["role"] ?? "admin";
$current_user = $_SESSION["admin"] ?? "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "create";
    if ($current_role === "admin" && $action === "delete") {
        $id = intval($_POST["id"] ?? 0);
        mysqli_query($conn, "DELETE FROM alerts WHERE source_type = 'peer_support' AND source_id = $id");
        mysqli_query($conn, "DELETE FROM risk_assessments WHERE source_type = 'peer_support' AND source_id = $id");
        mysqli_query($conn, "DELETE FROM peer_support_requests WHERE id = $id");
        $message = "Đã xóa yêu cầu hỗ trợ.";
    } elseif ($current_role === "admin" && $action === "delete_all") {
        mysqli_query($conn, "DELETE FROM alerts WHERE source_type = 'peer_support'");
        mysqli_query($conn, "DELETE FROM risk_assessments WHERE source_type = 'peer_support'");
        mysqli_query($conn, "DELETE FROM peer_support_requests");
        $message = "Đã xóa toàn bộ yêu cầu hỗ trợ.";
    } elseif ($current_role !== "student") {
        $student_code = trim($_POST["student_code"] ?? "");
        $class_name = trim($_POST["class_name"] ?? "");
        $topic = trim($_POST["topic"] ?? "");
        $assigned_to = trim($_POST["assigned_to"] ?? "");
        $assigned_mentor_id = intval($_POST["assigned_mentor_id"] ?? 0);
        $priority = $_POST["priority"] ?? "Bình thường";
        $admin_note = trim($_POST["admin_note"] ?? "");
        $preferred_support = "Super Admin";
        $severity = $priority === "Cao" ? "Cao" : "Trung bình";
        $status = "Đã gửi tới Super Admin";

        if ($student_code !== "" && $assigned_to !== "") {
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO peer_support_requests(student_code, class_name, topic, preferred_support, content, severity, status, assigned_to, assigned_mentor_id, priority, admin_note, assigned_by)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            mysqli_stmt_bind_param($stmt, "ssssssssisss", $student_code, $class_name, $topic, $preferred_support, $admin_note, $severity, $status, $assigned_to, $assigned_mentor_id, $priority, $admin_note, $current_user);
            mysqli_stmt_execute($stmt);
            notify_role_accounts($conn, "super_admin", "Yêu cầu hỗ trợ được phân công", "Bạn vừa được phân công yêu cầu hỗ trợ cho " . $student_code . ".", "EduSafe AI");
            $message = "Đã gửi yêu cầu hỗ trợ tới Super Admin.";
        } else {
            $message = "Vui lòng nhập người cần hỗ trợ và Super Admin nhận yêu cầu.";
        }
    }
}

$receivers = mysqli_query($conn, "SELECT username, full_name FROM admins WHERE role = 'super_admin' ORDER BY username");
$mentors = mysqli_query($conn, "SELECT id, full_name, class_name FROM peer_mentors ORDER BY full_name");
$safe_user = mysqli_real_escape_string($conn, $current_user);
$where = $current_role === "super_admin" ? "WHERE p.assigned_to = '$safe_user' OR p.assigned_to IS NULL OR p.assigned_to = ''" : "";
$rows = mysqli_query(
    $conn,
    "SELECT p.*, m.full_name mentor_name
     FROM peer_support_requests p
     LEFT JOIN peer_mentors m ON m.id = p.assigned_mentor_id
     $where
     ORDER BY CASE p.priority WHEN 'Cao' THEN 1 WHEN 'Bình thường' THEN 2 ELSE 3 END, p.created_at DESC"
);
?>

<?php if ($message) echo "<div class='success'>" . h($message) . "</div>"; ?>

<?php if ($current_role !== "student") { ?>
    <form method="POST" class="quick-form two-col">
        <input type="hidden" name="action" value="create">
        <input name="student_code" placeholder="Mã học sinh cần hỗ trợ" required>
        <input name="class_name" placeholder="Lớp">
        <input name="topic" placeholder="Vấn đề cần hỗ trợ" required>
        <select name="assigned_to" required>
            <option value="">Chọn Super Admin nhận yêu cầu</option>
            <?php while ($receiver = mysqli_fetch_assoc($receivers)) { ?>
                <option value="<?php echo h($receiver["username"]); ?>"><?php echo h($receiver["username"] . (($receiver["full_name"] ?? "") !== "" ? " - " . $receiver["full_name"] : "")); ?></option>
            <?php } ?>
        </select>
        <select name="assigned_mentor_id">
            <option value="0">Chọn Mentor Hỗ Trợ</option>
            <?php while ($mentor = mysqli_fetch_assoc($mentors)) { ?>
                <option value="<?php echo intval($mentor["id"]); ?>"><?php echo h($mentor["full_name"] . " - " . $mentor["class_name"]); ?></option>
            <?php } ?>
        </select>
        <select name="priority">
            <option>Bình thường</option>
            <option>Cao</option>
        </select>
        <textarea name="admin_note" placeholder="Nội dung thông báo / hướng dẫn hỗ trợ"></textarea>
        <button type="submit">Gửi yêu cầu hỗ trợ</button>
    </form>
<?php } ?>

<?php if ($current_role === "admin") { ?>
    <form method="POST" onsubmit="return confirm('Xóa toàn bộ yêu cầu hỗ trợ?');">
        <input type="hidden" name="action" value="delete_all">
        <button class="danger-button" type="submit">Xóa tất cả yêu cầu hỗ trợ</button>
    </form>
<?php } ?>

<div class="table-wrap">
    <table>
        <tr>
            <th>Người cần hỗ trợ</th>
            <th>Lớp</th>
            <th>Vấn đề</th>
            <th>Super Admin nhận</th>
            <th>Mentor Hỗ Trợ</th>
            <th>Độ ưu tiên</th>
            <th>Thông báo</th>
            <th>Trạng thái</th>
            <th>Thời gian</th>
            <?php if ($current_role === "admin") { ?><th>Thao tác</th><?php } ?>
        </tr>
        <?php while ($r = mysqli_fetch_assoc($rows)) { ?>
            <tr>
                <td><?php echo h($r["student_code"]); ?></td>
                <td><?php echo h($r["class_name"]); ?></td>
                <td><?php echo h($r["topic"]); ?></td>
                <td><?php echo h($r["assigned_to"] ?: "Chưa giao"); ?></td>
                <td><?php echo h($r["mentor_name"] ?: "Chưa chỉ định"); ?></td>
                <td><?php echo h($r["priority"] ?: "Bình thường"); ?></td>
                <td><?php echo h($r["admin_note"] ?: $r["content"]); ?></td>
                <td><?php echo h($r["status"]); ?></td>
                <td><?php echo h($r["created_at"]); ?></td>
                <?php if ($current_role === "admin") { ?>
                    <td>
                        <form method="POST" onsubmit="return confirm('Xóa yêu cầu hỗ trợ này?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo intval($r["id"]); ?>">
                            <button class="danger-button" type="submit">Xóa</button>
                        </form>
                    </td>
                <?php } ?>
            </tr>
        <?php } ?>
    </table>
</div>

<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>