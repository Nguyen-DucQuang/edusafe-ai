<?php
$page_title = "Tạo lớp học";
$page_heading = "Tạo lớp học";
include __DIR__ . "/../../includes/admin-layout-start.php";

$selected_school_id = intval($_GET["school_id"] ?? 0);
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $school_id = intval($_POST["school_id"] ?? 0);
    $name = trim($_POST["name"] ?? "");
    $teacher_name = trim($_POST["teacher_name"] ?? "");
    $school_year = trim($_POST["school_year"] ?? "");
    if ($name !== "") {
        $stmt = mysqli_prepare($conn, "INSERT INTO classes(school_id, name, teacher_name, school_year) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "isss", $school_id, $name, $teacher_name, $school_year);
        mysqli_stmt_execute($stmt);
        echo "<div class='success'>Đã tạo lớp.</div>";
        $selected_school_id = $school_id;
    }
}
$schools = mysqli_query($conn, "SELECT id, name FROM schools ORDER BY name");
?>

<form method="POST" class="quick-form two-col">
    <select name="school_id">
        <option value="0">Chọn trường</option>
        <?php while ($s = mysqli_fetch_assoc($schools)) { ?>
            <option value="<?php echo intval($s["id"]); ?>" <?php echo $selected_school_id === intval($s["id"]) ? "selected" : ""; ?>>
                <?php echo h($s["name"]); ?>
            </option>
        <?php } ?>
    </select>
    <input name="name" placeholder="Tên lớp" required>
    <input name="teacher_name" placeholder="Giáo viên chủ nhiệm">
    <input name="school_year" placeholder="Năm học">
    <button>Tạo lớp</button>
</form>

<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
