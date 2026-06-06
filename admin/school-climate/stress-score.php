<?php
$page_title = "Attention Score";
$page_heading = "Attention Score từ tư thế và hành vi";
include __DIR__ . "/../../includes/admin-layout-start.php";

$rows = [
    ["class_name" => "Lớp 10A - Tiết 3", "score" => 64, "risk" => "Một số dấu hiệu cúi đầu lâu"],
    ["class_name" => "Lớp 11B - Tiết 2", "score" => 71, "risk" => "Đa số hướng về hoạt động lớp"],
    ["class_name" => "Lớp 12C - Tiết 4", "score" => 55, "risk" => "Tăng dấu hiệu gục bàn và ít chuyển động"],
];
?>
<div class="mini-chart enhanced">
    <?php foreach ($rows as $row) { ?>
        <div class="bar-row">
            <span><?php echo h($row["class_name"]); ?></span>
            <div class="bar-track"><div class="bar-fill <?php echo $row["score"] < 60 ? "danger-fill" : ""; ?>" style="width:<?php echo intval($row["score"]); ?>%"></div></div>
            <strong><?php echo h($row["score"]); ?>%</strong>
        </div>
        <p class="metric-note"><?php echo h($row["risk"]); ?></p>
    <?php } ?>
</div>
<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
