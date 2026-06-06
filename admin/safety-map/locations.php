<?php
$page_title = "Quản lý khu vực";
$page_heading = "Quản lý khu vực trong trường";
include __DIR__ . "/../../includes/admin-layout-start.php";

$current_role = $_SESSION["role"] ?? "admin";
if ($_SERVER["REQUEST_METHOD"] === "POST" && $current_role === "admin" && ($_POST["action"] ?? "") === "delete") {
    $id = intval($_POST["id"] ?? 0);
    mysqli_query($conn, "DELETE FROM safety_locations WHERE id = $id");
    echo "<div class='success'>Đã xóa khu vực.</div>";
} elseif ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = mysqli_prepare($conn, "INSERT INTO safety_locations(name, description, risk_level) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $_POST["name"], $_POST["description"], $_POST["risk_level"]);
    mysqli_stmt_execute($stmt);
    echo "<div class='success'>Đã thêm khu vực.</div>";
}
$rows = mysqli_query($conn, "SELECT * FROM safety_locations ORDER BY created_at DESC");
?>
<form method="POST" class="quick-form two-col">
    <input name="name" placeholder="Tên khu vực" required>
    <select name="risk_level"><option>Theo dõi</option><option>Trung bình</option><option>Cao</option></select>
    <textarea name="description" placeholder="Mô tả"></textarea>
    <button>Thêm khu vực</button>
</form>
<div class="table-wrap"><table><tr><th>Khu vực</th><th>Mô tả</th><th>Mức rủi ro</th><?php if ($current_role === "admin") { ?><th>Thao tác</th><?php } ?></tr><?php while($r=mysqli_fetch_assoc($rows)){ ?><tr><td><?php echo h($r["name"]); ?></td><td><?php echo h($r["description"]); ?></td><td><?php echo h($r["risk_level"]); ?></td><?php if ($current_role === "admin") { ?><td><form method="POST" onsubmit="return confirm('Xóa khu vực này?');"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?php echo intval($r["id"]); ?>"><button class="danger-button" type="submit">Xóa</button></form></td><?php } ?></tr><?php } ?></table></div>
<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>