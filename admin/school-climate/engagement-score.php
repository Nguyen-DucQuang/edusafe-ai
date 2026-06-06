<?php
$page_title = "Engagement Score";
$page_heading = "Engagement Score từ cử chỉ lớp học";
include __DIR__ . "/../../includes/admin-layout-start.php";

$rows = [
    ["class_name" => "Lớp 10A - Tiết 3", "score" => 81, "note" => "Nhiều học sinh giơ tay và tương tác nhóm ổn định"],
    ["class_name" => "Lớp 11B - Tiết 2", "score" => 69, "note" => "Tương tác vừa phải, có một số nhóm ít tham gia"],
    ["class_name" => "Lớp 12C - Tiết 4", "score" => 58, "note" => "Cần tăng hoạt động nhóm và phản hồi trực tiếp"],
];
?>
<div class="mini-chart enhanced">
    <?php foreach ($rows as $row) { ?>
        <div class="bar-row">
            <span><?php echo h($row["class_name"]); ?></span>
            <div class="bar-track"><div class="bar-fill" style="width:<?php echo intval($row["score"]); ?>%"></div></div>
            <strong><?php echo h($row["score"]); ?>%</strong>
        </div>
        <p class="metric-note"><?php echo h($row["note"]); ?></p>
    <?php } ?>
</div>
<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
