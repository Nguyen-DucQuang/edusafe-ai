<?php
// Usage: php tools/convert-encoding.php
$root = realpath(__DIR__ . '/../');
$exts = ['php','html','inc','js','css','txt','md'];
$rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
foreach ($rii as $file) {
    if (!$file->isFile()) continue;
    $path = $file->getPathname();
    $rel = substr($path, strlen($root) + 1);
    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    if (!in_array($ext, $exts, true)) continue;
    $contents = file_get_contents($path);
    if ($contents === false) continue;
    // Detect encoding (skip UTF-8 BOM alias which is not supported by mb_detect_encoding)
    $enc = mb_detect_encoding($contents, ['UTF-8','Windows-1252','ISO-8859-1','CP1252','ASCII'], true);
    // Check for UTF-8 BOM
    if ($enc === false && substr($contents, 0, 3) === "\xEF\xBB\xBF") {
        $enc = 'UTF-8';
    }
    if ($enc === false) {
        echo "Could not detect encoding for: $rel\n";
        continue;
    }
    if (strtoupper($enc) === 'UTF-8' || strtoupper($enc) === 'UTF-8-SIG') {
        continue; // already UTF-8
    }
    echo "Converting $rel from $enc to UTF-8\n";
    $converted = @iconv($enc, 'UTF-8//TRANSLIT', $contents);
    if ($converted === false) {
        echo "  Failed to convert $rel\n";
        continue;
    }
    // backup
    copy($path, $path . '.bak');
    file_put_contents($path, $converted);
}
echo "Done. Backups created with .bak suffix.\n";
