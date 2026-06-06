<?php
$page_title = "Cập nhật trường";
$page_heading = "Cập nhật thông tin trường";
include __DIR__ . "/../../includes/admin-layout-start.php";
$id=intval($_GET["id"]??0);
if ($_SERVER["REQUEST_METHOD"]=="POST"){ $stmt=mysqli_prepare($conn,"UPDATE schools SET name=?,address=?,contact_email=?,contact_phone=? WHERE id=?"); mysqli_stmt_bind_param($stmt,"ssssi",$_POST["name"],$_POST["address"],$_POST["contact_email"],$_POST["contact_phone"],$id); mysqli_stmt_execute($stmt); echo "<div class='success'>Đã cập nhật.</div>";}
$row=fetch_one($conn,"SELECT * FROM schools WHERE id=$id");
?>
<form method="POST" class="quick-form two-col"><input name="name" value="<?php echo h($row["name"]??""); ?>" required><input name="address" value="<?php echo h($row["address"]??""); ?>"><input name="contact_email" value="<?php echo h($row["contact_email"]??""); ?>"><input name="contact_phone" value="<?php echo h($row["contact_phone"]??""); ?>"><button>Lưu</button></form>
<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
