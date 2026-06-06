<?php
$page_title = "Đo khí hậu lớp học bằng cử chỉ";
$page_heading = "Đo khí hậu lớp học bằng cử chỉ";
include __DIR__ . "/../../includes/admin-layout-start.php";
require_once __DIR__ . "/../../includes/technology-stack.php";

$metrics = [
    ["label" => "Điểm tham gia", "value" => 78, "hint" => "Giơ tay, hướng về giáo viên, tham gia hoạt động"],
    ["label" => "Điểm tập trung", "value" => 64, "hint" => "Tư thế ngồi, cúi đầu lâu, gục xuống bàn"],
    ["label" => "Điểm hòa thuận lớp học", "value" => 72, "hint" => "Tương tác nhóm, khoảng cách và nhịp chuyển động"],
    ["label" => "Điểm tương tác", "value" => 81, "hint" => "Mức độ tham gia và tương tác trong lớp"],
 ];

$signals = [
    ["label" => "Tín hiệu xung đột", "level" => "Thấp", "description" => "Chưa phát hiện chuyển động mạnh, xô đẩy hoặc chỉ tay đe dọa bất thường."],
    ["label" => "Tín hiệu tách biệt", "level" => "Trung bình", "description" => "Có dấu hiệu một số học sinh ngồi tách nhóm trong thời gian dài."],
];

$ai_service_url = trim($_GET["ai_service_url"] ?? "http://127.0.0.1:8000");
$camera_source = trim($_GET["camera_source"] ?? "");
$has_camera_source = $camera_source !== "";
$encoded_source = rawurlencode($camera_source);
$stream_url = rtrim($ai_service_url, "/") . "/classroom-climate/stream?source=" . $encoded_source;
$snapshot_url = rtrim($ai_service_url, "/") . "/classroom-climate/source-snapshot?source=" . $encoded_source . "&class_name=Lớp%2010A&period_label=Tiết%203";
$latest_url = rtrim($ai_service_url, "/") . "/classroom-climate/latest?source=" . $encoded_source;
$camera_test_url = rtrim($ai_service_url, "/") . "/classroom-climate/camera-test?source=" . $encoded_source;
?>

<section class="climate-hero">
    <div>
        <span class="eyebrow">Gesture-Based Classroom Climate Measurement</span>
        <h2>Phân tích khí hậu lớp học dựa trên cử chỉ và tư thế tổng quan</h2>
        <p>
            Hệ thống sử dụng OpenCV, YOLOv8/YOLOv11 Pose hoặc MediaPipe Pose để phân tích khung xương,
            cử chỉ và hành vi trong lớp. Hệ thống không nhận diện khuôn mặt, không biết tên học sinh,
            không lưu danh tính cá nhân.
        </p>
    </div>
    <div class="privacy-panel">
        <strong>Nguyên tắc riêng tư</strong>
        <ul>
            <li>Không nhận diện khuôn mặt</li>
            <li>Không xác định danh tính học sinh</li>
            <li>Chỉ dùng ID tạm thời như Person_01 trong phiên camera</li>
            <li>Chỉ tổng hợp chỉ số hành vi của lớp</li>
        </ul>
    </div>
</section>

<section class="camera-connect-panel">
    <div class="camera-connect-copy">
        <span class="eyebrow">Nguồn camera</span>
        <h2>Kết nối camera lớp học từ điện thoại bằng DroidCam</h2>
        <p>
            Nếu dùng DroidCam PC Client, điện thoại có thể xuất hiện như webcam ảo và dùng nguồn <code>0</code> hoặc <code>1</code>.
            Nếu dùng DroidCam qua Wi-Fi/IP stream, URL thường có dạng <code>http://PHONE_IP:4747/video</code>.
            Hệ thống sẽ dùng OpenCV đọc luồng này, YOLO Pose phát hiện khung xương và tính chỉ số hành vi lớp học.
        </p>
        <ul>
            <li>DroidCam/IP camera: <code>http://192.168.1.25:4747/video</code></li>
            <li>DroidCam PC Client/webcam ảo: nhập <code>0</code> hoặc <code>1</code></li>
            <li>Webcam máy tính: nhập <code>0</code> làm nguồn camera</li>
            <li>RTSP CCTV: <code>rtsp://user:password@camera-ip/stream</code></li>
        </ul>
    </div>

    <form class="camera-source-form" method="get">
        <label>
            <span>Dịch vụ AI FastAPI</span>
            <input name="ai_service_url" value="<?php echo h($ai_service_url); ?>" placeholder="http://127.0.0.1:8000">
        </label>
        <label>
            <span>URL DroidCam / IP Camera</span>
            <input name="camera_source" value="<?php echo h($camera_source); ?>" placeholder="0 hoặc http://192.168.1.25:4747/video">
        </label>
        <button type="submit">Kết nối camera</button>
        <a href="<?php echo h($camera_test_url); ?>" target="_blank" rel="noopener noreferrer">Kiểm tra camera</a>
        <a href="<?php echo h($snapshot_url); ?>" target="_blank" rel="noopener noreferrer">Lấy ảnh chụp AI</a>
    </form>
</section>

<section class="camera-live-panel">
    <div class="camera-frame">
        <?php if ($has_camera_source) { ?>
            <img id="classroomCameraStream" data-stream-url="<?php echo h($stream_url); ?>" alt="Luồng camera lớp học có lớp phủ YOLO Pose">
            <div id="cameraIdleOverlay" class="camera-placeholder">
                <strong>Đã sẵn sàng kết nối</strong>
                <span>Bấm Bắt đầu camera để giữ luồng camera chạy liên tục.</span>
            </div>
        <?php } else { ?>
            <div class="camera-placeholder">
                <strong>Chưa kết nối camera</strong>
                <span>Nhập nguồn DroidCam, ví dụ 0, 1 hoặc http://192.168.1.25:4747/video, rồi bấm Kết nối camera.</span>
            </div>
        <?php } ?>
    </div>
    <div class="camera-status-card" data-latest-url="<?php echo h($latest_url); ?>" data-snapshot-url="<?php echo h($snapshot_url); ?>">
        <h3>Trạng thái xử lý</h3>
        <p>Nguồn camera hiện tại:</p>
        <code><?php echo h($camera_source ?: "Chưa chọn camera"); ?></code>
        <div class="camera-ai-metrics">
            <div>
                <span>Nhận diện người trong lớp</span>
                <strong id="peopleCount">0</strong>
            </div>
            <div>
                <span>Nhóm đang ngồi với nhau</span>
                <strong id="groupCount">0</strong>
            </div>
            <div>
                <span>Người ngồi riêng biệt</span>
                <strong id="isolatedCount">0</strong>
            </div>
        </div>
        <div class="loneliness-ai-card">
            <span>AI đánh giá cô lập</span>
            <strong id="lonelinessLevel">Chưa đủ dữ liệu</strong>
            <p id="lonelinessAssessment">Bắt đầu camera để AI phân tích khoảng cách ngồi và trạng thái tách nhóm trong lớp.</p>
        </div>
        <p>Luồng này chỉ vẽ khung xương và điểm tổng hợp. Hệ thống không nhận diện khuôn mặt và không gán danh tính thật cho học sinh.</p>
        <?php if ($has_camera_source) { ?>
            <div class="camera-control-row">
                <button id="startCameraStream" type="button">Bắt đầu camera</button>
                <button id="stopCameraStream" type="button">Dừng camera</button>
            </div>
            <small id="cameraStreamStatus">Đang chờ bắt đầu.</small>
        <?php } ?>
    </div>
</section>

<div class="cards climate-score-grid">
    <?php foreach ($metrics as $metric) { ?>
        <div class="card score-card">
            <h3><?php echo h($metric["label"]); ?></h3>
            <p><?php echo h($metric["value"]); ?>%</p>
            <small><?php echo h($metric["hint"]); ?></small>
        </div>
    <?php } ?>
</div>

<section class="climate-layout">
    <div class="mini-chart">
        <h3>Chỉ số tiết học hiện tại</h3>
        <?php foreach ($metrics as $metric) { ?>
            <div class="bar-row">
                <span><?php echo h($metric["label"]); ?></span>
                <div class="bar-track"><div class="bar-fill" style="width:<?php echo intval($metric["value"]); ?>%"></div></div>
                <strong><?php echo h($metric["value"]); ?>%</strong>
            </div>
        <?php } ?>
    </div>

    <div class="signal-list">
        <?php foreach ($signals as $signal) { ?>
            <article class="module-card signal-card">
                <h3><?php echo h($signal["label"]); ?></h3>
                <span class="signal-level"><?php echo h($signal["level"]); ?></span>
                <p><?php echo h($signal["description"]); ?></p>
            </article>
        <?php } ?>
    </div>
</section>

<?php edusafe_render_tech_stack("school_climate"); ?>

<script>
(function () {
    const stream = document.getElementById("classroomCameraStream");
    const startButton = document.getElementById("startCameraStream");
    const stopButton = document.getElementById("stopCameraStream");
    const status = document.getElementById("cameraStreamStatus");
    const overlay = document.getElementById("cameraIdleOverlay");
    const statusCard = document.querySelector(".camera-status-card");
    const peopleCount = document.getElementById("peopleCount");
    const groupCount = document.getElementById("groupCount");
    const isolatedCount = document.getElementById("isolatedCount");
    const lonelinessLevel = document.getElementById("lonelinessLevel");
    const lonelinessAssessment = document.getElementById("lonelinessAssessment");
    let running = false;
    let retryTimer = null;
    let snapshotTimer = null;

    function setStatus(text) {
        if (status) status.textContent = text;
    }

    function updateAiMetrics(scores) {
        if (!scores) return;
        if (peopleCount) peopleCount.textContent = scores.people_count ?? 0;
        if (groupCount) groupCount.textContent = scores.group_count ?? 0;
        if (isolatedCount) isolatedCount.textContent = scores.isolated_count ?? 0;
        if (lonelinessLevel) lonelinessLevel.textContent = scores.loneliness_level || "Chưa đủ dữ liệu";
        if (lonelinessAssessment) {
            lonelinessAssessment.textContent = scores.loneliness_assessment || "AI chưa có đủ dữ liệu để đánh giá.";
        }
    }

    function clearSnapshotTimer() {
        window.clearTimeout(snapshotTimer);
        snapshotTimer = null;
    }

    function pollCameraStatus() {
        if (!running || !statusCard || !statusCard.dataset.latestUrl) return;

        fetch(statusCard.dataset.latestUrl + "&t=" + Date.now())
            .then(function (response) { return response.ok ? response.json() : null; })
            .then(function (data) {
                if (!running || !data) return;
                if (data.scores) {
                    updateAiMetrics(data.scores);
                    setStatus("AI đang cập nhật trạng thái lớp học.");
                } else if (data.message) {
                    setStatus(data.message);
                }
            })
            .catch(function () {
                if (running) setStatus("Chưa lấy được trạng thái AI, sẽ thử lại.");
            })
            .finally(function () {
                if (running) snapshotTimer = window.setTimeout(pollCameraStatus, 1500);
            });
    }

    function startStream() {
        if (!stream) return;
        running = true;
        clearSnapshotTimer();
        if (overlay) overlay.style.display = "none";
        setStatus("Đang kết nối camera...");
        stream.src = stream.dataset.streamUrl + "&t=" + Date.now();
        snapshotTimer = window.setTimeout(pollCameraStatus, 1800);
    }

    function stopStream() {
        running = false;
        window.clearTimeout(retryTimer);
        clearSnapshotTimer();
        if (stream) stream.removeAttribute("src");
        if (overlay) overlay.style.display = "grid";
        setStatus("Đã dừng camera.");
    }

    if (stream) {
        stream.addEventListener("load", function () {
            if (running) setStatus("Camera đang kết nối và giữ luồng.");
        });
        stream.addEventListener("error", function () {
            if (!running) return;
            setStatus("Mất kết nối tạm thời, đang kết nối lại...");
            retryTimer = window.setTimeout(startStream, 1500);
        });
    }
    if (startButton) startButton.addEventListener("click", startStream);
    if (stopButton) stopButton.addEventListener("click", stopStream);
}());
</script>

<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
