<?php
require_once '../../functions.php';
check_auth();

$id = $_GET['id'] ?? null;
$page_slug = $_GET['page'] ?? null;

if ($id) {
    $data = get_data();
    
    // Determine target sections
    if ($page_slug && isset($data['pages'][$page_slug])) {
        $sections = $data['pages'][$page_slug]['sections'] ?? [];
    } else {
        $sections = $data['sections'];
    }
    
    $new_sections = array_filter($sections, function($s) use ($id) {
        return $s['id'] !== $id;
    });

    // Re-index keys
    $new_sections = array_values($new_sections);

    // Save back
    if ($page_slug && isset($data['pages'][$page_slug])) {
        $data['pages'][$page_slug]['sections'] = $new_sections;
    } else {
        $data['sections'] = $new_sections;
    }
    
    save_data($data);
}

$redirect_url = '../index.php' . ($page_slug ? '?page=' . urlencode($page_slug) : '');
header('Location: ' . $redirect_url);
exit;
?>
