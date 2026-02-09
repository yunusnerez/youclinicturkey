<?php
// Expects $sections to be defined
foreach ($sections as $section) {
    $type = $section['type'];
    $data = $section['data'];
    
    // Safety check for unsaved new sections
    if(empty($data)) continue;

    // Load component template
    $componentFile = __DIR__ . '/' . $type . '.php'; // components/type.php
    // Fix path if this file is included from root
    if (file_exists($componentFile)) {
        include $componentFile;
    } else {
        echo "<!-- Component $type not found -->";
    }
}
?>
