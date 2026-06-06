<?php
require_once __DIR__ . "/../session_config.php";
session_start();
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

global $conn;

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = md5($_POST["password"] ?? "");

    $stmt = mysqli_prepare($conn, "SELECT username, role FROM admins WHERE username = ? AND password = ?");
    mysqli_stmt_bind_param($stmt, "ss", $username, $password);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {
        $admin = mysqli_fetch_assoc($result);
        $_SESSION["admin"] = $admin["username"];
        $_SESSION["role"] = $admin["role"] ?: "admin";
        $redirect_after_login = $_SESSION["redirect_after_login"] ?? "";
        unset($_SESSION["redirect_after_login"]);
        if ($redirect_after_login !== "" && strpos($redirect_after_login, "/") === 0) {
            header("Location: " . $redirect_after_login);
            exit;
        }
        header("Location: ../admin/dashboard.php");
        exit;
    }

    $error = "Sai tài khoản hoặc mật khẩu.";
}

$page_title = "Đăng nhập - EduSafe AI";
include __DIR__ . "/../includes/header.php";
$logo_version = @filemtime(__DIR__ . "/../img/logoedusafe.png") ?: time();
?>

<main class="auth-shell login-page">
    <section class="auth-card">
        <div class="login-brand">
            <img src="<?php echo h(app_url('img/logoedusafe.png?v=' . $logo_version)); ?>" alt="Logo EduSafe AI">
            <h2>EduSafe AI</h2>
        </div>
        <h1>Đăng nhập</h1>
        <p>Nhập thông tin tài khoản để tiếp tục.</p>
        <?php if ($error != "") echo "<div class='error'>" . h($error) . "</div>"; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Tên đăng nhập" required>
            <input type="password" name="password" placeholder="Mật khẩu" required>
            <button type="submit">Đăng nhập</button>
        </form>
        <div class="auth-links">
            <a href="../index.php">Quay lại trang chủ</a>
            <a href="forgot-password.php">Quên mật khẩu?</a>
        </div>
    </section>
</main>

<?php include __DIR__ . "/../includes/footer.php"; ?>
