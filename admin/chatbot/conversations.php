<?php
$page_title = "Lịch sử trò chuyện";
$page_heading = "Lịch sử trò chuyện với AI";
include __DIR__ . "/../../includes/admin-layout-start.php";

function admin_chatbot_display_reply($reply) {
    $reply = trim($reply ?? "");
    $data = json_decode($reply, true);
    if (is_array($data) && isset($data["reply"])) return trim($data["reply"]);
    return $reply;
}

function admin_chatbot_thread_title($message) {
    $title = trim(preg_replace('/\s+/', ' ', $message ?? ""));
    if ($title === "") return "Lịch sử trò chuyện";
    return mb_substr($title, 0, 55, "UTF-8") . (mb_strlen($title, "UTF-8") > 55 ? "..." : "");
}

$legacy_students = mysqli_query($conn, "SELECT student_code, MIN(class_name) AS class_name FROM chatbot_conversations WHERE conversation_id IS NULL GROUP BY student_code");
while ($legacy_students && ($legacy = mysqli_fetch_assoc($legacy_students))) {
    $student_code = $legacy["student_code"] ?? "";
    $escaped_student = mysqli_real_escape_string($conn, $student_code);
    $first = fetch_one($conn, "SELECT message FROM chatbot_conversations WHERE student_code = '$escaped_student' AND conversation_id IS NULL ORDER BY created_at ASC LIMIT 1");
    $title = admin_chatbot_thread_title($first["message"] ?? "Lịch sử trò chuyện");
    $class_name = $legacy["class_name"] ?? "";
    $stmt = mysqli_prepare($conn, "INSERT INTO chatbot_threads(student_code, class_name, title) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $student_code, $class_name, $title);
    mysqli_stmt_execute($stmt);
    $thread_id = mysqli_insert_id($conn);
    mysqli_query($conn, "UPDATE chatbot_conversations SET conversation_id = $thread_id WHERE student_code = '$escaped_student' AND conversation_id IS NULL");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    if ($action === "delete_thread") {
        $thread_id = intval($_POST["thread_id"] ?? 0);
        $message_ids = [];
        $message_rows = mysqli_query($conn, "SELECT id FROM chatbot_conversations WHERE conversation_id = $thread_id");
        while ($message_rows && ($message_row = mysqli_fetch_assoc($message_rows))) {
            $message_ids[] = intval($message_row["id"]);
        }
        if ($message_ids) {
            $ids = implode(",", $message_ids);
            mysqli_query($conn, "DELETE FROM alerts WHERE source_type = 'chatbot' AND source_id IN ($ids)");
            mysqli_query($conn, "DELETE FROM risk_assessments WHERE source_type = 'chatbot' AND source_id IN ($ids)");
        }
        mysqli_query($conn, "DELETE FROM chatbot_conversations WHERE conversation_id = $thread_id");
        mysqli_query($conn, "DELETE FROM chatbot_threads WHERE id = $thread_id");
        echo "<div class='success'>Đã xóa cuộc trò chuyện.</div>";
    } elseif ($action === "delete_all") {
        mysqli_query($conn, "DELETE FROM alerts WHERE source_type = 'chatbot'");
        mysqli_query($conn, "DELETE FROM risk_assessments WHERE source_type = 'chatbot'");
        mysqli_query($conn, "DELETE FROM chatbot_conversations");
        mysqli_query($conn, "DELETE FROM chatbot_threads");
        echo "<div class='success'>Đã xóa toàn bộ lịch sử trò chuyện.</div>";
    }
}

$active_thread_id = intval($_GET["thread_id"] ?? 0);
$active_thread = $active_thread_id > 0 ? fetch_one($conn, "SELECT * FROM chatbot_threads WHERE id = $active_thread_id") : [];
$threads = mysqli_query(
    $conn,
    "SELECT t.*, COUNT(c.id) AS message_total, MAX(c.risk_score) AS max_risk
     FROM chatbot_threads t
     LEFT JOIN chatbot_conversations c ON c.conversation_id = t.id
     GROUP BY t.id
     ORDER BY t.updated_at DESC"
);
$messages = null;
if ($active_thread) {
    $messages = mysqli_query($conn, "SELECT * FROM chatbot_conversations WHERE conversation_id = $active_thread_id ORDER BY created_at ASC");
}
?>

<section class="dashboard-panel">
    <div class="panel-heading">
        <div>
            <span class="eyebrow">Theo từng cuộc trò chuyện</span>
            <h2>Danh sách lịch sử</h2>
        </div>
        <form method="POST" onsubmit="return confirm('Xóa toàn bộ lịch sử trò chuyện?');">
            <input type="hidden" name="action" value="delete_all">
            <button class="danger-button" type="submit">Xóa tất cả</button>
        </form>
    </div>
    <div class="table-wrap">
        <table>
            <tr>
                <th>Tiêu đề</th>
                <th>Tài khoản</th>
                <th>Số tin nhắn</th>
                <th>Rủi ro cao nhất</th>
                <th>Cập nhật</th>
                <th>Thao tác</th>
            </tr>
            <?php while ($thread = mysqli_fetch_assoc($threads)) { ?>
                <tr>
                    <td><a href="conversations.php?thread_id=<?php echo intval($thread['id']); ?>"><strong><?php echo h($thread["title"]); ?></strong></a></td>
                    <td><?php echo h($thread["student_code"]); ?></td>
                    <td><?php echo intval($thread["message_total"]); ?></td>
                    <td><?php echo intval($thread["max_risk"] ?? 0); ?>%</td>
                    <td><?php echo h($thread["updated_at"]); ?></td>
                    <td>
                        <form method="POST" onsubmit="return confirm('Xóa cuộc trò chuyện này?');">
                            <input type="hidden" name="action" value="delete_thread">
                            <input type="hidden" name="thread_id" value="<?php echo intval($thread['id']); ?>">
                            <button class="danger-button" type="submit">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</section>

<?php if ($active_thread) { ?>
<section class="dashboard-panel">
    <div class="panel-heading">
        <div>
            <span class="eyebrow"><?php echo h($active_thread["student_code"]); ?></span>
            <h2><?php echo h($active_thread["title"]); ?></h2>
        </div>
    </div>
    <div class="table-wrap">
        <table>
            <tr>
                <th>Người gửi</th>
                <th>Nội dung</th>
                <th>Cảm xúc</th>
                <th>Rủi ro</th>
                <th>Thời gian</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($messages)) { ?>
                <tr>
                    <td>Học sinh</td>
                    <td><?php echo h($row["message"]); ?></td>
                    <td><?php echo h($row["emotion"]); ?></td>
                    <td><?php echo intval($row["risk_score"]); ?>%</td>
                    <td><?php echo h($row["created_at"]); ?></td>
                </tr>
                <tr>
                    <td>EduSafe AI</td>
                    <td><?php echo h(admin_chatbot_display_reply($row["bot_reply"])); ?></td>
                    <td colspan="3"></td>
                </tr>
            <?php } ?>
        </table>
    </div>
</section>
<?php } ?>

<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
