<?php
$page_title = "Sửa tài khoản";
$page_heading = "Sửa thông tin tài khoản";
include __DIR__ . "/../../includes/admin-layout-start.php";

global $conn;
ensure_admin_profile_columns($conn);

$id = intval($_GET["id"] ?? 0);
$current_username = $_SESSION["admin"] ?? "";
$current_role = $_SESSION["role"] ?? "";
$allowed_roles = manageable_roles($current_role);
$user = fetch_one($conn, "SELECT * FROM admins WHERE id = $id");
$error = "";

if (!$user || !can_manage_account($current_role, $current_username, $user["role"], $user["username"])) {
    echo "<div class='error'>Bạn không có quyền sửa tài khoản này.</div>";
    include __DIR__ . "/../../includes/admin-layout-end.php";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? "");
    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $role = $_POST["role"] ?? $user["role"];
    $school_id = intval($_POST["school_id"] ?? 0);
    $class_id = intval($_POST["class_id"] ?? 0);
    $background_path = $user["profile_background"] ?? "";

    if (($user["role"] ?? "") !== "admin") {
        $username = $user["username"] ?? "";
    }

    if (!in_array($role, $allowed_roles, true)) {
        $error = "Bạn không có quyền gắn vai trò này.";
    } elseif ($username === "" || $email === "") {
        $error = "Username và email không được để trống.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email không hợp lệ.";
    } elseif ($username !== ($user["username"] ?? "")) {
        $safe_username = mysqli_real_escape_string($conn, $username);
        $existing = fetch_one($conn, "SELECT id FROM admins WHERE username = '$safe_username' AND id <> $id LIMIT 1");
        if ($existing) {
            $error = "Username đã được sử dụng.";
        }
    } else {
        $uploaded_background = save_profile_background_upload($_FILES["profile_background"] ?? null);
        if ($uploaded_background === false) {
            $error = "Ảnh nền không hợp lệ. Vui lòng chọn ảnh JPG, PNG hoặc WEBP dưới 3MB.";
        } elseif ($uploaded_background !== "") {
            $background_path = $uploaded_background;
        }
    }

    if ($error === "") {
        if ($class_id > 0 && $school_id <= 0) {
            $class = fetch_one($conn, "SELECT school_id FROM classes WHERE id = $class_id");
            $school_id = intval($class["school_id"] ?? 0);
        }
        if (trim($_POST["password"] ?? "") !== "") {
            $password = md5($_POST["password"]);
            $stmt = mysqli_prepare($conn, "UPDATE admins SET username = ?, role = ?, full_name = ?, email = ?, phone = ?, school_id = ?, class_id = ?, profile_background = ?, password = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "sssssiissi", $username, $role, $full_name, $email, $phone, $school_id, $class_id, $background_path, $password, $id);
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE admins SET username = ?, role = ?, full_name = ?, email = ?, phone = ?, school_id = ?, class_id = ?, profile_background = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "sssssiisi", $username, $role, $full_name, $email, $phone, $school_id, $class_id, $background_path, $id);
        }
        if (mysqli_stmt_execute($stmt)) {
            echo "<div class='success'>Đã cập nhật.</div>";
            $user = fetch_one($conn, "SELECT * FROM admins WHERE id = $id");
        } else {
            $error = "Lỗi cập nhật: " . mysqli_error($conn);
        }
    }
}

$schools = mysqli_query($conn, "SELECT id, name FROM schools ORDER BY name");
$classes = mysqli_query($conn, "SELECT c.id, c.name, s.name AS school_name FROM classes c LEFT JOIN schools s ON s.id = c.school_id ORDER BY s.name, c.name");
?>

<?php if ($error !== "") echo "<div class='error'>" . h($error) . "</div>"; ?>

<form method="POST" enctype="multipart/form-data" class="quick-form two-col profile-form">
    <label>
        <span>Tên đăng nhập</span>
        <input name="username" value="<?php echo h($user["username"] ?? ""); ?>" <?php echo ($user["role"] ?? "") !== "admin" ? "readonly" : ""; ?> required>
    </label>
    <label>
        <span>Họ tên hiển thị</span>
        <input name="full_name" value="<?php echo h($user["full_name"] ?? ""); ?>" placeholder="Họ tên hiển thị">
    </label>
    <label>
        <span>Email</span>
        <input name="email" type="email" value="<?php echo h($user["email"] ?? ""); ?>" placeholder="Email" required>
    </label>
    <label>
        <span>Số điện thoại</span>
        <input name="phone" value="<?php echo h($user["phone"] ?? ""); ?>" placeholder="Số điện thoại">
    </label>
    <label>
        <span>Mật khẩu mới nếu cần</span>
        <input name="password" placeholder="Mật khẩu mới nếu cần">
    </label>
    <select name="role">
        <?php foreach ($allowed_roles as $role) { ?>
            <option value="<?php echo h($role); ?>" <?php if (($user["role"] ?? "") === $role) echo "selected"; ?>>
                <?php echo h(role_label($role)); ?>
            </option>
        <?php } ?>
    </select>
    <select name="school_id">
        <option value="0">Chọn trường học</option>
        <?php while ($school = mysqli_fetch_assoc($schools)) { ?>
            <option value="<?php echo intval($school["id"]); ?>" <?php echo intval($user["school_id"] ?? 0) === intval($school["id"]) ? "selected" : ""; ?>>
                <?php echo h($school["name"]); ?>
            </option>
        <?php } ?>
    </select>
    <select name="class_id">
        <option value="0">Chọn lớp học</option>
        <?php while ($class = mysqli_fetch_assoc($classes)) { ?>
            <option value="<?php echo intval($class["id"]); ?>" <?php echo intval($user["class_id"] ?? 0) === intval($class["id"]) ? "selected" : ""; ?>>
                <?php echo h(($class["school_name"] ? $class["school_name"] . " - " : "") . $class["name"]); ?>
            </option>
        <?php } ?>
    </select>
    <label class="full-row">
        <span>Ảnh nền tài khoản</span>
        <input name="profile_background" type="file" accept="image/png,image/jpeg,image/webp">
    </label>
    <button type="submit">Lưu</button>
</form>

<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
