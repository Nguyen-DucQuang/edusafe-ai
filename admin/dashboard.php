<?php
$page_title = "Bảng điều khiển quản trị - EduSafe AI";
$page_heading = "Bảng điều khiển quản trị";
include __DIR__ . "/../includes/admin-layout-start.php";
require_once __DIR__ . "/../includes/technology-stack.php";

global $conn;

$total_students = fetch_one($conn, "SELECT COUNT(DISTINCT student_code) AS total FROM surveys WHERE student_code IS NOT NULL AND student_code <> ''")["total"] ?? 0;
$total_forms = fetch_one($conn, "SELECT COUNT(*) AS total FROM survey_forms")["total"] ?? 0;
$active_forms = fetch_one($conn, "SELECT COUNT(*) AS total FROM survey_forms WHERE status = 'active'")["total"] ?? 0;
$total_surveys = fetch_one($conn, "SELECT COUNT(*) AS total FROM surveys")["total"] ?? 0;
$high_risk = fetch_one($conn, "SELECT COUNT(*) AS total FROM risk_assessments WHERE risk_score > 70")["total"] ?? 0;
$avg = fetch_one($conn, "SELECT ROUND(AVG(safety_score),1) AS safety, ROUND(AVG(stress_score),1) AS stress FROM surveys");
$risk_avg = fetch_one($conn, "SELECT ROUND(AVG(risk_score),1) AS risk FROM risk_assessments");
$forms = mysqli_query($conn, "SELECT title, public_token, status, created_at FROM survey_forms ORDER BY created_at DESC LIMIT 5");
$classes = mysqli_query($conn, "SELECT class_name, COUNT(*) AS total, ROUND(AVG(risk_score),1) AS risk_avg FROM risk_assessments GROUP BY class_name ORDER BY risk_avg DESC LIMIT 5");

$safety = intval($avg["safety"] ?? 0);
$stress = intval($avg["stress"] ?? 0);
$risk = intval($risk_avg["risk"] ?? 0);
$current_role = $_SESSION["role"] ?? "admin";
$current_username = $_SESSION["admin"] ?? "Quản trị viên";
$can_create_form = in_array($current_role, ["admin", "super_admin"], true);
$safety_state = $safety >= 75 ? "Tốt" : ($safety >= 55 ? "Ổn định" : "Cần chú ý");
$risk_state = $risk >= 70 ? "Cao" : ($risk >= 40 ? "Trung bình" : "Thấp");
?>

<div class="admin-dashboard">
    <section class="dashboard-hero">
        <div class="dashboard-hero-copy">
            <span class="eyebrow">Tổng quan hệ thống</span>
            <h2>Xin chào, <?php echo h($current_username); ?>. Đây là góc nhìn nhanh của EduSafe AI hôm nay.</h2>
            <p>
                Bảng điều khiển được tối ưu để bạn xem nhanh an toàn học đường, nguy cơ nổi bật và các hành động cần xử lý ngay
                trên một màn hình.
            </p>

            <div class="dashboard-hero-actions">
                <a class="hero-primary" href="<?php echo h(app_url('admin/alerts/high-risk.php')); ?>">
                    <span class="material-symbols-outlined" aria-hidden="true">warning</span>
                    Xem cảnh báo
                </a>
                <a class="hero-secondary" href="<?php echo h(app_url('admin/forms/index.php')); ?>">
                    <span class="material-symbols-outlined" aria-hidden="true">assignment</span>
                    Quản lý form
                </a>
            </div>

            <div class="dashboard-hero-chips">
                <span><strong><?php echo intval($total_students); ?></strong> học sinh</span>
                <span><strong><?php echo intval($active_forms); ?></strong> form đang mở</span>
                <span><strong><?php echo intval($high_risk); ?></strong> cảnh báo cao</span>
            </div>
        </div>

        <div class="dashboard-hero-panel">
            <div class="hero-score-card">
                <span class="material-symbols-outlined" aria-hidden="true">monitor_heart</span>
                <strong><?php echo h($safety); ?></strong>
                <p>Điểm an toàn trung bình</p>
                <small><?php echo h($safety_state); ?> trong toàn hệ thống</small>
            </div>

            <div class="hero-mini-grid">
                <div>
                    <span>Căng thẳng</span>
                    <strong><?php echo h($stress); ?></strong>
                </div>
                <div>
                    <span>Nguy cơ</span>
                    <strong><?php echo h($risk); ?></strong>
                </div>
                <div>
                    <span>Tổng form</span>
                    <strong><?php echo intval($total_forms); ?></strong>
                </div>
                <div>
                    <span>Mức rủi ro</span>
                    <strong><?php echo h($risk_state); ?></strong>
                </div>
            </div>
        </div>
    </section>

    <section class="overview-grid" aria-label="Thống kê tổng quan">
        <article class="stat-card blue">
            <span class="stat-icon material-symbols-outlined" aria-hidden="true">school</span>
            <div>
                <h3>Tổng học sinh</h3>
                <p><?php echo intval($total_students); ?></p>
                <small>Dữ liệu học sinh có mã</small>
            </div>
        </article>
        <article class="stat-card teal">
            <span class="stat-icon material-symbols-outlined" aria-hidden="true">assignment</span>
            <div>
                <h3>Tổng form khảo sát</h3>
                <p><?php echo intval($total_forms); ?></p>
                <small><?php echo intval($total_surveys); ?> lượt phản hồi</small>
            </div>
        </article>
        <article class="stat-card green">
            <span class="stat-icon material-symbols-outlined" aria-hidden="true">radio_button_checked</span>
            <div>
                <h3>Form đang mở</h3>
                <p><?php echo intval($active_forms); ?></p>
                <small>Sẵn sàng cho học sinh</small>
            </div>
        </article>
        <article class="stat-card red">
            <span class="stat-icon material-symbols-outlined" aria-hidden="true">warning</span>
            <div>
                <h3>Cảnh báo nguy cơ</h3>
                <p><?php echo intval($high_risk); ?></p>
                <small>Cần theo dõi ưu tiên</small>
            </div>
        </article>
    </section>

    <section class="dashboard-panel">
        <div class="panel-heading">
            <div>
                <span class="eyebrow">Thống kê nhanh</span>
                <h2>Mức độ an toàn học đường</h2>
            </div>
            <?php if ($current_role === "admin") { ?>
                <a class="soft-action" href="<?php echo h(app_url('admin/school-climate/index.php')); ?>">Xem chi tiết</a>
            <?php } ?>
        </div>

        <div class="insight-layout">
            <div class="score-dial">
                <span><?php echo h($avg["safety"] ?? 0); ?></span>
                <strong>Điểm an toàn</strong>
                <small>Trung bình toàn hệ thống</small>
            </div>
            <div class="mini-chart enhanced">
                <div class="bar-row">
                    <span>An toàn trung bình</span>
                    <div class="bar-track"><div class="bar-fill" style="width: <?php echo $safety; ?>%"></div></div>
                    <strong><?php echo h($avg["safety"] ?? 0); ?></strong>
                </div>
                <div class="bar-row">
                    <span>Căng thẳng trung bình</span>
                    <div class="bar-track"><div class="bar-fill warning-fill" style="width: <?php echo $stress; ?>%"></div></div>
                    <strong><?php echo h($avg["stress"] ?? 0); ?></strong>
                </div>
                <div class="bar-row">
                    <span>Nguy cơ trung bình</span>
                    <div class="bar-track"><div class="bar-fill danger-fill" style="width: <?php echo $risk; ?>%"></div></div>
                    <strong><?php echo h($risk_avg["risk"] ?? 0); ?></strong>
                </div>
            </div>
        </div>
    </section>

    <section class="dashboard-content-grid">
        <article class="module-card action-panel">
            <div class="module-title">
                <span class="module-icon">F</span>
                <h3>Form khảo sát mới nhất</h3>
            </div>
            <div class="clean-list">
                <?php while ($row = mysqli_fetch_assoc($forms)) { ?>
                    <div class="list-item">
                        <div>
                            <strong><?php echo h($row["title"]); ?></strong>
                            <small>Trạng thái: <?php echo h($row["status"]); ?></small>
                        </div>
                        <a href="<?php echo h(app_url('student/survey.php?token=' . $row["public_token"])); ?>">Mở</a>
                    </div>
                <?php } ?>
            </div>
            <?php if ($can_create_form) { ?>
                <a class="button-link" href="<?php echo h(app_url('admin/forms/create.php')); ?>">Tạo form mới</a>
            <?php } ?>
        </article>

        <article class="module-card action-panel">
            <div class="module-title">
                <span class="module-icon alert">R</span>
                <h3>Lớp có nguy cơ cao</h3>
            </div>
            <div class="clean-list">
                <?php while ($row = mysqli_fetch_assoc($classes)) { ?>
                    <div class="list-item">
                        <div>
                            <strong><?php echo h($row["class_name"]); ?></strong>
                            <small><?php echo intval($row["total"]); ?> lượt ghi nhận</small>
                        </div>
                        <span class="risk-badge"><?php echo h($row["risk_avg"]); ?></span>
                    </div>
                <?php } ?>
            </div>
            <a class="button-link" href="<?php echo h(app_url('admin/alerts/high-risk.php')); ?>">Xem cảnh báo</a>
        </article>

        <article class="module-card action-panel quick-actions-panel">
            <div class="module-title">
                <span class="module-icon teal">AI</span>
                <h3>Thao tác nhanh</h3>
            </div>
            <div class="quick-action-list">
                <a href="<?php echo h(app_url('admin/safety-map/index.php')); ?>">Bản đồ an toàn</a>
                <a href="<?php echo h(app_url('admin/peer-support/index.php')); ?>">Hỗ trợ bạn bè</a>
                <a href="<?php echo h(app_url('admin/chatbot/index.php')); ?>">Chat với AI</a>
                <a href="<?php echo h(app_url('admin/reports/index.php')); ?>">Báo cáo</a>
            </div>
        </article>
    </section>

    <?php edusafe_render_tech_stack("dashboard"); ?>
</div>

<?php include __DIR__ . "/../includes/admin-layout-end.php"; ?>
