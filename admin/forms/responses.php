<?php
$page_title = "Câu trả lời khảo sát - EduSafe AI";
$page_heading = "Câu trả lời học sinh gửi về";
include __DIR__ . "/../../includes/admin-layout-start.php";

mysqli_query($conn, "ALTER TABLE surveys ADD COLUMN IF NOT EXISTS submitted_by VARCHAR(80) NULL AFTER form_id");

$id = intval($_GET["id"] ?? 0);
$where = $id > 0 ? "WHERE s.form_id = $id" : "";
$rows = mysqli_query(
    $conn,
    "SELECT s.*, f.title
     FROM surveys s
     LEFT JOIN survey_forms f ON f.id = s.form_id
     $where
     ORDER BY s.created_at DESC"
);
?>

<div class="table-wrap">
    <table>
        <tr>
            <th>ID</th>
            <th>Form</th>
            <th>Tài khoản nộp</th>
            <th>Mã HS</th>
            <th>Lớp</th>
            <th>An toàn</th>
            <th>Căng thẳng</th>
            <th>Nguy cơ</th>
            <th>Mức độ</th>
            <th>Ghi chú</th>
            <th>Thời gian nộp</th>
            <th>Thao tác</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($rows)) { ?>
            <tr>
                <td><?php echo intval($row["id"]); ?></td>
                <td><?php echo h($row["title"] ?? "Form cũ"); ?></td>
                <td><?php echo h($row["submitted_by"] ?: "Chưa ghi nhận"); ?></td>
                <td><?php echo h($row["student_code"]); ?></td>
                <td><?php echo h($row["class_name"]); ?></td>
                <td><?php echo h($row["safety_score"]); ?></td>
                <td><?php echo h($row["stress_score"]); ?></td>
                <td><?php echo h($row["risk_score"]); ?></td>
                <td><?php echo h($row["risk_level"]); ?></td>
                <td><?php echo h($row["note"]); ?></td>
                <td><?php echo h($row["created_at"]); ?></td>
                <td>
                    <div class="row-actions">
                        <form method="POST" action="delete-response.php" onsubmit="return confirm('Bạn chắc chắn muốn xóa câu trả lời khảo sát này?');">
                            <input type="hidden" name="id" value="<?php echo intval($row["id"]); ?>">
                            <input type="hidden" name="form_id" value="<?php echo intval($id); ?>">
                            <button class="action-button delete-action" type="submit">Xóa</button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>

<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
