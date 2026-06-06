<?php
include __DIR__ . "/../../includes/auth-check.php";
include __DIR__ . "/../../includes/db.php";
include __DIR__ . "/../../includes/functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = intval($_POST["id"] ?? 0);
$current_username = $_SESSION["admin"] ?? "";
$current_role = $_SESSION["role"] ?? "";

if ($id > 0) {
    $stmt = mysqli_prepare($conn, "SELECT username, role FROM admins WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $target = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($target && can_manage_account($current_role, $current_username, $target["role"], $target["username"])) {
        $target_username = mysqli_real_escape_string($conn, $target["username"]);
        $thread_ids = [];
        $thread_rows = mysqli_query($conn, "SELECT id FROM chatbot_threads WHERE student_code = '$target_username'");
        while ($thread_rows && ($thread = mysqli_fetch_assoc($thread_rows))) {
            $thread_ids[] = intval($thread["id"]);
        }
        if ($thread_ids) {
            $ids = implode(",", $thread_ids);
            $message_ids = [];
            $message_rows = mysqli_query($conn, "SELECT id FROM chatbot_conversations WHERE conversation_id IN ($ids)");
            while ($message_rows && ($message = mysqli_fetch_assoc($message_rows))) {
                $message_ids[] = intval($message["id"]);
            }
            if ($message_ids) {
                $message_id_list = implode(",", $message_ids);
                mysqli_query($conn, "DELETE FROM alerts WHERE source_type = 'chatbot' AND source_id IN ($message_id_list)");
                mysqli_query($conn, "DELETE FROM risk_assessments WHERE source_type = 'chatbot' AND source_id IN ($message_id_list)");
            }
            mysqli_query($conn, "DELETE FROM chatbot_conversations WHERE conversation_id IN ($ids)");
            mysqli_query($conn, "DELETE FROM chatbot_threads WHERE id IN ($ids)");
        }
        mysqli_query($conn, "DELETE FROM peer_support_requests WHERE student_code = '$target_username' OR assigned_to = '$target_username'");
        mysqli_query($conn, "DELETE FROM account_notifications WHERE recipient_id = $id");
        $stmt = mysqli_prepare($conn, "DELETE FROM admins WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
    }
}

header("Location: index.php");
exit;
?>
