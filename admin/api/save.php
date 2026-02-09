<?php
require_once '../../functions.php';
check_auth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? uniqid('section_');
    $type = $_POST['type'] ?? 'features';
    $order = $_POST['order'] ?? 99;
    $post_data = $_POST['data'] ?? [];
    $is_new = $_POST['is_new'] == '1';

    $page_slug = $_POST['page'] ?? null;
    $data = get_data();
    
    // Determine target sections array
    if ($page_slug && isset($data['pages'][$page_slug])) {
        $sections = $data['pages'][$page_slug]['sections'] ?? [];
    } else {
        $sections = $data['sections'];
    }

    $new_section = [
        'id' => $id,
        'type' => $type,
        'order' => (int)$order,
        'data' => $post_data
    ];

    if ($is_new) {
        $sections[] = $new_section;
    } else {
        foreach ($sections as $i => $s) {
            if ($s['id'] === $id) {
                $sections[$i] = $new_section;
                break;
            }
        }
    }

    // Save back to correct location
    if ($page_slug && isset($data['pages'][$page_slug])) {
        $data['pages'][$page_slug]['sections'] = $sections;
        save_data($data);
        header("Location: ../pages.php"); // Redirect to pages list
    } else {
        $data['sections'] = $sections;
        save_data($data);
        header('Location: ../index.php');
    }
    exit;
}
?>
