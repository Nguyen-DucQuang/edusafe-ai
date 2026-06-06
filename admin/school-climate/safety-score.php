<?php
$page_title = "Class Harmony Score";
$page_heading = "Class Harmony Score và tín hiệu xung đột";
include __DIR__ . "/../../includes/admin-layout-start.php";

$rows = [
    ["class_name" => "Lớp 10A - Tiết 3", "score" => 72, "conflict" => "Thấp"],
    ["class_name" => "Lớp 11B - Tiết 2", "score" => 66, "conflict" => "Trung bình"],
    ["class_name" => "Lớp 12C - Tiết 4", "score" => 61, "conflict" => "Trung bình"],
];
?>
<div class="table-wrap">
    <table>
        <tr><th>Lớp/Tiết</th><th>Class Harmony Score</th><th>Conflict Signal</th><th>Nhận định</th></tr>
        <?php foreach ($rows as $row) { ?>
            <tr>
                <td><?php echo h($row["class_name"]); ?></td>
                <td><?php echo h($row["score"]); ?>%</td>
                <td><?php echo h($row["conflict"]); ?></td>
                <td><?php echo h($row["score"] >= 70 ? "Tương tác lớp khá ổn định" : "Cần theo dõi cử chỉ xung đột và khoảng cách nhóm"); ?></td>
            </tr>
        <?php } ?>
    </table>
</div>
<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
