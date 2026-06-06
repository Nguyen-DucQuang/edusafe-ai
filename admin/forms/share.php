<?php
$page_title = "Chia sẻ form - EduSafe AI";
$page_heading = "Tạo link form gửi cho học sinh";
include __DIR__ . "/../../includes/admin-layout-start.php";

$id = intval($_GET["id"] ?? 0);
$form = fetch_one($conn, "SELECT * FROM survey_forms WHERE id = $id");
$link = full_url("student/survey.php?token=" . ($form["public_token"] ?? ""));
?>
<div class="module-card">
    <h3><?php echo h($form["title"] ?? "Form khảo sát"); ?></h3>
    <p>Sao chép link này gửi cho học sinh. Học sinh điền không cần đăng nhập.</p>
    <div class="link-box"><?php echo h($link); ?></div>
    <a class="button-link" href="<?php echo h($link); ?>" target="_blank">Mở form public</a>
    <a class="button-link" href="responses.php?id=<?php echo intval($id); ?>">Xem câu trả lời</a>
</div>
<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
