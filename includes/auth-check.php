<?php
require_once __DIR__ . "/../session_config.php";
session_start();

if (!isset($_SESSION["admin"])) {
    $script = $_SERVER["SCRIPT_NAME"] ?? "";
    $base = preg_replace("#/admin/.*$#", "", $script);
    header("Location: " . $base . "/auth/login.php");
    exit;
}

$role = $_SESSION["role"] ?? "admin";
$script = str_replace("\\", "/", $_SERVER["SCRIPT_NAME"] ?? "");
$base = preg_replace("#/admin/.*$#", "", $script);

$blocked_paths = [];
if (in_array($role, ["super_admin", "student"], true)) {
    $blocked_paths = array_merge($blocked_paths, [
        "/admin/users/",
        "/admin/schools/",
        "/admin/school-climate/",
    ]);
}
if ($role === "student") {
    $blocked_paths = array_merge($blocked_paths, [
        "/admin/classes/",
        "/admin/forms/create.php",
        "/admin/forms/edit.php",
        "/admin/forms/share.php",
        "/admin/forms/responses.php",
        "/admin/forms/delete.php",
        "/admin/forms/delete-response.php",
        "/admin/peer-support/matching.php",
        "/admin/peer-support/reports.php",
    ]);
}

foreach ($blocked_paths as $blocked_path) {
    if (strpos($script, $blocked_path) !== false) {
        header("Location: " . $base . "/admin/dashboard.php");
        exit;
    }
}
?>
