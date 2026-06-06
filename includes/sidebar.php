<?php
require_once __DIR__ . "/functions.php";

$current_path = str_replace("\\", "/", $_SERVER["SCRIPT_NAME"] ?? "");
$current_role = $_SESSION["role"] ?? "admin";
$current_username = $_SESSION["admin"] ?? "Người dùng";
global $conn;
ensure_admin_profile_columns($conn);
$current_account_id = current_account_id($conn, $current_username);
$current_account = $current_account_id > 0 ? fetch_one($conn, "SELECT username, full_name, profile_background FROM admins WHERE id = $current_account_id") : [];
$current_display_name = trim($current_account["full_name"] ?? "") ?: $current_username;
$current_background = trim($current_account["profile_background"] ?? "");
$unread_notifications = unread_notification_count($conn, $current_account_id);
$account_notice_url = "admin/notifications/inbox.php";
$logo_url = app_url("img/logoedusafe.png");

if (!function_exists("admin_nav_class")) {
    function admin_nav_class($target, $current_path) {
        return strpos($current_path, "/" . trim($target, "/")) !== false ? "active" : "";
    }
}

if (!function_exists("admin_nav_link")) {
    function admin_nav_link($target, $label, $icon, $current_path, $href = null, $badge = "") {
        $href = $href ?: $target;
        return '<a class="' . h(admin_nav_class($target, $current_path)) . '" href="' . h(app_url($href)) . '">'
            . '<span class="material-symbols-outlined nav-icon" aria-hidden="true">' . h($icon) . '</span>'
            . '<span class="nav-link-text">' . h($label) . '</span>'
            . $badge
            . '</a>';
    }
}
?>
<aside class="admin-sidebar" id="adminSidebar" aria-label="Điều hướng dashboard">
    <a class="sidebar-brand" href="<?php echo h(app_url('admin/dashboard.php')); ?>">
        <img src="<?php echo h($logo_url); ?>" alt="EduSafe AI">
        <span>EduSafe AI</span>
    </a>

    <section class="sidebar-account" aria-label="Thông tin tài khoản" <?php if ($current_background !== "") { ?>style="background-image: linear-gradient(135deg, rgba(15, 42, 86, 0.88), rgba(37, 99, 235, 0.62)), url('<?php echo h(app_url($current_background)); ?>');"<?php } ?>>
        <div class="sidebar-account-profile">
            <div class="account-avatar" aria-hidden="true"></div>
            <div>
                <h3><?php echo h($current_display_name); ?></h3>
                <p><?php echo h(role_label($current_role)); ?></p>
            </div>
        </div>
        <div class="sidebar-account-menu">
            <h4>Trang cá nhân</h4>
            <a href="<?php echo h(app_url('admin/settings/profile.php')); ?>">
                <span class="material-symbols-outlined account-menu-icon" aria-hidden="true">person</span>
                Thông tin tài khoản
            </a>
            <a class="sidebar-notice-link" href="<?php echo h(app_url($account_notice_url)); ?>">
                <span class="material-symbols-outlined account-menu-icon" aria-hidden="true">notifications</span>
                <span class="sidebar-menu-label">Thông báo</span>
                <?php echo notification_badge_markup($unread_notifications); ?>
            </a>
        </div>
    </section>

    <nav>
        <?php echo admin_nav_link('admin/dashboard.php', tr_text("Bảng điều khiển", "Dashboard"), 'dashboard', $current_path); ?>

        <?php if ($current_role === "admin") { ?>
            <?php echo admin_nav_link('admin/users', tr_text("Tài khoản", "Accounts"), 'manage_accounts', $current_path, 'admin/users/index.php'); ?>
            <?php echo admin_nav_link('admin/schools', tr_text("Trường học", "Schools"), 'school', $current_path, 'admin/schools/index.php'); ?>
            <?php echo admin_nav_link('admin/notifications', tr_text("Thông báo", "Notifications"), 'campaign', $current_path, 'admin/notifications/index.php', notification_badge_markup($unread_notifications)); ?>
        <?php } ?>

        <?php if ($current_role !== "student") { ?>
            <?php echo admin_nav_link('admin/classes', tr_text("Lớp học", "Classes"), 'groups', $current_path, 'admin/classes/index.php'); ?>
        <?php } ?>

        <?php echo admin_nav_link('admin/forms', tr_text("Form khảo sát", "Survey forms"), 'assignment', $current_path, 'admin/forms/index.php'); ?>

        <?php if ($current_role === "admin") { ?>
            <?php echo admin_nav_link('admin/school-climate', tr_text("Khí hậu lớp học", "Classroom climate"), 'sensors', $current_path, 'admin/school-climate/index.php'); ?>
        <?php } ?>

        <?php echo admin_nav_link('admin/safety-map', tr_text("Bản đồ an toàn", "Safety map"), 'map', $current_path, 'admin/safety-map/index.php'); ?>
        <?php echo admin_nav_link('admin/peer-support', tr_text("Hỗ trợ bạn bè", "Peer support"), 'volunteer_activism', $current_path, 'admin/peer-support/index.php'); ?>
        <?php echo admin_nav_link('admin/chatbot', tr_text("Chat với AI", "Chat with AI"), 'forum', $current_path, $current_role === "student" ? 'student/chatbot.php' : 'admin/chatbot/index.php'); ?>
        <?php echo admin_nav_link('admin/alerts', tr_text("Cảnh báo", "Alerts"), 'warning', $current_path, 'admin/alerts/index.php'); ?>
        <?php echo admin_nav_link('admin/reports', tr_text("Báo cáo", "Reports"), 'bar_chart', $current_path, 'admin/reports/index.php'); ?>
        <?php echo admin_nav_link('admin/settings', tr_text("Cài đặt", "Settings"), 'settings', $current_path, 'admin/settings/index.php'); ?>
    </nav>
</aside>
