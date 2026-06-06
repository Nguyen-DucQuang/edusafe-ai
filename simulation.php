<?php
include "includes/user-auth-check.php";
include "config.php";

$message = "";
$score = null;
$feedback = "";

$choices = [
    "Báo cho giáo viên hoặc người lớn đáng tin cậy, đồng thời hỏi thăm bạn bị ảnh hưởng." => [95, "Rất tốt. Bạn vừa bảo vệ người bị ảnh hưởng, vừa đưa sự việc đến người có trách nhiệm."],
    "Nhắn riêng hỏi bạn ấy có ổn không và rủ thêm một bạn đáng tin cùng hỗ trợ." => [82, "Tốt. Đây là cách hỗ trợ an toàn, nhưng nếu sự việc nghiêm trọng vẫn cần báo người lớn."],
    "Im lặng vì sợ bị liên lụy." => [35, "Cần cải thiện. Im lặng có thể khiến người bị bắt nạt cảm thấy cô đơn hơn."],
    "Hùa theo để không bị nhóm bạn chê." => [10, "Không phù hợp. Hùa theo làm tổn thương bạn khác và làm hành vi bắt nạt nghiêm trọng hơn."]
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_code = trim($_POST["student_code"] ?? "");
    $class_name = trim($_POST["class_name"] ?? "");
    $scenario = $_POST["scenario"] ?? "";
    $choice_text = $_POST["choice_text"] ?? "";

    [$score, $feedback] = $choices[$choice_text] ?? [50, "Hãy chọn cách phản ứng giúp bảo vệ người bị ảnh hưởng và giảm xung đột."];

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO simulation_results (student_code, class_name, scenario, choice_text, empathy_score, feedback)
        VALUES (?, ?, ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "ssssis", $student_code, $class_name, $scenario, $choice_text, $score, $feedback);

    if (mysqli_stmt_execute($stmt)) {
        $message = "Đã lưu kết quả mô phỏng.";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mô phỏng tình huống bắt nạt</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Mô phỏng tình huống</h1>
    <p>Luyện kỹ năng nhận diện bắt nạt, đồng cảm và phản ứng an toàn.</p>

    <?php if ($message != "") echo "<div class='success'>$message</div>"; ?>
    <?php if ($score !== null) echo "<div class='score-box'>Điểm đồng cảm/kỹ năng: <strong>$score</strong><br>$feedback</div>"; ?>

    <form method="POST">
        <input type="text" name="student_code" placeholder="Mã học sinh / sinh viên" required>
        <input type="text" name="class_name" placeholder="Lớp" required>

        <label>Tình huống</label>
        <select name="scenario">
            <option>Bạn thấy một bạn trong lớp bị chế giễu trong nhóm chat.</option>
            <option>Một nhóm bạn hay chặn đường một học sinh mới ở hành lang.</option>
            <option>Trong giờ ra chơi, một bạn bị tẩy chay và không ai ngồi cùng.</option>
        </select>

        <label>Bạn sẽ làm gì?</label>
        <?php foreach ($choices as $choice => $data) { ?>
            <label class="radio-option">
                <input type="radio" name="choice_text" value="<?php echo htmlspecialchars($choice); ?>" required>
                <?php echo htmlspecialchars($choice); ?>
            </label>
        <?php } ?>

        <button type="submit">Nộp câu trả lời</button>
    </form>

    <a href="index.php">Quay lại khảo sát</a>
</div>

</body>
</html>
