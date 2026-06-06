<?php
require_once __DIR__ . "/functions.php";

function openai_config_value($name, $default = "") {
    static $loaded = false;
    static $local_values = [];

    if (!$loaded) {
        $local_config = __DIR__ . "/../config/local.php";
        if (is_file($local_config)) {
            require_once $local_config;
            $local_values["api_key"] = $gemini_api_key ?? ($openai_api_key ?? "");
            $local_values["model"] = $gemini_model ?? ($openai_model ?? "");
        }
        $loaded = true;
    }

    if ($name === "api_key") {
        $env = getenv("GEMINI_API_KEY");
        if ($env !== false && trim($env) !== "") {
            return trim($env);
        }
        return trim($local_values["api_key"] ?? $default);
    }

    if ($name === "model") {
        $env = getenv("GEMINI_MODEL");
        if ($env !== false && trim($env) !== "") {
            return trim($env);
        }
        return trim($local_values["model"] ?? $default);
    }

    return $default;
}

function openai_is_configured() {
    $api_key = openai_config_value("api_key");
    return $api_key !== "" && $api_key !== "YOUR_GEMINI_API_KEY" && $api_key !== "YOUR_OPENAI_API_KEY";
}

function openai_last_error($message = null) {
    static $last_error = "";
    if ($message !== null) {
        $last_error = $message;
    }
    return $last_error;
}

function openai_response_text($instructions, $input, $max_output_tokens = 700, $response_mime_type = "") {
    openai_last_error("");
    $api_key = openai_config_value("api_key");
    if ($api_key === "" || $api_key === "YOUR_GEMINI_API_KEY" || $api_key === "YOUR_OPENAI_API_KEY") {
        openai_last_error("Chưa cấu hình Gemini API key.");
        return "";
    }
    if (!function_exists("curl_init")) {
        openai_last_error("PHP chưa bật extension cURL.");
        return "";
    }

    $generation_config = [
        "temperature" => 0.55,
        "topP" => 0.9,
        "maxOutputTokens" => $max_output_tokens,
    ];
    if ($response_mime_type !== "") {
        $generation_config["responseMimeType"] = $response_mime_type;
    }

    $payload = [
        "systemInstruction" => [
            "parts" => [["text" => $instructions]],
        ],
        "contents" => [[
            "role" => "user",
            "parts" => [["text" => $input]],
        ]],
        "generationConfig" => $generation_config,
    ];

    $configured_model = openai_config_value("model", "gemini-2.5-flash");
    $models = array_values(array_unique([$configured_model, "gemini-2.0-flash", "gemini-1.5-flash"]));
    $raw = false;
    $status = 0;
    $curl_error = "";
    $data = null;

    foreach ($models as $model) {
        $url = "https://generativelanguage.googleapis.com/v1beta/models/" . rawurlencode($model) . ":generateContent";
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "x-goog-api-key: " . $api_key,
            ],
            CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
            CURLOPT_TIMEOUT => 30,
        ]);

        $raw = curl_exec($ch);
        $curl_error = curl_error($ch);
        $status = intval(curl_getinfo($ch, CURLINFO_HTTP_CODE));
        curl_close($ch);

        $data = is_string($raw) ? json_decode($raw, true) : null;
        $message = is_array($data) ? ($data["error"]["message"] ?? "") : "";
        $retryable = $status === 429 || stripos($message, "high demand") !== false || stripos($message, "overloaded") !== false;
        if ($raw !== false && $status >= 200 && $status < 300) {
            break;
        }
        if (!$retryable) {
            break;
        }
    }

    if ($raw === false) {
        openai_last_error("Không gọi được Gemini API: " . $curl_error);
        return "";
    }

    if ($status < 200 || $status >= 300) {
        $api_message = $data["error"]["message"] ?? ("HTTP " . $status);
        openai_last_error("Gemini API lỗi: " . $api_message);
        return "";
    }

    if (!is_array($data)) {
        openai_last_error("Gemini API trả dữ liệu không hợp lệ.");
        return "";
    }

    $parts = [];
    foreach (($data["candidates"] ?? []) as $candidate) {
        foreach (($candidate["content"]["parts"] ?? []) as $part) {
            if (isset($part["text"]) && is_string($part["text"])) {
                $parts[] = $part["text"];
            }
        }
    }

    $text = trim(implode("\n", $parts));
    if ($text === "") {
        $finish_reason = $data["candidates"][0]["finishReason"] ?? "không rõ";
        openai_last_error("Gemini API không trả nội dung phản hồi. Lý do: " . $finish_reason);
    }
    return $text;
}

function openai_json_response($instructions, $input, $fallback, $max_output_tokens = 700) {
    $json_instructions = $instructions . "\nChỉ trả về JSON hợp lệ, không bọc markdown, không thêm chữ ngoài JSON.";
    $text = openai_response_text($json_instructions, $input, $max_output_tokens, "application/json");
    if ($text === "") {
        return $fallback;
    }

    $text = trim($text);
    $text = preg_replace('/^```(?:json)?\s*/i', "", $text);
    $text = preg_replace('/\s*```$/', "", $text);
    $data = json_decode($text, true);
    if (is_string($data)) {
        $decoded_string = json_decode($data, true);
        if (is_array($decoded_string)) {
            $data = $decoded_string;
        }
    }

    if (!is_array($data)) {
        $start = strpos($text, "{");
        $end = strrpos($text, "}");
        if ($start !== false && $end !== false && $end > $start) {
            $json = substr($text, $start, $end - $start + 1);
            $data = json_decode($json, true);
        }
    }

    if (!is_array($data)) {
        openai_last_error("Gemini API không trả JSON đúng định dạng.");
        return $fallback;
    }

    return array_merge($fallback, $data);
}

function openai_analyze_student_message($message, $conversation_context = "") {
    $risk = text_risk_score($message);
    $fallback = [
        "risk_score" => $risk,
        "emotion" => $risk >= 60 ? "Căng thẳng cao" : ($risk >= 30 ? "Cần theo dõi" : "Ổn định"),
        "reply" => $risk >= 60
            ? "Mình nghe thấy bạn đang chịu nhiều áp lực. Trước hết, hãy rời khỏi nơi khiến bạn thấy không an toàn nếu có thể và tìm ngay một người lớn đáng tin cậy như giáo viên, phụ huynh hoặc chuyên viên tâm lý. Bạn có thể nói thêm điều gì đang làm bạn thấy nặng nhất lúc này không?"
            : "Mình đang lắng nghe bạn. Bạn có thể kể thêm chuyện gì vừa xảy ra hoặc điều gì làm cảm xúc này mạnh lên hôm nay không? Mình sẽ đi từng bước cùng bạn.",
        "source" => "fallback",
        "error" => "",
    ];

    $instructions = "Bạn là EduSafe AI, chatbot hỗ trợ tâm lý học đường cho học sinh Việt Nam. Mục tiêu là trả lời hữu ích nhất có thể: ấm áp, cụ thể, ngắn gọn, nhớ ngữ cảnh gần đây, không sáo rỗng. Không chẩn đoán bệnh, không thay thế chuyên viên. Nếu học sinh hỏi bài học, mâu thuẫn bạn bè, bắt nạt, áp lực gia đình hoặc cảm xúc cá nhân, hãy đưa 1-3 bước thực tế phù hợp. Nếu có dấu hiệu tự hại, bạo lực, bị đe dọa, lạm dụng hoặc khẩn cấp, ưu tiên an toàn ngay: khuyên liên hệ người lớn đáng tin cậy, giáo viên, chuyên viên hoặc số khẩn cấp địa phương. Không lặp lại cùng một câu cảm ơn quá nhiều. Kết thúc bằng tối đa một câu hỏi mở phù hợp. Trả lời bằng JSON với các khóa: risk_score số nguyên 0-100, emotion chuỗi ngắn tiếng Việt, reply lời nhắn tiếng Việt tự nhiên 2-5 câu.";

    $input = "Ngữ cảnh hội thoại gần đây:\n" . ($conversation_context !== "" ? $conversation_context : "Chưa có ngữ cảnh trước đó.")
        . "\n\nTin nhắn mới nhất của học sinh:\n" . $message;
    $result = openai_json_response($instructions, $input, $fallback, 800);

    $used_ai = openai_last_error() === "";
    $result["risk_score"] = max(0, min(100, intval($result["risk_score"] ?? $fallback["risk_score"])));
    $result["emotion"] = trim($result["emotion"] ?? $fallback["emotion"]);
    $result["reply"] = trim($result["reply"] ?? $fallback["reply"]);
    $result["source"] = $used_ai ? "gemini" : "fallback";
    $result["error"] = openai_last_error();

    return $result;
}

function openai_assess_peer_support($content) {
    $score = text_risk_score($content);
    $fallback = [
        "severity" => $score >= 70 ? "Khẩn cấp" : ($score >= 40 ? "Cao" : "Trung bình"),
        "status" => $score >= 40 ? "Chuyển người phụ trách" : "Chờ Mentor Hỗ Trợ",
    ];

    $instructions = "Phân loại yêu cầu hỗ trợ bạn bè trong trường học. Trả về JSON hợp lệ với severity là một trong: Trung bình, Cao, Khẩn cấp; status là một trong: Chờ Mentor Hỗ Trợ, Chuyển người phụ trách. Ưu tiên an toàn: tự hại, bạo lực, đe dọa, lạm dụng hoặc khủng hoảng phải là Khẩn cấp và Chuyển người phụ trách.";
    $result = openai_json_response($instructions, "Nội dung yêu cầu: " . $content, $fallback, 300);

    $allowed_severity = ["Trung bình", "Cao", "Khẩn cấp"];
    $allowed_status = ["Chờ Mentor Hỗ Trợ", "Chuyển người phụ trách"];
    if (!in_array($result["severity"], $allowed_severity, true)) {
        $result["severity"] = $fallback["severity"];
    }
    if (!in_array($result["status"], $allowed_status, true)) {
        $result["status"] = $fallback["status"];
    }

    return $result;
}

function openai_peer_matching_reason($request, $mentor) {
    if (!$mentor) {
        return "Chưa có Mentor Hỗ Trợ sẵn sàng trong hệ thống.";
    }

    $fallback = "Ưu tiên Mentor Hỗ Trợ đang sẵn sàng, có kinh nghiệm phù hợp để hỗ trợ ban đầu và chuyển người phụ trách khi cần.";
    $instructions = "Bạn hỗ trợ admin trường học ghép Mentor Hỗ Trợ. Viết đúng 1 câu tiếng Việt, ngắn gọn, không chẩn đoán, không lộ dữ liệu nhạy cảm.";
    $input = "Yêu cầu: chủ đề=" . ($request["topic"] ?? "")
        . "; ưu tiên hỗ trợ=" . ($request["preferred_support"] ?? "")
        . "; mức độ=" . ($request["severity"] ?? "")
        . ". Mentor: tên=" . ($mentor["full_name"] ?? "")
        . "; lớp=" . ($mentor["class_name"] ?? "")
        . "; thế mạnh=" . ($mentor["strengths"] ?? "") . ".";
    $text = openai_response_text($instructions, $input, 160);

    return $text !== "" ? $text : $fallback;
}
?>
