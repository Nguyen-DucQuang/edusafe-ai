<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

global $conn;

$page_title = "Quên mật khẩu - EduSafe AI";
include __DIR__ . "/../includes/header.php";

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($username === "" || $email === "") {
        $error = "Vui lòng nhập username và email đã đăng ký.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email không hợp lệ.";
    } else {
        $account = find_admin_account($conn, $username, $email);
        if (!$account) {
            $error = "Không tìm thấy tài khoản khớp với username và email này.";
        } else {
            $role = $account["role"] ?? "";
            $stmt = mysqli_prepare($conn, "INSERT INTO password_reset_requests(username, email, role) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sss", $username, $email, $role);

            if (mysqli_stmt_execute($stmt)) {
                notify_role_accounts(
                    $conn,
                    "admin",
                    "Yêu cầu đổi mật khẩu",
                    "Tài khoản $username đã gửi yêu cầu đổi mật khẩu. Vui lòng vào mục Thông báo để tạo mật khẩu tạm và gửi qua email: $email."
                );
                $message = "Yêu cầu đã được gửi tới Admin. Vui lòng chờ Admin xác nhận và gửi mật khẩu qua email.";
            } else {
                $error = "Không thể gửi yêu cầu: " . mysqli_error($conn);
            }
        }
    }
}
?>
<main class="auth-shell">
    <section class="auth-hero">
        <div class="auth-brand">
            <img src="<?php echo h(app_url('img/logoedusafe.png')); ?>" alt="Logo EduSafe AI">
            <div>
                <h2>EduSafe AI</h2>
                <p>Khôi phục truy cập an toàn cho tài khoản</p>
            </div>
        </div>

        <h2>Gửi yêu cầu đổi mật khẩu đến Admin.</h2>
        <p>
            Nhập đúng username và email đã đăng ký. Hệ thống sẽ tạo yêu cầu, thông báo tới Admin và Admin sẽ gửi mật khẩu tạm
            qua email của bạn.
        </p>

        <div class="auth-badges">
            <span>Xác minh qua email</span>
            <span>Yêu cầu chuyển đến Admin</span>
            <span>Mật khẩu tạm thời</span>
        </div>
    </section>

    <section class="auth-card">
        <h1>Quên mật khẩu</h1>
        <p>Nhập thông tin để gửi yêu cầu khôi phục.</p>
        <?php if ($message !== "") echo "<div class='success'>" . h($message) . "</div>"; ?>
        <?php if ($error !== "") echo "<div class='error'>" . h($error) . "</div>"; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email đã đăng ký" required>
            <button type="submit">Gửi yêu cầu đổi mật khẩu</button>
        </form>
        <div class="auth-links">
            <a href="login.php">Quay lại đăng nhập</a>
        </div>
        <div class="auth-inline-note">Sau khi Admin xử lý, mật khẩu tạm sẽ được gửi vào email bạn nhập ở trên.</div>
    </section>
</main>
<?php include __DIR__ . "/../includes/footer.php"; ?>
