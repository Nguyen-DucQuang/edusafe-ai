<?php
$page_title = "Hồ sơ tài khoản";
$page_heading = "Cập nhật thông tin tài khoản";
include __DIR__ . "/../../includes/admin-layout-start.php";

global $conn;
ensure_admin_profile_columns($conn);

$current_username = $_SESSION["admin"] ?? "";
$current_role = $_SESSION["role"] ?? "admin";
$account_id = current_account_id($conn, $current_username);
$account = fetch_one($conn, "SELECT * FROM admins WHERE id = $account_id");
$error = "";

if (!$account) {
    echo "<div class='error'>Không tìm thấy tài khoản hiện tại.</div>";
    include __DIR__ . "/../../includes/admin-layout-end.php";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? ($account["username"] ?? ""));
    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $background_path = $account["profile_background"] ?? "";

    if ($current_role !== "admin") {
        $username = $account["username"] ?? "";
    }

    if ($username === "") {
        $error = "Tên đăng nhập không được để trống.";
    } elseif ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email không hợp lệ.";
    } elseif ($username !== ($account["username"] ?? "")) {
        $safe_username = mysqli_real_escape_string($conn, $username);
        $existing = fetch_one($conn, "SELECT id FROM admins WHERE username = '$safe_username' AND id <> $account_id LIMIT 1");
        if ($existing) {
            $error = "Tên đăng nhập đã được sử dụng.";
        }
    }

    if ($error === "") {
        $uploaded_background = save_profile_background_upload($_FILES["profile_background"] ?? null);
        if ($uploaded_background === false) {
            $error = "Ảnh nền không hợp lệ. Vui lòng chọn ảnh JPG, PNG hoặc WEBP dưới 3MB.";
        } elseif ($uploaded_background !== "") {
            $background_path = $uploaded_background;
        }
    }

    if ($error === "") {
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE admins SET username = ?, full_name = ?, email = ?, phone = ?, profile_background = ? WHERE id = ?"
        );
        mysqli_stmt_bind_param($stmt, "sssssi", $username, $full_name, $email, $phone, $background_path, $account_id);
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION["admin"] = $username;
            $current_username = $username;
            echo "<div class='success'>Đã cập nhật thông tin tài khoản.</div>";
            $account = fetch_one($conn, "SELECT * FROM admins WHERE id = $account_id");
        } else {
            $error = "Lỗi cập nhật: " . mysqli_error($conn);
        }
    }
}

$background_url = trim($account["profile_background"] ?? "");
?>

<?php if ($error !== "") echo "<div class='error'>" . h($error) . "</div>"; ?>

<section class="profile-panel">
    <div class="profile-cover-preview" <?php if ($background_url !== "") { ?>style="background-image: url('<?php echo h(app_url($background_url)); ?>');"<?php } ?>>
        <div>
            <strong><?php echo h(($account["full_name"] ?? "") ?: ($account["username"] ?? "")); ?></strong>
            <span><?php echo h(role_label($current_role)); ?></span>
        </div>
    </div>

    <form method="POST" enctype="multipart/form-data" class="quick-form two-col profile-form">
        <label>
            <span>Tên đăng nhập</span>
            <input name="username" value="<?php echo h($account["username"] ?? ""); ?>" <?php echo $current_role !== "admin" ? "readonly" : ""; ?> required>
        </label>
        <label>
            <span>Họ tên hiển thị</span>
            <input name="full_name" value="<?php echo h($account["full_name"] ?? ""); ?>" placeholder="Họ tên hiển thị">
        </label>
        <label>
            <span>Email</span>
            <input name="email" type="email" value="<?php echo h($account["email"] ?? ""); ?>" placeholder="Email">
        </label>
        <label>
            <span>Số điện thoại</span>
            <input name="phone" value="<?php echo h($account["phone"] ?? ""); ?>" placeholder="Số điện thoại">
        </label>
        <label class="full-row">
            <span>Ảnh nền tài khoản</span>
            <input name="profile_background" type="file" accept="image/png,image/jpeg,image/webp">
        </label>
        <button type="submit">Lưu thông tin</button>
    </form>
</section>

<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
