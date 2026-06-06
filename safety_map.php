<?php
include "includes/user-auth-check.php";
include "config.php";

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $class_name = trim($_POST["class_name"] ?? "");
    $area = $_POST["area"] ?? "";
    $reason = trim($_POST["reason"] ?? "");

    $stmt = mysqli_prepare($conn, "INSERT INTO area_marks (class_name, area, reason) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $class_name, $area, $reason);

    if (mysqli_stmt_execute($stmt)) {
        $message = "Đã ghi nhận khu vực không an toàn.";
    } else {
        $error = "Lỗi: " . mysqli_error($conn);
    }
}

$areas = mysqli_query(
    $conn,
    "SELECT area, COUNT(*) AS total
     FROM (
        SELECT area FROM area_marks
        UNION ALL
        SELECT area FROM reports
     ) AS all_areas
     GROUP BY area
     ORDER BY total DESC"
);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bản đồ an toàn học đường</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Bản đồ an toàn</h1>
    <p>Đánh dấu khu vực trong trường mà bạn cảm thấy không an toàn.</p>

    <?php if ($message != "") echo "<div class='success'>$message</div>"; ?>
    <?php if ($error != "") echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
        <input type="text" name="class_name" placeholder="Lớp" required>

        <select name="area">
            <option>Nhà vệ sinh</option>
            <option>Hành lang</option>
            <option>Sân sau</option>
            <option>Khu vực gửi xe</option>
            <option>Cầu thang</option>
            <option>Sân thể thao</option>
            <option>Lớp học</option>
            <option>Khác</option>
        </select>

        <textarea name="reason" placeholder="Vì sao bạn cảm thấy khu vực này không an toàn?"></textarea>
        <button type="submit">Gửi đánh dấu</button>
    </form>

    <h2>Heatmap rủi ro</h2>
    <?php while ($row = mysqli_fetch_assoc($areas)) {
        $width = min(100, intval($row["total"]) * 18);
    ?>
        <div class="heat-row">
            <div class="heat-label"><?php echo htmlspecialchars($row["area"]); ?></div>
            <div class="heat-track">
                <div class="heat-fill" style="width: <?php echo $width; ?>%;"></div>
            </div>
            <div class="heat-count"><?php echo htmlspecialchars($row["total"]); ?></div>
        </div>
    <?php } ?>

    <a href="index.php">Quay lại khảo sát</a>
</div>

</body>
</html>
