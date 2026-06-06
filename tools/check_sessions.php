<?php
$dir = __DIR__ . '/../storage/sessions';
$files = glob($dir . '/sess_*');
foreach ($files as $f) {
    $c = file_get_contents($f);
    if ($c === false) continue;
    if (strpos($c, 'Ã') !== false || preg_match('/[\x80-\xFF]/', $c)) {
        echo basename($f) . ": " . $c . "\n";
    }
}
?>