<?php
ob_start();

$files = [
    'src/Config/Database.php',
    'src/Models/StudentClass.php',
    'src/Models/Score.php',
    'src/Models/StudentFee.php',
    'src/Models/SchoolClass.php',
    'src/Models/User.php',
    'src/Controllers/ClassController.php'
];

foreach ($files as $file) {
    $path = __DIR__ . '/' . $file;
    if (file_exists($path)) {
        include_once $path;
    } else {
        echo "File not found: $file\n";
    }
}

$output = ob_get_clean();

if (strlen($output) > 0) {
    echo "FAIL: Whitespace or output detected!\n";
    echo "Length: " . strlen($output) . "\n";
    echo "Content (hex): " . bin2hex($output) . "\n";
    echo "Content (raw): [" . $output . "]\n";
} else {
    echo "PASS: No whitespace detected.\n";
}
