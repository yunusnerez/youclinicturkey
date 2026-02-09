<?php
require_once '../../functions.php';
check_auth();

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$new_order_ids = $input['order'] ?? [];
$page_slug = $input['page'] ?? null;

if (!empty($new_order_ids)) {
    $data = get_data();
    
    // Determine target sections
    if ($page_slug && isset($data['pages'][$page_slug])) {
        $sections = $data['pages'][$page_slug]['sections'] ?? [];
    } else {
        $sections = $data['sections'];
    }
    
    // Create a map for easy lookup
    $section_map = [];
    foreach ($sections as $s) {
        $section_map[$s['id']] = $s;
    }

    $new_sections = [];
    foreach ($new_order_ids as $index => $id) {
        if (isset($section_map[$id])) {
            $section = $section_map[$id];
            $section['order'] = $index; // Assign new sequential order
            $new_sections[] = $section;
            unset($section_map[$id]); // Remove processed
        }
    }

    // Capture any sections that weren't in the input (just in case)
    foreach ($section_map as $s) {
        $s['order'] = count($new_sections);
        $new_sections[] = $s;
    }

    // Save back
    if ($page_slug && isset($data['pages'][$page_slug])) {
        $data['pages'][$page_slug]['sections'] = $new_sections;
    } else {
        $data['sections'] = $new_sections;
    }

    if (save_data($data)) {
        echo json_encode(['success' => true]);
    } else {
         echo json_encode(['success' => false, 'message' => 'Write failed']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'No data']);
}
?>
