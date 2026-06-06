<?php
$page_title = "Tài khoản";
$page_heading = "Danh sách tài khoản";
include __DIR__ . "/../../includes/admin-layout-start.php";

global $conn;
ensure_admin_profile_columns($conn);

$rows = mysqli_query(
    $conn,
    "SELECT a.id, a.username, a.email, a.phone, a.role, a.full_name, s.name AS school_name, c.name AS class_name
     FROM admins a
     LEFT JOIN schools s ON s.id = a.school_id
     LEFT JOIN classes c ON c.id = a.class_id
     ORDER BY a.id DESC"
);
$current_username = $_SESSION["admin"] ?? "";
$current_role = $_SESSION["role"] ?? "";
$display_id = 1;
?>

<a class="button-link" href="create.php"><span class="material-symbols-outlined button-icon">person_add</span>Tạo tài khoản</a>

<div class="table-wrap">
    <table>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Liên hệ</th>
            <th>Họ tên hiển thị</th>
            <th>Vai trò</th>
            <th>Trường/Lớp</th>
            <th>Thao tác</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($rows)) {
            $can_manage = can_manage_account($current_role, $current_username, $row["role"], $row["username"]);
        ?>
            <tr>
                <td><?php echo $display_id++; ?></td>
                <td><?php echo h($row["username"]); ?></td>
                <td>
                    <?php echo h($row["email"] ?: "-"); ?><br>
                    <small><?php echo h($row["phone"] ?: "Chưa có số điện thoại"); ?></small>
                </td>
                <td><?php echo h($row["full_name"] ?: "-"); ?></td>
                <td><?php echo h(role_label($row["role"])); ?></td>
                <td>
                    <strong><?php echo h($row["school_name"] ?: "Chưa gắn trường"); ?></strong><br>
                    <small><?php echo h($row["class_name"] ?: "Chưa gắn lớp"); ?></small>
                </td>
                <td>
                    <div class="row-actions">
                        <?php if ($can_manage) { ?>
                            <a class="action-button edit-action" href="edit.php?id=<?php echo intval($row["id"]); ?>">Sửa</a>
                            <form method="POST" action="delete.php" onsubmit="return confirm('Bạn chắc chắn muốn xóa tài khoản này?');">
                                <input type="hidden" name="id" value="<?php echo intval($row["id"]); ?>">
                                <button class="action-button delete-action" type="submit">Xóa</button>
                            </form>
                        <?php } else { ?>
                            <span class="action-button disabled-action">Không thể sửa/xóa</span>
                        <?php } ?>
                    </div>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>

<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
