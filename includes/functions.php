<?php
// Ensure UTF-8 output and internal encoding
if (!headers_sent()) {
    header('Content-Type: text/html; charset=utf-8');
}
ini_set('default_charset', 'UTF-8');
mb_internal_encoding('UTF-8');
mb_regex_encoding('UTF-8');
function h($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}

function current_lang() {
    return $_SESSION["lang"] ?? "vi";
}

function tr_text($vi, $en) {
    return current_lang() === "en" ? $en : $vi;
}

function app_url($path = "") {
    $base = rtrim(dirname($_SERVER["SCRIPT_NAME"] ?? ""), "/\\");
    if (strpos($base, "/admin") !== false) {
        $base = substr($base, 0, strpos($base, "/admin"));
    }
    if (strpos($base, "/auth") !== false) {
        $base = substr($base, 0, strpos($base, "/auth"));
    }
    if (strpos($base, "/student") !== false) {
        $base = substr($base, 0, strpos($base, "/student"));
    }
    return ($base ?: "") . "/" . ltrim($path, "/");
}

function full_url($path = "") {
    $scheme = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") ? "https" : "http";
    $host = $_SERVER["HTTP_HOST"] ?? "127.0.0.1:8081";
    return $scheme . "://" . $host . app_url($path);
}

function normalize_risk_text($text) {
    $text = mb_strtolower($text ?? "", "UTF-8");
    $map = [
        'à'=>'a','á'=>'a','ạ'=>'a','ả'=>'a','ã'=>'a',
        'â'=>'a','ầ'=>'a','ấ'=>'a','ậ'=>'a','ẩ'=>'a','ẫ'=>'a',
        'ă'=>'a','ằ'=>'a','ắ'=>'a','ặ'=>'a','ẳ'=>'a','ẵ'=>'a',
        'è'=>'e','é'=>'e','ẹ'=>'e','ẻ'=>'e','ẽ'=>'e',
        'ê'=>'e','ề'=>'e','ế'=>'e','ệ'=>'e','ể'=>'e','ễ'=>'e',
        'ì'=>'i','í'=>'i','ị'=>'i','ỉ'=>'i','ĩ'=>'i',
        'ò'=>'o','ó'=>'o','ọ'=>'o','ỏ'=>'o','õ'=>'o',
        'ô'=>'o','ồ'=>'o','ố'=>'o','ộ'=>'o','ổ'=>'o','ỗ'=>'o',
        'ơ'=>'o','ờ'=>'o','ớ'=>'o','ợ'=>'o','ở'=>'o','ỡ'=>'o',
        'ù'=>'u','ú'=>'u','ụ'=>'u','ủ'=>'u','ũ'=>'u',
        'ư'=>'u','ừ'=>'u','ứ'=>'u','ự'=>'u','ử'=>'u','ữ'=>'u',
        'ỳ'=>'y','ý'=>'y','ỵ'=>'y','ỷ'=>'y','ỹ'=>'y',
        'đ'=>'d'
    ];
    $text = strtr($text, $map);
    // remove punctuation and extra whitespace
    $text = preg_replace('/[^a-z0-9\s]/u', ' ', $text);
    $text = preg_replace('/\s+/', ' ', $text);
    return trim($text);
}

function text_risk_score($text) {
    $keywords = ["danh", "de doa", "bat nat", "co lap", "chui", "so", "khoc", "buon", "ap luc", "cang thang", "met moi", "tay chay", "bao luc", "xuc pham", "tu lam hai", "khung hoang", "tuyet vong", "bien mat", "ket thuc", "khong muon song"];
    $score = 0;
    $text = normalize_risk_text($text ?? "");
    foreach ($keywords as $word) {
        if (strpos($text, $word) !== false) {
            $score += in_array($word, ["tu lam hai", "tuyet vong", "bien mat", "ket thuc", "khong muon song"], true) ? 25 : 10;
        }
    }
    return min($score, 100);
}

function classify_risk($score) {
    if ($score < 30) return "An toàn";
    if ($score < 60) return "Cần theo dõi";
    if ($score < 80) return "Nguy cơ cao";
    return "Cần can thiệp ngay";
}

function calculate_survey_risk($mood, $safety, $stress, $respect, $bullying_seen, $isolated, $need_support, $note) {
    $yes_values = ["Có", "Co"];
    return round(
        (100 - intval($mood)) * 0.20 +
        (100 - intval($safety)) * 0.25 +
        intval($stress) * 0.20 +
        (100 - intval($respect)) * 0.12 +
        (in_array($bullying_seen, $yes_values, true) ? 100 : 0) * 0.10 +
        (in_array($isolated, $yes_values, true) ? 80 : 0) * 0.08 +
        (in_array($need_support, $yes_values, true) ? 70 : 0) * 0.05 +
        text_risk_score($note) * 0.05
    );
}

function response_plan($risk_score) {
    if ($risk_score >= 80) return "Can thiệp ngay: liên hệ giáo viên chủ nhiệm, chuyên viên tâm lý và theo dõi cá nhân.";
    if ($risk_score >= 60) return "Kiểm tra nguyên nhân, trao đổi với lớp/nhóm và lên kế hoạch hỗ trợ trong tuần.";
    if ($risk_score >= 30) return "Theo dõi thêm, tổ chức hoạt động gắn kết và khuyến khích học sinh chia sẻ.";
    return "Duy trì môi trường tích cực và tiếp tục khảo sát định kỳ.";
}

function risk_alert_level($score) {
    if ($score < 40) return "Thap";
    if ($score <= 70) return "Trung binh";
    return "Cao";
}

function risk_level_label($level) {
    $labels = [
        "Thap" => "Thấp",
        "Trung binh" => "Trung bình",
        "Cao" => "Cao",
    ];
    return $labels[$level] ?? $level;
}

function risk_review_status_label($status) {
    $labels = [
        "Cho xac minh" => "Chờ xác minh",
        "Dang xu ly" => "Đang xử lý",
        "Da xac minh" => "Đã xác minh",
        "Can thiep khan cap" => "Can thiệp khẩn cấp",
        "Dong" => "Đóng",
    ];
    return $labels[$status] ?? $status;
}

function source_type_label($source_type) {
    $labels = [
        "chatbot" => "Chat với AI",
        "survey" => "Khảo sát",
        "anonymous_report" => "Báo cáo ẩn danh",
        "peer_support" => "Hỗ trợ bạn bè",
    ];
    return $labels[$source_type] ?? $source_type;
}

function analyze_risk_signals($text, $base_score = 0) {
    $normalized = normalize_risk_text($text ?? "");
    $groups = [
        "negative" => ["met moi", "ap luc", "buon", "co don", "khoc", "so", "tuyet vong", "khong ai hieu"],
        "stress" => ["cang thang", "stress", "ap luc", "mat ngu", "qua tai", "kiet suc", "met moi"],
        "bullying" => ["bat nat", "co lap", "tay chay", "che gieu", "xuc pham", "bao luc", "de doa", "danh", "chui"],
        "suicide" => ["khong muon song", "muon bien mat", "bien mat", "ket thuc moi thu", "tu tu", "tu lam hai", "khong song nua"],
    ];

    $scores = ["negative" => 0, "stress" => 0, "bullying" => 0, "suicide" => 0];
    $factors = [];
    foreach ($groups as $group => $keywords) {
        foreach ($keywords as $keyword) {
            if (strpos($normalized, $keyword) !== false) {
                $scores[$group] += $group === "suicide" ? 35 : 18;
                $factors[] = $keyword;
            }
        }
    }

    foreach ($scores as $key => $value) {
        $scores[$key] = min(100, $value);
    }

    $risk_score = max(
        intval($base_score),
        round($scores["negative"] * 0.22 + $scores["stress"] * 0.24 + $scores["bullying"] * 0.24 + $scores["suicide"] * 0.45)
    );
    if ($scores["suicide"] >= 35) {
        $risk_score = max($risk_score, 85);
    }
    if ($scores["bullying"] >= 36) {
        $risk_score = max($risk_score, 65);
    }

    return [
        "negative_score" => $scores["negative"],
        "stress_score" => $scores["stress"],
        "bullying_score" => $scores["bullying"],
        "suicide_score" => $scores["suicide"],
        "risk_score" => min(100, $risk_score),
        "factors" => array_values(array_unique($factors)),
    ];
}

function risk_recommendation($score) {
    if ($score > 70) {
        return "AI ghi nhận nguy cơ cao. Chuyển chuyên viên xác minh ngay, ưu tiên liên hệ giáo viên chủ nhiệm/người giám hộ sau khi đã xác minh.";
    }
    if ($score >= 40) {
        return "Chuyển vào hàng đợi tư vấn viên để xác minh, hẹn lịch trao đổi và theo dõi trong 24-72 giờ.";
    }
    return "Gửi gợi ý hỗ trợ nhẹ, khuyến khích học sinh tiếp tục chia sẻ và theo dõi định kỳ.";
}

function create_risk_assessment($conn, $source_type, $source_id, $student_code, $class_name, $content, $base_score = 0) {
    $analysis = analyze_risk_signals($content, $base_score);
    $risk_score = intval($analysis["risk_score"]);
    $alert_level = risk_alert_level($risk_score);
    $factors = implode(", ", $analysis["factors"]);
    $recommendation = risk_recommendation($risk_score);
    $excerpt = mb_substr(trim($content ?? ""), 0, 500, "UTF-8");
    $negative_score = intval($analysis["negative_score"]);
    $stress_score = intval($analysis["stress_score"]);
    $bullying_score = intval($analysis["bullying_score"]);
    $suicide_score = intval($analysis["suicide_score"]);

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO risk_assessments(source_type, source_id, student_code, class_name, content_excerpt, negative_score, stress_score, bullying_score, suicide_score, risk_score, alert_level, factors, recommendation)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param(
        $stmt,
        "sisssiiiiisss",
        $source_type,
        $source_id,
        $student_code,
        $class_name,
        $excerpt,
        $negative_score,
        $stress_score,
        $bullying_score,
        $suicide_score,
        $risk_score,
        $alert_level,
        $factors,
        $recommendation
    );
    mysqli_stmt_execute($stmt);
    $assessment_id = mysqli_insert_id($conn);

    if ($risk_score >= 40) {
        create_alert_from_assessment($conn, $assessment_id, $source_type, $source_id, $student_code, $class_name, $risk_score, $alert_level, $recommendation);
    }

    return [
        "assessment_id" => $assessment_id,
        "risk_score" => $risk_score,
        "alert_level" => $alert_level,
        "recommendation" => $recommendation,
    ];
}

function create_alert_from_assessment($conn, $assessment_id, $source_type, $source_id, $student_code, $class_name, $risk_score, $alert_level, $recommendation) {
    $title = "Cần xác minh nguy cơ " . risk_level_label($alert_level);
    $severity = $alert_level === "Cao" ? "Khẩn cấp" : "Cần theo dõi";
    $status = $alert_level === "Cao" ? "Can thiep khan cap" : "Cho xac minh";
    $student_id = null;

    if ($student_code !== "") {
        $stmt_student = mysqli_prepare($conn, "SELECT id FROM students WHERE student_code = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt_student, "s", $student_code);
        mysqli_stmt_execute($stmt_student);
        $student = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_student));
        if ($student) {
            $student_id = intval($student["id"]);
        }
    }

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO alerts(source_type, source_id, assessment_id, student_id, student_code, class_name, risk_score, alert_level, title, severity, recommendation, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "siiississsss", $source_type, $source_id, $assessment_id, $student_id, $student_code, $class_name, $risk_score, $alert_level, $title, $severity, $recommendation, $status);
    mysqli_stmt_execute($stmt);

    if ($source_type === "chatbot" && $risk_score >= 70) {
        notify_role_accounts(
            $conn,
            "admin",
            "Cảnh báo nguy cơ cao từ Chat với AI",
            "Tài khoản " . ($student_code ?: "ẩn danh") . " có tín hiệu tiêu cực cao trong Chat với AI. Vui lòng kiểm tra mục Cảnh báo để giám sát và can thiệp kịp thời."
        );
    }
}

function notify_role_accounts($conn, $role, $title, $message, $sender = "EduSafe AI") {
    $safe_role = mysqli_real_escape_string($conn, $role);
    $accounts = mysqli_query($conn, "SELECT id FROM admins WHERE role = '$safe_role'");
    $stmt = mysqli_prepare($conn, "INSERT INTO account_notifications(recipient_id, sender_username, title, message) VALUES (?, ?, ?, ?)");
    while ($accounts && ($account = mysqli_fetch_assoc($accounts))) {
        $recipient_id = intval($account["id"]);
        mysqli_stmt_bind_param($stmt, "isss", $recipient_id, $sender, $title, $message);
        mysqli_stmt_execute($stmt);
    }
}

function backfill_missing_risk_assessments($conn) {
    $surveys = mysqli_query(
        $conn,
        "SELECT s.*
         FROM surveys s
         LEFT JOIN risk_assessments ra ON ra.source_type = 'survey' AND ra.source_id = s.id
         WHERE ra.id IS NULL
         ORDER BY s.id DESC
         LIMIT 100"
    );
    while ($surveys && ($row = mysqli_fetch_assoc($surveys))) {
        $text = "Khảo sát: tâm trạng " . ($row["mood_score"] ?? "")
            . ", an toàn " . ($row["safety_score"] ?? "")
            . ", căng thẳng " . ($row["stress_score"] ?? "")
            . ", tôn trọng " . ($row["respect_score"] ?? "")
            . ". Bắt nạt: " . ($row["bullying_seen"] ?? "")
            . ". Cô lập: " . ($row["isolated"] ?? "")
            . ". Cần hỗ trợ: " . ($row["need_support"] ?? "")
            . ". Ghi chú: " . ($row["note"] ?? "");
        create_risk_assessment($conn, "survey", intval($row["id"]), $row["student_code"] ?? "", $row["class_name"] ?? "", $text, intval($row["risk_score"] ?? 0));
    }

    $chats = mysqli_query(
        $conn,
        "SELECT c.*
         FROM chatbot_conversations c
         LEFT JOIN risk_assessments ra ON ra.source_type = 'chatbot' AND ra.source_id = c.id
         WHERE ra.id IS NULL
         ORDER BY c.id DESC
         LIMIT 100"
    );
    while ($chats && ($row = mysqli_fetch_assoc($chats))) {
        create_risk_assessment($conn, "chatbot", intval($row["id"]), $row["student_code"] ?? "", "", $row["message"] ?? "", intval($row["risk_score"] ?? 0));
    }

    $reports = mysqli_query(
        $conn,
        "SELECT r.*
         FROM reports r
         LEFT JOIN risk_assessments ra ON ra.source_type = 'anonymous_report' AND ra.source_id = r.id
         WHERE ra.id IS NULL
         ORDER BY r.id DESC
         LIMIT 100"
    );
    while ($reports && ($row = mysqli_fetch_assoc($reports))) {
        create_risk_assessment($conn, "anonymous_report", intval($row["id"]), "", $row["class_name"] ?? "", $row["content"] ?? "", text_risk_score($row["content"] ?? ""));
    }

    $peer_requests = mysqli_query(
        $conn,
        "SELECT p.*
         FROM peer_support_requests p
         LEFT JOIN risk_assessments ra ON ra.source_type = 'peer_support' AND ra.source_id = p.id
         WHERE ra.id IS NULL
         ORDER BY p.id DESC
         LIMIT 100"
    );
    while ($peer_requests && ($row = mysqli_fetch_assoc($peer_requests))) {
        $base_score = text_risk_score($row["content"] ?? "");
        if (($row["severity"] ?? "") === "Kháº©n cáº¥p") {
            $base_score = max($base_score, 75);
        } elseif (($row["severity"] ?? "") === "Cao") {
            $base_score = max($base_score, 60);
        }
        create_risk_assessment($conn, "peer_support", intval($row["id"]), $row["student_code"] ?? "", $row["class_name"] ?? "", ($row["topic"] ?? "") . ". " . ($row["content"] ?? ""), $base_score);
    }
}

function fetch_one($conn, $sql) {
    $result = mysqli_query($conn, $sql);
    return $result ? mysqli_fetch_assoc($result) : [];
}

function current_account_id($conn, $username = null) {
    $username = $username ?? ($_SESSION["admin"] ?? "");
    if ($username === "") {
        return 0;
    }

    $safe_username = mysqli_real_escape_string($conn, $username);
    $account = fetch_one($conn, "SELECT id FROM admins WHERE username = '$safe_username' LIMIT 1");
    return intval($account["id"] ?? 0);
}

function ensure_admin_profile_columns($conn) {
    static $checked = false;
    if ($checked) {
        return;
    }
    $checked = true;

    mysqli_query($conn, "ALTER TABLE admins ADD COLUMN IF NOT EXISTS full_name VARCHAR(120) DEFAULT NULL");
    mysqli_query($conn, "ALTER TABLE admins ADD COLUMN IF NOT EXISTS email VARCHAR(120) DEFAULT NULL");
    mysqli_query($conn, "ALTER TABLE admins ADD COLUMN IF NOT EXISTS phone VARCHAR(40) DEFAULT NULL");
    mysqli_query($conn, "ALTER TABLE admins ADD COLUMN IF NOT EXISTS profile_background VARCHAR(255) DEFAULT NULL");
}

function save_profile_background_upload($file) {
    if (empty($file) || ($file["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return "";
    }
    if (($file["error"] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return false;
    }
    if (($file["size"] ?? 0) > 3 * 1024 * 1024) {
        return false;
    }

    $tmp_name = $file["tmp_name"] ?? "";
    $image_info = $tmp_name !== "" ? @getimagesize($tmp_name) : false;
    if (!$image_info) {
        return false;
    }

    $extensions = [
        IMAGETYPE_JPEG => "jpg",
        IMAGETYPE_PNG => "png",
        IMAGETYPE_WEBP => "webp",
    ];
    $extension = $extensions[$image_info[2] ?? 0] ?? "";
    if ($extension === "") {
        return false;
    }

    $upload_dir = __DIR__ . "/../storage/profile-backgrounds";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0775, true);
    }

    $filename = "profile-bg-" . time() . "-" . bin2hex(random_bytes(6)) . "." . $extension;
    $target = $upload_dir . "/" . $filename;
    if (!move_uploaded_file($tmp_name, $target)) {
        return false;
    }

    return "storage/profile-backgrounds/" . $filename;
}

function unread_notification_count($conn, $account_id = null) {
    $account_id = intval($account_id ?? current_account_id($conn));
    if ($account_id <= 0) {
        return 0;
    }

    $row = fetch_one(
        $conn,
        "SELECT COUNT(*) AS total FROM account_notifications WHERE recipient_id = $account_id AND status = 'unread'"
    );

    return intval($row["total"] ?? 0);
}

function notification_badge_markup($count) {
    $count = intval($count);
    if ($count <= 0) {
        return "";
    }

    $label = $count > 99 ? "99+" : (string) $count;
    return '<span class="notification-badge" aria-label="' . h($label) . ' thông báo chưa đọc">' . h($label) . '</span>';
}

function generate_temp_password($length = 10) {
    $length = max(8, intval($length));
    $chars = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";
    $password = "";
    $max_index = strlen($chars) - 1;

    for ($index = 0; $index < $length; $index++) {
        $password .= $chars[random_int(0, $max_index)];
    }

    return $password;
}

function find_admin_account($conn, $username, $email) {
    $safe_username = mysqli_real_escape_string($conn, trim($username));
    $safe_email = mysqli_real_escape_string($conn, trim($email));

    return fetch_one(
        $conn,
        "SELECT id, username, email, role FROM admins WHERE username = '$safe_username' AND email = '$safe_email' LIMIT 1"
    );
}

function send_password_reset_email($to_email, $username, $temp_password) {
    $to_email = trim((string) $to_email);
    if (!filter_var($to_email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    $subject = "EduSafe AI - Mat khau tam thoi";
    $body = "Xin chao $username,\r\n\r\n"
        . "Yeu cau quen mat khau cua ban da duoc xu ly.\r\n"
        . "Mat khau tam thoi: $temp_password\r\n\r\n"
        . "Hay dang nhap va doi mat khau ngay sau khi truy cap tai khoan.\r\n"
        . "Neu ban khong yeu cau dieu nay, vui long lien he admin ngay lap tuc.\r\n\r\n"
        . "EduSafe AI";

    $headers = implode("\r\n", [
        "MIME-Version: 1.0",
        "Content-Type: text/plain; charset=UTF-8",
        "From: EduSafe AI <no-reply@edusafe-ai.local>",
        "Reply-To: no-reply@edusafe-ai.local",
    ]);

    return @mail($to_email, $subject, $body, $headers);
}

function role_label($role) {
    $labels = [
        "admin" => "Quản trị viên",
        "super_admin" => "Quản trị cấp cao",
        "student" => "Học sinh"
    ];
    return $labels[$role] ?? $role;
}

function manageable_roles($current_role) {
    if ($current_role === "admin") {
        return ["admin", "super_admin", "student"];
    }
    if ($current_role === "super_admin") {
        return ["student"];
    }
    return [];
}

function can_manage_account($current_role, $current_username, $target_role, $target_username) {
    if ($target_username === $current_username) {
        return false;
    }
    return in_array($target_role, manageable_roles($current_role), true);
}
?>
