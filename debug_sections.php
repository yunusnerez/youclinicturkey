<?php
require_once 'functions.php';

echo "Current Directory: " . __DIR__ . "\n";
echo "Certificates File Path: " . __DIR__ . "/components/certificates.php\n";
echo "File Exists (direct): " . (file_exists(__DIR__ . "/components/certificates.php") ? "YES" : "NO") . "\n";

$data = get_data();
$sections = get_sorted_sections($data);

echo "Sections Found: " . count($sections) . "\n";
foreach ($sections as $section) {
    $type = $section['type'];
    $path = "components/{$type}.php";
    $full_path = __DIR__ . "/" . $path;
    $exists = file_exists($full_path);
    
    echo "Section: " . str_pad($type, 15) . " | Order: " . ($section['order'] ?? 'N/A') . " | File: " . ($exists ? "OK" : "MISSING") . " | Path: $path\n";
    if ($type === 'certificates') {
        echo "   -> Title: " . ($section['data']['title'] ?? 'None') . "\n";
        echo "   -> Items: " . count($section['data']['items'] ?? []) . "\n";
    }
}
?>
