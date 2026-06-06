<?php
require_once __DIR__ . "/functions.php";
$page_title = $page_title ?? "EduSafe AI";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo h($page_title); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <?php $style_version = @filemtime(__DIR__ . "/../assets/css/style.css") ?: time(); ?>
    <link rel="stylesheet" href="<?php echo h(app_url('assets/css/style.css?v=' . $style_version)); ?>">
    <!-- Favicon -->
    <link rel="icon" href="<?php echo h(app_url('img/logoedusafe.png')); ?>" sizes="32x32">
    <link rel="shortcut icon" href="<?php echo h(app_url('img/logoedusafe.png')); ?>">
    <meta name="theme-color" content="#004ac6">
</head>
<body>
