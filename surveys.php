<?php
include __DIR__ . "/includes/db.php";
include __DIR__ . "/includes/functions.php";

$active_forms = mysqli_query(
    $conn,
    "SELECT id, title, target_group, public_token, created_at
     FROM survey_forms
     WHERE status = 'active'
     ORDER BY created_at DESC
     LIMIT 3"
);

$landing_page = "surveys";
include __DIR__ . "/includes/landing-head.php";
?>
<!-- Active Survey Forms -->
<section id="surveys" class="py-stack-xl bg-white">
<div class="max-w-container-max mx-auto px-margin-desktop">
<div class="text-center mb-stack-xl">
<h2 class="font-headline-xl text-headline-xl mb-stack-sm">Khảo sát đang mở</h2>
<p class="text-on-surface-variant max-w-2xl mx-auto">Admin tạo form trong dashboard, học sinh nhận link và điền không cần đăng nhập.</p>
</div>
<div class="grid md:grid-cols-3 gap-gutter">
<?php if ($active_forms && mysqli_num_rows($active_forms) > 0) { ?>
    <?php while ($row = mysqli_fetch_assoc($active_forms)) {
        $link = "student/survey.php?token=" . urlencode($row["public_token"]);
    ?>
        <div class="bg-surface-container-lowest p-stack-lg rounded-2xl border border-outline-variant shadow-sm">
            <span class="material-symbols-outlined text-primary mb-stack-md text-3xl">assignment</span>
            <h3 class="font-headline-md text-headline-md mb-stack-sm"><?php echo h($row["title"]); ?></h3>
            <p class="text-body-sm text-on-surface-variant mb-stack-md"><?php echo h($row["target_group"] ?: "Tất cả học sinh"); ?></p>
            <a class="inline-flex bg-primary-container text-on-primary-container font-label-md px-stack-lg py-3 rounded-lg" href="<?php echo h($link); ?>">Mở form khảo sát</a>
        </div>
    <?php } ?>
<?php } else { ?>
    <div class="md:col-span-3 bg-surface-container-lowest p-stack-xl rounded-2xl border border-outline-variant text-center">
        <h3 class="font-headline-md text-headline-md mb-stack-sm">Chưa có form đang mở</h3>
        <p class="text-body-md text-on-surface-variant mb-stack-md">Đăng nhập quản trị để tạo form khảo sát đầu tiên và chia sẻ link cho học sinh.</p>
        <a class="inline-flex bg-primary-container text-on-primary-container font-label-md px-stack-xl py-4 rounded-lg" href="auth/login.php">Tạo form trong dashboard</a>
    </div>
<?php } ?>
</div>
</div>
</section>

<?php include __DIR__ . "/includes/landing-footer.php"; ?>
