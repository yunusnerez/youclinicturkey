<?php

function get_data() {
    $file = __DIR__ . '/data/data.json';
    if (!file_exists($file)) {
        return ['site_settings' => [], 'sections' => []];
    }
    $json = file_get_contents($file);
    return json_decode($json, true);
}

function save_data($data) {
    $file = __DIR__ . '/data/data.json';
    return file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function get_sorted_sections($data) {
    $sections = $data['sections'] ?? [];
    usort($sections, function($a, $b) {
        return ($a['order'] ?? 0) <=> ($b['order'] ?? 0);
    });
    return $sections;
}

// Security Helper
function check_auth() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
        header('Location: /admin/login.php');
        exit;
    }
}
?>
