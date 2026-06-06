<?php
require_once __DIR__ . '/../config.php';

// Tables and columns to check (primary key assumed to be 'id')
$targets = [
    'admins' => ['full_name'],
    'students' => ['full_name'],
    'schools' => ['name','address'],
    'classes' => ['name','teacher_name'],
    'alerts' => ['title','recommendation','review_note'],
    'risk_assessments' => ['content_excerpt','factors','recommendation'],
    'surveys' => ['note','class_name','student_code'],
    'chatbot_conversations' => ['message','bot_reply'],
    'account_notifications' => ['title','message'],
];

// Create backup table
$create_backup = "CREATE TABLE IF NOT EXISTS mojibake_backups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_name VARCHAR(100),
    pk_name VARCHAR(100),
    pk_value VARCHAR(255),
    column_name VARCHAR(100),
    original_text LONGTEXT,
    converted_text LONGTEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if (!mysqli_query($conn, $create_backup)) {
    echo "Failed to create backup table: " . mysqli_error($conn) . "\n";
    exit(1);
}

function looks_like_mojibake($s) {
    if ($s === null || $s === '') return false;
    // common mojibake markers
    return preg_match('/[ÃÂâÄ]|á»|Ä|â|Ã¡|Ã |Ã£|Ã¨|Ã©|Ä©/u', $s) === 1;
}

function convert_mojibake($s) {
    if ($s === null) return $s;
    // try CP1252 -> UTF-8 conversion first
    $try = @iconv('CP1252', 'UTF-8//TRANSLIT', $s);
    if ($try !== false && $try !== $s && !looks_like_mojibake($try)) {
        return $try;
    }
    // try ISO-8859-1
    $try2 = @mb_convert_encoding($s, 'UTF-8', 'ISO-8859-1');
    if ($try2 !== false && $try2 !== $s && !looks_like_mojibake($try2)) {
        return $try2;
    }

    // fallback: apply common token replacements observed from mojibake
    $map = [
        'Ã '=>'à','Ã¡'=>'á','áº¡'=>'ạ','áº£'=>'ả','Ã£'=>'ã','Ã¢'=>'â','áº§'=>'ầ','áº¥'=>'ấ','áº­'=>'ậ','áº©'=>'ẩ','áº«'=>'ẫ','Äƒ'=>'ă','áº±'=>'ằ','áº¯'=>'ắ','áº·'=>'ặ','áº³'=>'ẳ','áºµ'=>'ẵ',
        'Ã¨'=>'è','Ã©'=>'é','áº¹'=>'ẹ','áº»'=>'ẻ','áº½'=>'ẽ','Ãª'=>'ê','á»'=>'ề','áº¿'=>'ế','á»‡'=>'ệ','á»ƒ'=>'ể','á»…'=>'ễ',
        'Ã¬'=>'ì','Ã­'=>'í','á»‹'=>'ị','á»‰'=>'ỉ','Ä©'=>'ĩ',
        'Ã²'=>'ò','Ã³'=>'ó','á»'=>'ọ','á»'=>'ỏ','Ãµ'=>'õ','Ã´'=>'ô','á»“'=>'ồ','á»‘'=>'ố','á»™'=>'ộ','á»•'=>'ổ','á»—'=>'ỗ','Æ¡'=>'ơ','á»'=>'ờ','á»›'=>'ớ','á»£'=>'ợ','á»Ÿ'=>'ở','á»¡'=>'ỡ',
        'Ã¹'=>'ù','Ãº'=>'ú','á»¥'=>'ụ','á»§'=>'ủ','Å©'=>'ũ','Æ°'=>'ư','á»«'=>'ừ','á»©'=>'ứ','á»±'=>'ự','á»­'=>'ử','á»¯'=>'ữ',
        'Ã½'=>'ỳ','á»µ'=>'ý','á»·'=>'ỵ','á»¹'=>'ỷ','Ä‘'=>'đ',
        'Ã€'=>'À','Ãƒ'=>'Ã•','Ã‚'=>'Â','ÃŠ'=>'Ê','Ã–'=>'Ö','Ã˜'=>'Ø','Ã…'=>'Å'
    ];
    $res = strtr($s, $map);
    // collapse odd sequences
    $res = preg_replace('/\s+/', ' ', $res);
    return $res;
}

$total_fixed = 0;
foreach ($targets as $table => $cols) {
    foreach ($cols as $col) {
        // fetch rows where column contains suspicious bytes (quick filter)
        $sql = "SELECT id, `$col` FROM `$table` WHERE `$col` IS NOT NULL LIMIT 10000";
        $result = mysqli_query($conn, $sql);
        if (!$result) continue;
        while ($row = mysqli_fetch_assoc($result)) {
            $id = $row['id'];
            $val = $row[$col];
            if (!looks_like_mojibake($val)) continue;
            $new = convert_mojibake($val);
            if ($new === $val || $new === null) continue;
            // backup
            $stmt = mysqli_prepare($conn, "INSERT INTO mojibake_backups(table_name, pk_name, pk_value, column_name, original_text, converted_text) VALUES (?, ?, ?, ?, ?, ?)");
            $pk = 'id';
            mysqli_stmt_bind_param($stmt, 'ssisss', $table, $pk, $id, $col, $val, $new);
            mysqli_stmt_execute($stmt);
            // update
            $up = mysqli_prepare($conn, "UPDATE `$table` SET `$col` = ? WHERE `$pk` = ?");
            mysqli_stmt_bind_param($up, 'si', $new, $id);
            mysqli_stmt_execute($up);
            $total_fixed++;
            echo "Fixed $table.$col (id=$id)\n";
        }
    }
}

echo "Done. Total fixed: $total_fixed. Backups in table mojibake_backups.\n";
?>