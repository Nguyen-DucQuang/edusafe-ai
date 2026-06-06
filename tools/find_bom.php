<?php
$root = realpath(__DIR__ . '/../');
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
$exts = ['php','html','js','css'];
$found = [];
foreach ($it as $f) {
    if (!$f->isFile()) continue;
    $ext = strtolower(pathinfo($f->getFilename(), PATHINFO_EXTENSION));
    if (!in_array($ext, $exts, true)) continue;
    $h = fopen($f->getPathname(), 'rb');
    $bytes = fread($h, 3);
    fclose($h);
    if ($bytes === "\xEF\xBB\xBF") {
        $found[] = substr($f->getPathname(), strlen($root)+1);
    }
}
foreach ($found as $p) echo $p . "\n";
if (empty($found)) echo "No BOM files\n";
?>