<?php
$page_title = "Phân quyền";
$page_heading = "Phân quyền Admin / Super Admin / Member";
include __DIR__ . "/../../includes/admin-layout-start.php";
?>

<div class="table-wrap">
    <table>
        <tr>
            <th>Vai trò</th>
            <th>Cấp bậc</th>
            <th>Quyền</th>
        </tr>
        <tr>
            <td>Admin</td>
            <td>Cao nhất</td>
            <td>Quản lý toàn bộ hệ thống, bao gồm tài khoản, trường học và khí hậu lớp học.</td>
        </tr>
        <tr>
            <td>Super Admin</td>
            <td>Trung gian</td>
            <td>Vào bảng điều khiển và các module quản trị được cấp, không có Tài khoản, Trường học và Khí hậu lớp học.</td>
        </tr>
        <tr>
            <td>Member</td>
            <td>Thành viên</td>
            <td>Có các module giống Super Admin, nhưng trong Form khảo sát chỉ được xem danh sách form và điền form, không được tạo, sửa, chia sẻ, xóa hoặc xem phản hồi quản trị.</td>
        </tr>
    </table>
</div>

<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
