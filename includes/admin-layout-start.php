<?php
require_once __DIR__ . "/auth-check.php";
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/functions.php";
include __DIR__ . "/header.php";
?>
<div class="admin-shell">
    <?php include __DIR__ . "/sidebar.php"; ?>
    <div class="admin-sidebar-backdrop" data-admin-sidebar-close aria-hidden="true"></div>
    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <span class="eyebrow"><?php echo h(role_label($_SESSION["role"] ?? "admin")); ?></span>
                <h1><?php echo h($page_heading ?? $page_title ?? tr_text("Bảng điều khiển", "Dashboard")); ?></h1>
            </div>
            <div class="header-actions">
                <button class="admin-menu-button" type="button" data-admin-sidebar-toggle aria-label="Mở menu điều hướng" aria-expanded="false">
                    <span class="material-symbols-outlined" aria-hidden="true">menu</span>
                </button>
                <a class="logout" href="<?php echo h(app_url('index.php')); ?>">Trang chủ</a>
                <a class="logout" href="<?php echo h(app_url('auth/logout.php')); ?>">Đăng xuất</a>
            </div>
        </div>

