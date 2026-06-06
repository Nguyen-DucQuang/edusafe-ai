<?php
include "session_config.php";
session_start();
include "config.php";

if (!isset($_SESSION["admin"])) {
    header("Location: admin_login.php");
    exit;
}

$class_name = trim($_GET["class_name"] ?? "");
$where = "";
if ($class_name != "") {
    $safe_class = mysqli_real_escape_string($conn, $class_name);
    $where = "WHERE class_name = '$safe_class'";
}

$summary = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT
        COUNT(*) AS total,
        ROUND(AVG(safety_score), 1) AS safety_avg,
        ROUND(AVG(stress_score), 1) AS stress_avg,
        ROUND(AVG(respect_score), 1) AS respect_avg,
        ROUND(AVG(risk_score), 1) AS risk_avg
     FROM surveys $where"
));

$reports_total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM reports $where"))["total"];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Báo cáo phụ huynh</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">
    <div class="dashboard-header">
        <div>
            <h1>Báo cáo tổng quan cho phụ huynh</h1>
            <p>Báo cáo không hiển thị dữ liệu nhạy cảm cá nhân.</p>
        </div>
        <a class="logout" href="admin_dashboard.php">Quay lại Dashboard</a>
    </div>

    <form class="filter-form" method="GET">
        <input type="text" name="class_name" placeholder="Nhập lớp cần xem, ví dụ 10A1" value="<?php echo htmlspecialchars($class_name); ?>">
        <button type="submit">Xem báo cáo</button>
    </form>

    <div class="cards">
        <div class="card"><h3>Số khảo sát</h3><p><?php echo intval($summary["total"]); ?></p></div>
        <div class="card"><h3>An toàn TB</h3><p><?php echo $summary["safety_avg"] ?? 0; ?></p></div>
        <div class="card"><h3>Căng thẳng TB</h3><p><?php echo $summary["stress_avg"] ?? 0; ?></p></div>
        <div class="card"><h3>Điểm nguy cơ TB</h3><p><?php echo $summary["risk_avg"] ?? 0; ?></p></div>
    </div>

    <h2>Thông điệp gửi phụ huynh</h2>
    <div class="notice">
        Nhà trường đang theo dõi mức độ an toàn, căng thẳng và sự tôn trọng trong lớp học.
        Trong kỳ báo cáo này có <?php echo intval($reports_total); ?> phản ánh liên quan.
        Phụ huynh nên đồng hành bằng cách lắng nghe con, quan sát thay đổi cảm xúc và phối hợp với giáo viên khi cần.
    </div>
</div>

</body>
</html>
