<?php
$page_title = "Gesture Trend";
$page_heading = "Xu hướng khí hậu lớp học theo tiết";
include __DIR__ . "/../../includes/admin-layout-start.php";

$rows = [
    ["time_label" => "2026-06-03 - Tiết 3", "class_name" => "Lớp 10A", "participation" => 78, "attention" => 64, "harmony" => 72, "conflict" => "Thấp", "isolation" => "Trung bình"],
    ["time_label" => "2026-06-03 - Tiết 2", "class_name" => "Lớp 11B", "participation" => 70, "attention" => 71, "harmony" => 66, "conflict" => "Trung bình", "isolation" => "Thấp"],
    ["time_label" => "2026-06-02 - Tiết 4", "class_name" => "Lớp 12C", "participation" => 59, "attention" => 55, "harmony" => 61, "conflict" => "Trung bình", "isolation" => "Trung bình"],
];
?>
<div class="table-wrap">
    <table>
        <tr>
            <th>Thời điểm</th>
            <th>Lớp</th>
            <th>Participation</th>
            <th>Attention</th>
            <th>Harmony</th>
            <th>Conflict</th>
            <th>Isolation</th>
        </tr>
        <?php foreach ($rows as $row) { ?>
            <tr>
                <td><?php echo h($row["time_label"]); ?></td>
                <td><?php echo h($row["class_name"]); ?></td>
                <td><?php echo h($row["participation"]); ?>%</td>
                <td><?php echo h($row["attention"]); ?>%</td>
                <td><?php echo h($row["harmony"]); ?>%</td>
                <td><?php echo h($row["conflict"]); ?></td>
                <td><?php echo h($row["isolation"]); ?></td>
            </tr>
        <?php } ?>
    </table>
</div>
<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
