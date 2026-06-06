<?php
require_once __DIR__ . "/../includes/user-auth-check.php";
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

mysqli_query($conn, "ALTER TABLE surveys ADD COLUMN IF NOT EXISTS submitted_by VARCHAR(80) NULL AFTER form_id");

$token = trim($_GET["token"] ?? "");
$error = "";
$form = null;

if ($token !== "") {
    $stmt = mysqli_prepare($conn, "SELECT * FROM survey_forms WHERE public_token = ? AND status = 'active'");
    mysqli_stmt_bind_param($stmt, "s", $token);
    mysqli_stmt_execute($stmt);
    $form = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

if (!$form) {
    $error = "Link khảo sát không tồn tại hoặc đã bị đóng.";
}

if ($form && $_SERVER["REQUEST_METHOD"] == "POST") {
    $student_code = trim($_POST["student_code"] ?? "");
    $class_name = trim($_POST["class_name"] ?? "");
    $mood = intval($_POST["mood_score"] ?? 70);
    $safety = intval($_POST["safety_score"] ?? 70);
    $stress = intval($_POST["stress_score"] ?? 30);
    $respect = intval($_POST["respect_score"] ?? 70);
    $bullying_seen = $_POST["bullying_seen"] ?? "Không";
    $isolated = $_POST["isolated"] ?? "Không";
    $need_support = $_POST["need_support"] ?? "Không";
    $note = trim($_POST["note"] ?? "");
    $risk_score = calculate_survey_risk($mood, $safety, $stress, $respect, $bullying_seen, $isolated, $need_support, $note);
    $risk_level = classify_risk($risk_score);
    $form_id = intval($form["id"]);
    $submitted_by = $_SESSION["admin"] ?? "";

    $stmt = mysqli_prepare($conn, "INSERT INTO surveys (form_id, submitted_by, student_code, class_name, mood_score, safety_score, stress_score, respect_score, bullying_seen, isolated, need_support, note, risk_score, risk_level) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "isssiiiissssis", $form_id, $submitted_by, $student_code, $class_name, $mood, $safety, $stress, $respect, $bullying_seen, $isolated, $need_support, $note, $risk_score, $risk_level);
    if (mysqli_stmt_execute($stmt)) {
        $survey_id = mysqli_insert_id($conn);
        $assessment_text = "Khảo sát: tâm trạng $mood, an toàn $safety, căng thẳng $stress, tôn trọng $respect. Bắt nạt: $bullying_seen. Cô lập: $isolated. Cần hỗ trợ: $need_support. Ghi chú: $note";
        create_risk_assessment($conn, "survey", $survey_id, $student_code, $class_name, $assessment_text, $risk_score);
        header("Location: thank-you.php");
        exit;
    }
    $error = "Lỗi lưu khảo sát: " . mysqli_error($conn);
}

$page_title = $form ? $form["title"] . " - EduSafe AI" : "Khảo sát - EduSafe AI";
include __DIR__ . "/../includes/header.php";
?>
<main class="container form-container">
    <a class="text-link" href="../index.php">EduSafe AI</a>
    <?php if ($form) { ?>
        <h1><?php echo h($form["title"]); ?></h1>
        <p><?php echo nl2br(h($form["description"])); ?></p>
        <?php if ($error) echo "<div class='error'>" . h($error) . "</div>"; ?>
        <form method="POST">
            <input type="text" name="student_code" placeholder="Mã học sinh / sinh viên" required>
            <input type="text" name="class_name" placeholder="Lớp / nhóm" value="<?php echo h($form["target_group"]); ?>" required>
            <label>Tâm trạng hôm nay</label><input type="range" name="mood_score" min="0" max="100" value="70">
            <label>Mức độ cảm thấy an toàn</label><input type="range" name="safety_score" min="0" max="100" value="70">
            <label>Mức độ căng thẳng</label><input type="range" name="stress_score" min="0" max="100" value="30">
            <label>Mức độ được tôn trọng</label><input type="range" name="respect_score" min="0" max="100" value="70">
            <label>Bạn có chứng kiến bắt nạt không?</label><select name="bullying_seen"><option>Không</option><option>Có</option></select>
            <label>Bạn có cảm thấy bị cô lập hoặc bị trêu chọc không?</label><select name="isolated"><option>Không</option><option>Có</option></select>
            <label>Bạn có muốn được hỗ trợ không?</label><select name="need_support"><option>Không</option><option>Có</option></select>
            <textarea name="note" placeholder="Bạn muốn chia sẻ thêm điều gì?"></textarea>
            <button type="submit">Gửi khảo sát</button>
        </form>
    <?php } else { ?>
        <h1>Không mở được khảo sát</h1>
        <div class="error"><?php echo h($error); ?></div>
    <?php } ?>
</main>
<?php include __DIR__ . "/../includes/footer.php"; ?>
