<?php
$page_title = "Danh sách form khảo sát - EduSafe AI";
$page_heading = "Form khảo sát";
include __DIR__ . "/../../includes/admin-layout-start.php";

$current_role = $_SESSION["role"] ?? "admin";
$is_member = $current_role === "student";
$can_create_form = in_array($current_role, ["admin", "super_admin"], true);
$status_filter = $is_member ? "WHERE f.status = 'active'" : "";

$forms = mysqli_query(
    $conn,
    "SELECT f.*, COUNT(s.id) AS responses, ROUND(AVG(s.risk_score),1) AS risk_avg
     FROM survey_forms f
     LEFT JOIN surveys s ON s.form_id = f.id
     $status_filter
     GROUP BY f.id
     ORDER BY f.created_at DESC"
);
$display_id = 1;
?>

<?php if ($can_create_form) { ?>
    <div class="header-actions">
        <a class="button-link" href="create.php"><?php echo h(tr_text("Tạo form mới", "Create new form")); ?></a>
    </div>
<?php } ?>

<div class="table-wrap">
    <table>
        <tr>
            <th>ID</th>
            <th><?php echo h(tr_text("Tên form", "Form name")); ?></th>
            <th><?php echo h(tr_text("Nhóm/Lớp", "Group/Class")); ?></th>
            <th><?php echo h(tr_text("Trạng thái", "Status")); ?></th>
            <th><?php echo h(tr_text("Thời gian tạo", "Created at")); ?></th>
            <?php if (!$is_member) { ?>
                <th><?php echo h(tr_text("Người tạo", "Created by")); ?></th>
                <th><?php echo h(tr_text("Lượt gửi", "Submissions")); ?></th>
                <th><?php echo h(tr_text("Nguy cơ TB", "Avg risk")); ?></th>
            <?php } ?>
            <th><?php echo h(tr_text("Thao tác", "Actions")); ?></th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($forms)) { ?>
            <tr>
                <td><?php echo $display_id++; ?></td>
                <td><?php echo h($row["title"]); ?></td>
                <td><?php echo h($row["target_group"]); ?></td>
                <td><?php echo h($row["status"]); ?></td>
                <td><?php echo h($row["created_at"]); ?></td>
                <?php if (!$is_member) { ?>
                    <td><?php echo h($row["created_by"] ?: "Chưa ghi nhận"); ?></td>
                    <td><?php echo intval($row["responses"]); ?></td>
                    <td><?php echo h($row["risk_avg"] ?? 0); ?></td>
                <?php } ?>
                <td>
                    <div class="row-actions">
                        <?php if ($is_member) { ?>
                            <a class="action-button edit-action" href="<?php echo h(app_url('student/survey.php?token=' . $row["public_token"])); ?>"><?php echo h(tr_text("Điền form", "Fill form")); ?></a>
                        <?php } else { ?>
                            <a class="action-button edit-action" href="share.php?id=<?php echo intval($row["id"]); ?>"><?php echo h(tr_text("Chia sẻ", "Share")); ?></a>
                            <a class="action-button edit-action" href="edit.php?id=<?php echo intval($row["id"]); ?>"><?php echo h(tr_text("Sửa", "Edit")); ?></a>
                            <a class="action-button edit-action" href="responses.php?id=<?php echo intval($row["id"]); ?>"><?php echo h(tr_text("Câu trả lời", "Responses")); ?></a>
                            <form method="POST" action="delete.php" onsubmit="return confirm('Bạn chắc chắn muốn xóa form khảo sát này? Tất cả câu trả lời thuộc form cũng sẽ bị xóa.');">
                                <input type="hidden" name="id" value="<?php echo intval($row["id"]); ?>">
                                <button class="action-button delete-action" type="submit"><?php echo h(tr_text("Xóa", "Delete")); ?></button>
                            </form>
                        <?php } ?>
                    </div>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>

<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
