<?php
$page_title = "Chat với AI";
$page_heading = "Quản lý Chat với AI";
include __DIR__ . "/../../includes/admin-layout-start.php";
require_once __DIR__ . "/../../includes/technology-stack.php";

$total = fetch_one($conn, "SELECT COUNT(*) total FROM chatbot_conversations")["total"] ?? 0;
$risk = fetch_one($conn, "SELECT COUNT(*) total FROM risk_assessments WHERE source_type='chatbot' AND risk_score>=60")["total"] ?? 0;
?>
<div class="cards">
    <div class="card"><h3>Hội thoại</h3><p><?php echo intval($total); ?></p></div>
    <div class="card"><h3>Nguy cơ từ chat</h3><p><?php echo intval($risk); ?></p></div>
</div>

<div class="module-grid">
    <a class="module-card" href="<?php echo h(app_url('student/chatbot.php')); ?>"><h3><span class="material-symbols-outlined module-icon-inline">forum</span>Giao diện chat</h3><p>Mở màn trò chuyện dạng chatbot giữa tài khoản hiện tại và AI.</p></a>
    <a class="module-card" href="conversations.php"><h3>Lịch sử trò chuyện</h3><p>Xem các phiên hội thoại ẩn danh đã ghi nhận.</p></a>
    <a class="module-card" href="emotion-check.php"><h3>Kiểm tra cảm xúc</h3><p>Phân tích cảm xúc và dấu hiệu cần hỗ trợ.</p></a>
    <a class="module-card" href="risk-monitor.php"><h3>Theo dõi rủi ro</h3><p>Theo dõi tín hiệu rủi ro cao từ chatbot.</p></a>
</div>

<?php edusafe_render_tech_stack("chatbot"); ?>

<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
