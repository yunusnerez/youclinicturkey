<?php
require_once '../../functions.php';
check_auth();

$id = $_GET['id'] ?? null;
$dir = $_GET['dir'] ?? null;

if ($id && $dir) {
    $data = get_data();
    $sections = $data['sections'];
    
    // Find index
    $index = -1;
    foreach ($sections as $i => $s) {
        if ($s['id'] === $id) {
            $index = $i;
            break;
        }
    }

    if ($index !== -1) {
        if ($dir === 'up' && $index > 0) {
            // Swap with previous
            $temp = $sections[$index - 1]['order'];
            $sections[$index - 1]['order'] = $sections[$index]['order'];
            $sections[$index]['order'] = $temp;
        } elseif ($dir === 'down' && $index < count($sections) - 1) {
             // Swap with next
             $temp = $sections[$index + 1]['order'];
             $sections[$index + 1]['order'] = $sections[$index]['order'];
             $sections[$index]['order'] = $temp;
        }
        
        // Re-sort array just in case orders got messy, strictly for the save
        // Actually best to swap the array elements directly if using order property
        // But for now let's just swap the 'order' integer values which is what get_sorted_sections uses
        
        $data['sections'] = $sections;
        save_data($data);
    }
}

header('Location: ../index.php');
exit;
?>
