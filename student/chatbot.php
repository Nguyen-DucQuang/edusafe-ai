<?php
require_once __DIR__ . "/../includes/user-auth-check.php";
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";
require_once __DIR__ . "/../includes/openai.php";

$current_user = $_SESSION["admin"] ?? "";
$account = fetch_one(
    $conn,
    "SELECT a.*, c.name AS class_name
     FROM admins a
     LEFT JOIN classes c ON c.id = a.class_id
     WHERE a.username = '" . mysqli_real_escape_string($conn, $current_user) . "'
     LIMIT 1"
);
$student_code = $account["username"] ?? $current_user;
$class_name = $account["class_name"] ?? "";
$ai_logo_url = app_url("img/logoedusafe.png");

function chatbot_display_reply($reply) {
    $reply = trim($reply ?? "");
    if ($reply === "") return "";

    $data = json_decode($reply, true);
    if (is_array($data) && isset($data["reply"])) {
        return trim($data["reply"]);
    }

    return $reply;
}

function chatbot_thread_title($message) {
    $title = trim(preg_replace('/\s+/', ' ', $message ?? ""));
    if ($title === "") return "Cuộc trò chuyện mới";
    return mb_substr($title, 0, 55, "UTF-8") . (mb_strlen($title, "UTF-8") > 55 ? "..." : "");
}

function chatbot_fetch_thread($conn, $thread_id, $student_code) {
    if ($thread_id <= 0) return [];
    $stmt = mysqli_prepare($conn, "SELECT * FROM chatbot_threads WHERE id = ? AND student_code = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "is", $thread_id, $student_code);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?: [];
}

function chatbot_create_thread($conn, $student_code, $class_name, $title) {
    $stmt = mysqli_prepare($conn, "INSERT INTO chatbot_threads(student_code, class_name, title) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $student_code, $class_name, $title);
    mysqli_stmt_execute($stmt);
    return mysqli_insert_id($conn);
}

function chatbot_ensure_legacy_thread($conn, $student_code, $class_name) {
    $escaped_student = mysqli_real_escape_string($conn, $student_code);
    $existing = fetch_one($conn, "SELECT id FROM chatbot_threads WHERE student_code = '$escaped_student' LIMIT 1");
    $legacy = fetch_one($conn, "SELECT COUNT(*) total FROM chatbot_conversations WHERE student_code = '$escaped_student' AND conversation_id IS NULL");
    if (intval($legacy["total"] ?? 0) <= 0) return;

    $thread_id = intval($existing["id"] ?? 0);
    if ($thread_id <= 0) {
        $first = fetch_one($conn, "SELECT message FROM chatbot_conversations WHERE student_code = '$escaped_student' ORDER BY created_at ASC LIMIT 1");
        $thread_id = chatbot_create_thread($conn, $student_code, $class_name, chatbot_thread_title($first["message"] ?? "Lịch sử trò chuyện"));
    }

    mysqli_query($conn, "UPDATE chatbot_conversations SET conversation_id = $thread_id WHERE student_code = '$escaped_student' AND conversation_id IS NULL");
}

function fetch_student_chat_context($conn, $student_code, $thread_id, $limit = 10) {
    $stmt = mysqli_prepare($conn, "SELECT message, bot_reply FROM chatbot_conversations WHERE student_code = ? AND conversation_id = ? ORDER BY created_at DESC LIMIT ?");
    mysqli_stmt_bind_param($stmt, "sii", $student_code, $thread_id, $limit);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) $rows[] = $row;
    $rows = array_reverse($rows);

    $lines = [];
    foreach ($rows as $row) {
        $user_message = trim($row["message"] ?? "");
        $bot_reply = chatbot_display_reply($row["bot_reply"] ?? "");
        if ($user_message !== "") $lines[] = "Học sinh: " . mb_substr($user_message, 0, 500, "UTF-8");
        if ($bot_reply !== "") $lines[] = "EduSafe AI: " . mb_substr($bot_reply, 0, 500, "UTF-8");
    }

    return implode("\n", $lines);
}

function save_student_chat_message($conn, $student_code, $class_name, $message, $thread_id = 0) {
    $thread = chatbot_fetch_thread($conn, $thread_id, $student_code);
    if (!$thread) {
        $thread_id = chatbot_create_thread($conn, $student_code, $class_name, chatbot_thread_title($message));
    }

    $context = fetch_student_chat_context($conn, $student_code, $thread_id);
    $analysis = openai_analyze_student_message($message, $context);
    $risk = intval($analysis["risk_score"]);
    $emotion = $analysis["emotion"];
    $reply = $analysis["reply"];

    $stmt = mysqli_prepare($conn, "INSERT INTO chatbot_conversations(conversation_id, student_code, message, emotion, risk_score, bot_reply) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "isssis", $thread_id, $student_code, $message, $emotion, $risk, $reply);
    mysqli_stmt_execute($stmt);
    $message_id = mysqli_insert_id($conn);
    mysqli_query($conn, "UPDATE chatbot_threads SET updated_at = NOW() WHERE id = " . intval($thread_id));
    create_risk_assessment($conn, "chatbot", $message_id, $student_code, $class_name, $message, $risk);

    $thread = chatbot_fetch_thread($conn, $thread_id, $student_code);
    return [
        "thread_id" => $thread_id,
        "thread_title" => $thread["title"] ?? chatbot_thread_title($message),
        "message" => $message,
        "reply" => $reply,
        "emotion" => $emotion,
        "risk_score" => $risk,
        "source" => $analysis["source"] ?? "fallback",
        "error" => $analysis["error"] ?? "",
        "created_at" => date("Y-m-d H:i:s"),
    ];
}

chatbot_ensure_legacy_thread($conn, $student_code, $class_name);

if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "delete_thread") {
    $delete_thread_id = intval($_POST["thread_id"] ?? 0);
    if (chatbot_fetch_thread($conn, $delete_thread_id, $student_code)) {
        $message_ids = [];
        $message_rows = mysqli_query($conn, "SELECT id FROM chatbot_conversations WHERE conversation_id = $delete_thread_id AND student_code = '" . mysqli_real_escape_string($conn, $student_code) . "'");
        while ($message_rows && ($message_row = mysqli_fetch_assoc($message_rows))) {
            $message_ids[] = intval($message_row["id"]);
        }
        if ($message_ids) {
            $ids = implode(",", $message_ids);
            mysqli_query($conn, "DELETE FROM alerts WHERE source_type = 'chatbot' AND source_id IN ($ids)");
            mysqli_query($conn, "DELETE FROM risk_assessments WHERE source_type = 'chatbot' AND source_id IN ($ids)");
        }
        $stmt = mysqli_prepare($conn, "DELETE FROM chatbot_conversations WHERE conversation_id = ? AND student_code = ?");
        mysqli_stmt_bind_param($stmt, "is", $delete_thread_id, $student_code);
        mysqli_stmt_execute($stmt);
        $stmt = mysqli_prepare($conn, "DELETE FROM chatbot_threads WHERE id = ? AND student_code = ?");
        mysqli_stmt_bind_param($stmt, "is", $delete_thread_id, $student_code);
        mysqli_stmt_execute($stmt);
    }
    header("Location: " . app_url("student/chatbot.php?new=1"));
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $message = trim($_POST["message"] ?? "");
    if ($message !== "") {
        $thread_id = intval($_POST["thread_id"] ?? 0);
        $saved_chat = save_student_chat_message($conn, $student_code, $class_name, $message, $thread_id);
        if (($_POST["ajax"] ?? "") === "1") {
            header("Content-Type: application/json; charset=utf-8");
            echo json_encode($saved_chat, JSON_UNESCAPED_UNICODE);
            exit;
        }
    }
}

$threads = mysqli_query(
    $conn,
    "SELECT t.*, COUNT(c.id) AS message_total
     FROM chatbot_threads t
     LEFT JOIN chatbot_conversations c ON c.conversation_id = t.id
     WHERE t.student_code = '" . mysqli_real_escape_string($conn, $student_code) . "'
     GROUP BY t.id
     ORDER BY t.updated_at DESC"
);

$active_thread_id = intval($_GET["thread_id"] ?? 0);
if (isset($_GET["new"])) $active_thread_id = 0;
if ($active_thread_id <= 0 && !isset($_GET["new"])) {
    $latest = fetch_one($conn, "SELECT id FROM chatbot_threads WHERE student_code = '" . mysqli_real_escape_string($conn, $student_code) . "' ORDER BY updated_at DESC LIMIT 1");
    $active_thread_id = intval($latest["id"] ?? 0);
}
$active_thread = chatbot_fetch_thread($conn, $active_thread_id, $student_code);
if (!$active_thread) $active_thread_id = 0;

$history = null;
if ($active_thread_id > 0) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM chatbot_conversations WHERE student_code = ? AND conversation_id = ? ORDER BY created_at ASC LIMIT 120");
    mysqli_stmt_bind_param($stmt, "si", $student_code, $active_thread_id);
    mysqli_stmt_execute($stmt);
    $history = mysqli_stmt_get_result($stmt);
}

$page_title = "Chat với AI";
include __DIR__ . "/../includes/header.php";
?>
<main class="chat-page chat-app-layout">
    <aside class="chat-history-panel">
        <div class="chat-history-actions">
            <a class="chat-history-button" href="<?php echo h(app_url('admin/dashboard.php')); ?>">
                <span class="material-symbols-outlined" aria-hidden="true">dashboard</span>
                Dashboard
            </a>
            <a class="chat-history-button primary" href="<?php echo h(app_url('student/chatbot.php?new=1')); ?>">
                <span class="material-symbols-outlined" aria-hidden="true">add</span>
                Cuộc trò chuyện mới
            </a>
        </div>
        <div class="chat-history-list">
            <?php if (!$threads || mysqli_num_rows($threads) === 0) { ?>
                <div class="chat-history-empty">Chưa có lịch sử trò chuyện.</div>
            <?php } ?>
            <?php while ($thread = mysqli_fetch_assoc($threads)) { ?>
                <div class="chat-history-item <?php echo intval($thread['id']) === $active_thread_id ? 'active' : ''; ?>">
                    <a href="<?php echo h(app_url('student/chatbot.php?thread_id=' . intval($thread['id']))); ?>">
                        <strong><?php echo h($thread["title"]); ?></strong>
                        <small><?php echo intval($thread["message_total"]); ?> tin nhắn</small>
                    </a>
                    <form method="POST" onsubmit="return confirm('Xóa cuộc trò chuyện này?');">
                        <input type="hidden" name="action" value="delete_thread">
                        <input type="hidden" name="thread_id" value="<?php echo intval($thread['id']); ?>">
                        <button type="submit" aria-label="Xóa cuộc trò chuyện">
                            <span class="material-symbols-outlined" aria-hidden="true">delete</span>
                        </button>
                    </form>
                </div>
            <?php } ?>
        </div>
    </aside>

    <section class="chat-shell">
        <header class="chat-header">
            <img class="chat-avatar" src="<?php echo h($ai_logo_url); ?>" alt="EduSafe AI">
            <div>
                <h1><?php echo h($active_thread["title"] ?? "Chat với EduSafe AI"); ?></h1>
                <p>Trò chuyện riêng tư, nhận phản hồi ngay và có thể mở lại cuộc trò chuyện bất cứ lúc nào.</p>
            </div>
        </header>

        <div class="chat-thread" id="chatThread">
            <?php if (!$history || mysqli_num_rows($history) === 0) { ?>
                <div class="chat-empty">
                    <strong>Xin chào, mình là EduSafe AI.</strong>
                    <span>Bạn có thể bắt đầu một cuộc trò chuyện mới tại đây.</span>
                </div>
            <?php } ?>

            <?php if ($history) { while ($row = mysqli_fetch_assoc($history)) { ?>
                <article class="message-row mine">
                    <div class="message-bubble">
                        <p><?php echo nl2br(h($row["message"])); ?></p>
                        <time><?php echo h($row["created_at"]); ?></time>
                    </div>
                </article>
                <article class="message-row ai">
                    <img class="message-avatar" src="<?php echo h($ai_logo_url); ?>" alt="EduSafe AI">
                    <div class="message-bubble">
                        <p><?php echo nl2br(h(chatbot_display_reply($row["bot_reply"]))); ?></p>
                        <div class="message-meta">
                            <span>Cảm xúc: <?php echo h($row["emotion"]); ?></span>
                            <span>Rủi ro <?php echo intval($row["risk_score"]); ?>%</span>
                        </div>
                    </div>
                </article>
            <?php }} ?>
        </div>

        <form method="POST" class="chat-compose" id="chatForm">
            <input type="hidden" name="thread_id" value="<?php echo intval($active_thread_id); ?>">
            <textarea name="message" rows="2" placeholder="Nhập tin nhắn..." required></textarea>
            <button type="submit" aria-label="Gửi tin nhắn">
                <span class="material-symbols-outlined" aria-hidden="true">send</span>
            </button>
        </form>
    </section>
</main>
<script>
    const chatThread = document.getElementById("chatThread");
    const chatForm = document.getElementById("chatForm");
    const textarea = chatForm?.querySelector("textarea");
    const threadInput = chatForm?.querySelector('input[name="thread_id"]');
    const aiLogoUrl = <?php echo json_encode($ai_logo_url, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;

    function escapeHtml(value) {
        return String(value ?? "").replace(/[&<>"']/g, (char) => ({
            "&": "&amp;", "<": "&lt;", ">": "&gt;", "\"": "&quot;", "'": "&#039;"
        }[char]));
    }

    function scrollChat() {
        if (chatThread) chatThread.scrollTop = chatThread.scrollHeight;
    }

    function appendUserMessage(message) {
        const row = document.createElement("article");
        row.className = "message-row mine";
        row.innerHTML = `<div class="message-bubble"><p>${escapeHtml(message).replace(/\n/g, "<br>")}</p></div>`;
        chatThread.appendChild(row);
    }

    function appendAiMessage(data, pending = false) {
        const row = document.createElement("article");
        row.className = "message-row ai";
        row.innerHTML = `
            <img class="message-avatar" src="${escapeHtml(aiLogoUrl)}" alt="EduSafe AI">
            <div class="message-bubble ${pending ? "is-typing" : ""}">
                <p>${pending ? "EduSafe AI đang trả lời..." : escapeHtml(data.reply).replace(/\n/g, "<br>")}</p>
                ${pending ? "" : `<div class="message-meta"><span>Cảm xúc: ${escapeHtml(data.emotion)}</span><span>Rủi ro ${Number(data.risk_score)}%</span></div>`}
            </div>`;
        chatThread.appendChild(row);
        return row;
    }

    if (chatThread) scrollChat();
    chatForm?.addEventListener("submit", async (event) => {
        event.preventDefault();
        const message = textarea.value.trim();
        if (!message) return;

        document.querySelector(".chat-empty")?.remove();
        appendUserMessage(message);
        const pending = appendAiMessage({}, true);
        scrollChat();
        textarea.value = "";
        textarea.focus();

        const formData = new FormData(chatForm);
        formData.append("message", message);
        formData.append("ajax", "1");

        try {
            const response = await fetch(window.location.href, { method: "POST", body: formData });
            const data = await response.json();
            pending.remove();
            appendAiMessage(data);
            if (threadInput && Number(threadInput.value) <= 0 && data.thread_id) {
                threadInput.value = data.thread_id;
                window.history.replaceState({}, "", "?thread_id=" + encodeURIComponent(data.thread_id));
                setTimeout(() => window.location.reload(), 350);
            }
        } catch (error) {
            pending.remove();
            appendAiMessage({ reply: "Mình chưa gửi được tin nhắn lúc này. Bạn thử lại sau một chút nhé.", emotion: "Cần theo dõi", risk_score: 0 });
        }
        scrollChat();
    });
</script>
<?php include __DIR__ . "/../includes/footer.php"; ?>
