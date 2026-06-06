<?php
$page_title = "Thông báo";
$page_heading = "Soạn thông báo tài khoản";
include __DIR__ . "/../../includes/admin-layout-start.php";

global $conn;

if (($_SESSION["role"] ?? "") !== "admin") {
    echo "<div class='error'>Bạn không có quyền gửi thông báo.</div>";
    include __DIR__ . "/../../includes/admin-layout-end.php";
    exit;
}

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (($_POST["action"] ?? "") === "delete" && ($_SESSION["role"] ?? "") === "admin") {
        $notification_id = intval($_POST["notification_id"] ?? 0);
        $stmt = mysqli_prepare($conn, "DELETE FROM account_notifications WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $notification_id);
        mysqli_stmt_execute($stmt);
        $message = "Đã xóa thông báo.";
    } elseif (($_POST["action"] ?? "") === "process_reset" && ($_SESSION["role"] ?? "") === "admin") {
        $request_id = intval($_POST["request_id"] ?? 0);
        $request = fetch_one($conn, "SELECT * FROM password_reset_requests WHERE id = $request_id LIMIT 1");

        if (!$request) {
            $error = "Không tìm thấy yêu cầu đổi mật khẩu.";
        } elseif (($request["status"] ?? "") !== "pending") {
            $error = "Yêu cầu này đã được xử lý.";
        } else {
            $account = find_admin_account($conn, $request["username"], $request["email"]);
            if (!$account) {
                $error = "Không tìm thấy tài khoản khớp với yêu cầu này.";
            } else {
                $temp_password = generate_temp_password(10);
                $hashed_password = md5($temp_password);
                $account_id = intval($account["id"]);

                $stmt = mysqli_prepare($conn, "UPDATE admins SET password = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "si", $hashed_password, $account_id);

                if (mysqli_stmt_execute($stmt)) {
                    $mail_sent = send_password_reset_email($request["email"], $request["username"], $temp_password);
                    $status = "sent";
                    $note = $mail_sent
                        ? "Đã gửi mật khẩu tạm qua email."
                        : "Đã đổi mật khẩu nhưng không gửi được mail, vui lòng kiểm tra cấu hình mail.";

                    $update = mysqli_prepare(
                        $conn,
                        "UPDATE password_reset_requests SET status = ?, processed_at = NOW(), processed_by = ?, note = ? WHERE id = ?"
                    );
                    $processed_by = $_SESSION["admin"] ?? "admin";
                    mysqli_stmt_bind_param($update, "sssi", $status, $processed_by, $note, $request_id);
                    mysqli_stmt_execute($update);

                    $message = $mail_sent
                        ? "Đã gửi mật khẩu tạm cho " . $request["email"] . " qua email."
                        : "Mật khẩu đã được đổi. Mail chưa gửi được. Mật khẩu tạm: " . $temp_password;
                } else {
                    $error = "Không thể cập nhật mật khẩu: " . mysqli_error($conn);
                }
            }
        }
    } else {
    $recipient_value = $_POST["recipient_id"] ?? "";
    $recipient_id = intval($recipient_value);
    $title = trim($_POST["title"] ?? "");
    $body = trim($_POST["message"] ?? "");
    $sender = $_SESSION["admin"] ?? "admin";

    if (($recipient_value !== "all" && $recipient_id <= 0) || $title === "" || $body === "") {
        $error = "Vui lòng chọn tài khoản, nhập tiêu đề và nội dung.";
    } elseif ($recipient_value === "all") {
        $account_ids = mysqli_query($conn, "SELECT id FROM admins ORDER BY id");
        $stmt = mysqli_prepare($conn, "INSERT INTO account_notifications(recipient_id, sender_username, title, message) VALUES (?, ?, ?, ?)");
        $sent_count = 0;

        while ($account = mysqli_fetch_assoc($account_ids)) {
            $target_id = intval($account["id"]);
            mysqli_stmt_bind_param($stmt, "isss", $target_id, $sender, $title, $body);
            if (mysqli_stmt_execute($stmt)) {
                $sent_count++;
            }
        }

        $message = "Đã gửi thông báo cho " . $sent_count . " tài khoản.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO account_notifications(recipient_id, sender_username, title, message) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "isss", $recipient_id, $sender, $title, $body);
        if (mysqli_stmt_execute($stmt)) {
            $message = "Đã gửi thông báo.";
        } else {
            $error = "Lỗi gửi thông báo: " . mysqli_error($conn);
        }
    }
    }
}

$accounts = mysqli_query(
    $conn,
    "SELECT a.id, a.username, a.role, a.full_name, s.name AS school_name, c.name AS class_name
     FROM admins a
     LEFT JOIN schools s ON s.id = a.school_id
     LEFT JOIN classes c ON c.id = a.class_id
     ORDER BY a.username"
);

$sent = mysqli_query(
    $conn,
    "SELECT n.*, a.username AS recipient_username
     FROM account_notifications n
     LEFT JOIN admins a ON a.id = n.recipient_id
     ORDER BY n.created_at DESC
     LIMIT 50"
);

$reset_requests = mysqli_query(
    $conn,
    "SELECT * FROM password_reset_requests ORDER BY requested_at DESC LIMIT 20"
);
?>

<?php if ($message) echo "<div class='success'>" . h($message) . "</div>"; ?>
<?php if ($error) echo "<div class='error'>" . h($error) . "</div>"; ?>

<section class="dashboard-panel">
    <div class="panel-heading">
        <div>
            <span class="eyebrow">Gửi đến tài khoản</span>
            <h2>Thông báo mới</h2>
        </div>
        <a class="soft-action" href="inbox.php">Hộp thư của tôi</a>
    </div>
    <form method="POST" class="quick-form two-col">
        <select name="recipient_id" required>
            <option value="">Chọn tài khoản nhận</option>
            <option value="all">Tất cả tài khoản</option>
            <?php while ($account = mysqli_fetch_assoc($accounts)) { ?>
                <option value="<?php echo intval($account["id"]); ?>">
                    <?php echo h($account["username"] . " - " . role_label($account["role"]) . (($account["class_name"] ?? "") !== "" ? " - " . $account["class_name"] : "")); ?>
                </option>
            <?php } ?>
        </select>
        <input name="title" placeholder="Tiêu đề thông báo" required>
        <textarea class="full" name="message" placeholder="Nội dung gửi đến tài khoản" required></textarea>
        <button type="submit">Gửi thông báo</button>
    </form>
</section>

<section class="dashboard-panel">
    <div class="panel-heading">
        <div>
            <span class="eyebrow">Quên mật khẩu</span>
            <h2>Yêu cầu đổi mật khẩu</h2>
        </div>
    </div>
    <div class="table-wrap">
        <table>
            <tr>
                <th>Username</th>
                <th>Email</th>
                <th>Vai trò</th>
                <th>Trạng thái</th>
                <th>Thời gian</th>
                <th>Thao tác</th>
            </tr>
            <?php while ($request = mysqli_fetch_assoc($reset_requests)) { ?>
                <tr>
                    <td><?php echo h($request["username"]); ?></td>
                    <td><?php echo h($request["email"]); ?></td>
                    <td><?php echo h(role_label($request["role"] ?: "")); ?></td>
                    <td><?php echo h($request["status"] === "sent" ? "Đã xử lý" : "Chờ xử lý"); ?></td>
                    <td><?php echo h($request["requested_at"]); ?></td>
                    <td>
                        <?php if ($request["status"] === "pending") { ?>
                            <form method="POST" onsubmit="return confirm('Tạo mật khẩu tạm và gửi mail cho yêu cầu này?');">
                                <input type="hidden" name="action" value="process_reset">
                                <input type="hidden" name="request_id" value="<?php echo intval($request["id"]); ?>">
                                <button class="danger-button" type="submit">Gửi mật khẩu</button>
                            </form>
                        <?php } else { ?>
                            <span class="status-pill active">Đã gửi</span>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</section>

<section class="dashboard-panel">
    <div class="panel-heading">
        <div>
            <span class="eyebrow">Đã gửi gần đây</span>
            <h2>Lịch sử thông báo</h2>
        </div>
    </div>
    <div class="table-wrap">
        <table>
            <tr>
                <th>Người nhận</th>
                <th>Tiêu đề</th>
                <th>Nội dung</th>
                <th>Trạng thái</th>
                <th>Thời gian</th>
                <th>Thao tác</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($sent)) { ?>
                <tr>
                    <td><?php echo h($row["recipient_username"] ?: "Tài khoản đã xóa"); ?></td>
                    <td><strong><?php echo h($row["title"]); ?></strong></td>
                    <td><?php echo h($row["message"]); ?></td>
                    <td><?php echo h($row["status"] === "read" ? "Đã đọc" : "Chưa đọc"); ?></td>
                    <td><?php echo h($row["created_at"]); ?></td>
                    <td><form method="POST" onsubmit="return confirm('Xóa thông báo này?');"><input type="hidden" name="action" value="delete"><input type="hidden" name="notification_id" value="<?php echo intval($row["id"]); ?>"><button class="danger-button" type="submit">Xóa</button></form></td>
                </tr>
            <?php } ?>
        </table>
    </div>
</section>

<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
