<?php
$page_title = "Gợi ý ghép mentor";
$page_heading = "AI gợi ý ghép người cần hỗ trợ với Mentor Hỗ Trợ";
include __DIR__ . "/../../includes/admin-layout-start.php";
require_once __DIR__ . "/../../includes/openai.php";

$requests = mysqli_query($conn, "SELECT * FROM peer_support_requests ORDER BY created_at DESC LIMIT 10");
$mentor = fetch_one($conn, "SELECT * FROM peer_mentors WHERE status='Sẵn sàng' ORDER BY created_at DESC LIMIT 1");
?>
<div class="table-wrap">
    <table>
        <tr>
            <th>Người cần hỗ trợ</th>
            <th>Vấn đề</th>
            <th>Mentor Hỗ Trợ gợi ý</th>
            <th>Lý do</th>
        </tr>
        <?php while ($r = mysqli_fetch_assoc($requests)) { ?>
            <tr>
                <td><?php echo h($r["student_code"]); ?></td>
                <td><?php echo h($r["topic"]); ?></td>
                <td><?php echo h($mentor["full_name"] ?? "Chưa có Mentor Hỗ Trợ"); ?></td>
                <td><?php echo h(openai_peer_matching_reason($r, $mentor)); ?></td>
            </tr>
        <?php } ?>
    </table>
</div>
<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
