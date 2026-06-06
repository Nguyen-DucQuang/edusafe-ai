<?php
$page_title = "Thông báo";
$page_heading = "Thông báo của tôi";

require_once __DIR__ . "/../../includes/auth-check.php";
require_once __DIR__ . "/../../includes/db.php";
require_once __DIR__ . "/../../includes/functions.php";

$current_username = $_SESSION["admin"] ?? "";
global $conn;
$current_user_id = current_account_id($conn, $current_username);
$current_role = $_SESSION["role"] ?? "";
$selected_notification_id = intval($_GET["id"] ?? $_GET["notification_id"] ?? 0);

if ($selected_notification_id > 0 && $current_user_id > 0) {
    $stmt = mysqli_prepare($conn, "UPDATE account_notifications SET status = 'read', read_at = NOW() WHERE id = ? AND recipient_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $selected_notification_id, $current_user_id);
    mysqli_stmt_execute($stmt);
}

include __DIR__ . "/../../includes/admin-layout-start.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && $current_user_id > 0) {
    $notification_id = intval($_POST["notification_id"] ?? 0);
    if (($_POST["action"] ?? "") === "delete" && $current_role === "admin") {
        $stmt = mysqli_prepare($conn, "DELETE FROM account_notifications WHERE id = ? AND recipient_id = ?");
        mysqli_stmt_bind_param($stmt, "ii", $notification_id, $current_user_id);
        mysqli_stmt_execute($stmt);
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE account_notifications SET status = 'read', read_at = NOW() WHERE id = ? AND recipient_id = ?");
        mysqli_stmt_bind_param($stmt, "ii", $notification_id, $current_user_id);
        mysqli_stmt_execute($stmt);
    }
}

$selected_notification = null;
if ($selected_notification_id > 0 && $current_user_id > 0) {
    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM account_notifications WHERE id = ? AND recipient_id = ? LIMIT 1"
    );
    mysqli_stmt_bind_param($stmt, "ii", $selected_notification_id, $current_user_id);
    mysqli_stmt_execute($stmt);
    $selected_notification = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?: null;
}

$rows = mysqli_query(
    $conn,
    "SELECT *
     FROM account_notifications
     WHERE recipient_id = $current_user_id
     ORDER BY created_at DESC"
);
?>

<section class="dashboard-panel">
    <div class="panel-heading">
        <div>
            <span class="eyebrow">Thông báo tài khoản</span>
            <h2>Hộp thư</h2>
        </div>
        <?php if (($_SESSION["role"] ?? "") === "admin") { ?>
            <a class="soft-action" href="index.php">Soạn thông báo</a>
        <?php } ?>
    </div>

    <?php if ($selected_notification) { ?>
        <article class="notification-detail">
            <div class="notification-detail-header">
                <div>
                    <span class="notification-detail-eyebrow">Đang xem chi tiết</span>
                    <h3><?php echo h($selected_notification["title"]); ?></h3>
                </div>
                <span class="notification-detail-time"><?php echo h($selected_notification["created_at"]); ?></span>
            </div>
            <p class="notification-detail-body"><?php echo nl2br(h($selected_notification["message"])); ?></p>
            <div class="notification-detail-meta">
                <span>Từ: <?php echo h($selected_notification["sender_username"] ?: "EduSafe AI"); ?></span>
                <span>Trạng thái: <?php echo h($selected_notification["status"] === "read" ? "Đã đọc" : "Chưa đọc"); ?></span>
            </div>
            <?php if ($current_role === "admin") { ?>
                <form method="POST" class="notification-detail-actions" onsubmit="return confirm('Xóa thông báo này?');">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="notification_id" value="<?php echo intval($selected_notification["id"]); ?>">
                    <button class="danger-button" type="submit">Xóa thông báo</button>
                </form>
            <?php } else { ?>
                <div class="notice">Bạn chỉ có thể xem và đánh dấu đã đọc, không có quyền xóa thông báo.</div>
            <?php } ?>
        </article>
    <?php } ?>

    <div class="notification-list">
        <?php while ($row = mysqli_fetch_assoc($rows)) { ?>
            <article class="notification-item <?php echo $row["status"] === "read" ? "" : "unread"; ?>">
                <div class="notification-icon material-symbols-outlined" aria-hidden="true">notifications</div>
                <div class="notification-content">
                    <div class="notification-meta">
                        <span><?php echo h($row["sender_username"] ?: "Admin"); ?></span>
                        <span><?php echo h($row["created_at"]); ?></span>
                    </div>
                    <a class="notification-item-link" href="?id=<?php echo intval($row["id"]); ?>">
                        <h3><?php echo h($row["title"]); ?></h3>
                        <p><?php echo h(mb_substr($row["message"], 0, 180, "UTF-8") . (mb_strlen($row["message"], "UTF-8") > 180 ? "..." : "")); ?></p>
                    </a>
                    <div class="notification-item-actions">
                    <?php if ($row["status"] !== "read") { ?>
                        <form method="POST">
                            <input type="hidden" name="notification_id" value="<?php echo intval($row["id"]); ?>">
                            <button class="soft-action" type="submit">Đánh dấu đã đọc</button>
                        </form>
                    <?php } ?>
                    <?php if ($current_role === "admin") { ?>
                        <form method="POST" onsubmit="return confirm('Xóa thông báo này?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="notification_id" value="<?php echo intval($row["id"]); ?>">
                            <button class="danger-button" type="submit">Xóa</button>
                        </form>
                    <?php } ?>
                    </div>
                </div>
            </article>
        <?php } ?>
        <?php if (!$rows || mysqli_num_rows($rows) === 0) { ?>
            <div class="notice">Chưa có thông báo nào.</div>
        <?php } ?>
    </div>
</section>

<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
