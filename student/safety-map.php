<?php
require_once __DIR__ . "/../includes/user-auth-check.php";
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $class_name = trim($_POST["class_name"] ?? "");
    $area = trim($_POST["area"] ?? "");
    $reason = trim($_POST["reason"] ?? "");
    $stmt = mysqli_prepare($conn, "INSERT INTO area_marks(class_name, area, reason) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $class_name, $area, $reason);
    mysqli_stmt_execute($stmt);
    $message = "Đã ghi nhận khu vực bạn cảm thấy không an toàn.";
}
$page_title = "Đánh dấu khu vực không an toàn";
include __DIR__ . "/../includes/header.php";
?>
<main class="container">
    <h1>Bản đồ an toàn</h1>
    <p>Đánh dấu khu vực trong trường khiến bạn cảm thấy không an toàn.</p>
    <?php if ($message) echo "<div class='success'>" . h($message) . "</div>"; ?>
    <form method="POST">
        <input type="text" name="class_name" placeholder="Lớp">
        <select name="area"><option>Hành lang</option><option>Sân trường</option><option>Nhà vệ sinh</option><option>Cầu thang</option><option>Khu gửi xe</option><option>Khác</option></select>
        <textarea name="reason" placeholder="Lý do / mô tả"></textarea>
        <button type="submit">Gửi đánh dấu</button>
    </form>
</main>
<?php include __DIR__ . "/../includes/footer.php"; ?>
