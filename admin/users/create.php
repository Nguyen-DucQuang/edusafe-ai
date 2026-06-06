<?php
$page_title = "Tạo tài khoản";
$page_heading = "Tạo tài khoản";
include __DIR__ . "/../../includes/admin-layout-start.php";

global $conn;
ensure_admin_profile_columns($conn);

$current_role = $_SESSION["role"] ?? "";
$allowed_roles = manageable_roles($current_role);
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? "");
    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $raw_password = trim($_POST["password"] ?? "");
    $role = $_POST["role"] ?? "student";
    $school_id = intval($_POST["school_id"] ?? 0);
    $class_id = intval($_POST["class_id"] ?? 0);

    if (!in_array($role, $allowed_roles, true)) {
        $error = "Bạn không có quyền tạo vai trò này.";
    } elseif ($username === "" || $raw_password === "" || $email === "") {
        $error = "Vui lòng nhập username, email và mật khẩu.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email không hợp lệ.";
    } else {
        if ($class_id > 0 && $school_id <= 0) {
            $class = fetch_one($conn, "SELECT school_id FROM classes WHERE id = $class_id");
            $school_id = intval($class["school_id"] ?? 0);
        }
        $password = md5($raw_password);
        $stmt = mysqli_prepare($conn, "INSERT INTO admins(username, password, role, full_name, email, phone, school_id, class_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssssssii", $username, $password, $role, $full_name, $email, $phone, $school_id, $class_id);
        if (mysqli_stmt_execute($stmt)) {
            echo "<div class='success'>Đã tạo tài khoản.</div>";
        } else {
            $error = "Lỗi tạo tài khoản: " . mysqli_error($conn);
        }
    }
}

$schools = mysqli_query($conn, "SELECT id, name FROM schools ORDER BY name");
$classes = mysqli_query($conn, "SELECT c.id, c.name, s.name AS school_name FROM classes c LEFT JOIN schools s ON s.id = c.school_id ORDER BY s.name, c.name");
?>

<?php if ($error !== "") echo "<div class='error'>" . h($error) . "</div>"; ?>

<form method="POST" class="quick-form two-col">
    <input name="username" placeholder="Username" required>
    <input name="full_name" placeholder="Họ tên hiển thị">
    <input name="email" type="email" placeholder="Email" required>
    <input name="phone" placeholder="Số điện thoại">
    <input name="password" placeholder="Mật khẩu" required>
    <select name="role">
        <?php foreach ($allowed_roles as $role) { ?>
            <option value="<?php echo h($role); ?>"><?php echo h(role_label($role)); ?></option>
        <?php } ?>
    </select>
    <select name="school_id">
        <option value="0">Chọn trường học</option>
        <?php while ($school = mysqli_fetch_assoc($schools)) { ?>
            <option value="<?php echo intval($school["id"]); ?>"><?php echo h($school["name"]); ?></option>
        <?php } ?>
    </select>
    <select name="class_id">
        <option value="0">Chọn lớp học</option>
        <?php while ($class = mysqli_fetch_assoc($classes)) { ?>
            <option value="<?php echo intval($class["id"]); ?>">
                <?php echo h(($class["school_name"] ? $class["school_name"] . " - " : "") . $class["name"]); ?>
            </option>
        <?php } ?>
    </select>
    <button type="submit">Tạo tài khoản</button>
</form>

<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
