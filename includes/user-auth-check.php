<?php
require_once __DIR__ . "/../session_config.php";
session_start();

if (!isset($_SESSION["admin"])) {
    $request_uri = $_SERVER["REQUEST_URI"] ?? "";
    if ($request_uri !== "") {
        $_SESSION["redirect_after_login"] = $request_uri;
    }

    $script = $_SERVER["SCRIPT_NAME"] ?? "";
    $base = rtrim(str_replace("\\", "/", dirname($script)), "/");
    $base = preg_replace("#/(student|admin|api)$#", "", $base);
    header("Location: " . $base . "/auth/login.php");
    exit;
}

if (($_SESSION["role"] ?? "") === "student") {
    $script = str_replace("\\", "/", $_SERVER["SCRIPT_NAME"] ?? "");
    $allowed_member_pages = [
        "/student/survey.php",
        "/student/thank-you.php",
        "/student/chatbot.php",
    ];
    $is_allowed = false;
    foreach ($allowed_member_pages as $allowed_page) {
        if (strpos($script, $allowed_page) !== false) {
            $is_allowed = true;
            break;
        }
    }
    if (!$is_allowed) {
        $base = preg_replace("#/(student/.*|[^/]+\\.php)$#", "", $script);
        header("Location: " . $base . "/admin/forms/index.php");
        exit;
    }
}
?>
