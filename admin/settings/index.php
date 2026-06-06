<?php
require_once __DIR__ . "/../../includes/auth-check.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "toggle_language") {
    $_SESSION["lang"] = ($_SESSION["lang"] ?? "vi") === "vi" ? "en" : "vi";
    header("Location: index.php");
    exit;
}

$page_title = "Cài đặt hệ thống";
$page_heading = "Cài đặt hệ thống";
include __DIR__ . "/../../includes/admin-layout-start.php";

$current_lang = $_SESSION["lang"] ?? "vi";
$next_lang_label = $current_lang === "vi" ? "Chuyển sang tiếng Anh" : "Chuyển sang tiếng Việt";
?>

<div class="module-grid">
    <a class="module-card" href="profile.php"><h3><?php echo h(tr_text("Hồ sơ", "Profile")); ?></h3></a>
    <a class="module-card" href="permissions.php"><h3><?php echo h(tr_text("Phân quyền", "Permissions")); ?></h3></a>
    <form class="module-card" method="POST">
        <input type="hidden" name="action" value="toggle_language">
        <h3><?php echo h(tr_text("Ngôn ngữ", "Language")); ?></h3>
        <p><?php echo h(tr_text("Hiện tại", "Current")); ?>: <?php echo h($current_lang === "vi" ? "Tiếng Việt" : "English"); ?></p>
        <button type="submit"><?php echo h($next_lang_label); ?></button>
    </form>
</div>

<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
