<?php
$session_dir = __DIR__ . DIRECTORY_SEPARATOR . "storage" . DIRECTORY_SEPARATOR . "sessions";

if (!is_dir($session_dir)) {
    mkdir($session_dir, 0777, true);
}

session_save_path($session_dir);
?>
