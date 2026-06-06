<?php
$page_title = "Thêm trường học";
$page_heading = "Thêm trường học";
include __DIR__ . "/../../includes/admin-layout-start.php";

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $contact_email = trim($_POST["contact_email"] ?? "");
    $contact_phone = trim($_POST["contact_phone"] ?? "");
    $class_name = trim($_POST["class_name"] ?? "");
    $teacher_name = trim($_POST["teacher_name"] ?? "");
    $school_year = trim($_POST["school_year"] ?? "");
    $super_admin_id = intval($_POST["super_admin_id"] ?? 0);

    if ($name === "") {
        $error = "Vui lòng nhập tên trường.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO schools(name, address, contact_email, contact_phone) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $name, $address, $contact_email, $contact_phone);
        mysqli_stmt_execute($stmt);
        $school_id = mysqli_insert_id($conn);
        $class_id = 0;

        if ($class_name !== "") {
            $stmt = mysqli_prepare($conn, "INSERT INTO classes(school_id, name, teacher_name, school_year) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "isss", $school_id, $class_name, $teacher_name, $school_year);
            mysqli_stmt_execute($stmt);
            $class_id = mysqli_insert_id($conn);
        }

        if ($super_admin_id > 0) {
            $super_admin = fetch_one($conn, "SELECT id FROM admins WHERE id = $super_admin_id AND role = 'super_admin' LIMIT 1");
            if ($super_admin) {
                $stmt = mysqli_prepare($conn, "UPDATE admins SET school_id = ?, class_id = ? WHERE id = ? AND role = 'super_admin'");
                mysqli_stmt_bind_param($stmt, "iii", $school_id, $class_id, $super_admin_id);
                mysqli_stmt_execute($stmt);
            }
        }

        $message = "Đã thêm trường" . ($class_id > 0 ? ", tạo lớp" : "") . ($super_admin_id > 0 ? " và phân bổ Super Admin." : ".");
    }
}

$super_admins = mysqli_query(
    $conn,
    "SELECT a.id, a.username, a.full_name, s.name AS school_name, c.name AS class_name
     FROM admins a
     LEFT JOIN schools s ON s.id = a.school_id
     LEFT JOIN classes c ON c.id = a.class_id
     WHERE a.role = 'super_admin'
     ORDER BY a.username"
);
?>

<?php if ($message !== "") echo "<div class='success'>" . h($message) . "</div>"; ?>
<?php if ($error !== "") echo "<div class='error'>" . h($error) . "</div>"; ?>

<form method="POST" class="quick-form two-col">
    <input name="name" placeholder="Tên trường" required>
    <input name="address" placeholder="Địa chỉ">
    <input name="contact_email" placeholder="Email">
    <input name="contact_phone" placeholder="Số điện thoại">

    <div class="full form-divider">
        <strong>Tạo lớp đầu tiên</strong>
    </div>
    <input name="class_name" placeholder="Tên lớp, ví dụ: 10A1">
    <input name="teacher_name" placeholder="Giáo viên chủ nhiệm">
    <input name="school_year" placeholder="Năm học, ví dụ: 2025-2026">

    <div class="full form-divider">
        <strong>Phân bổ Super Admin quản lý</strong>
    </div>
    <select class="full" name="super_admin_id">
        <option value="0">Chọn tài khoản Super Admin</option>
        <?php while ($admin = mysqli_fetch_assoc($super_admins)) { ?>
            <option value="<?php echo intval($admin["id"]); ?>">
                <?php
                    $label = $admin["username"];
                    if (($admin["full_name"] ?? "") !== "") $label .= " - " . $admin["full_name"];
                    if (($admin["school_name"] ?? "") !== "") $label .= " (đang gắn: " . $admin["school_name"] . (($admin["class_name"] ?? "") !== "" ? " / " . $admin["class_name"] : "") . ")";
                    echo h($label);
                ?>
            </option>
        <?php } ?>
    </select>

    <button type="submit">Thêm trường và tạo lớp</button>
</form>

<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>