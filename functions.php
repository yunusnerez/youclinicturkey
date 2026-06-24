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

/**
 * Load xAI API key for Grok Imagine.
 * Priority: getenv -> simple .env file parse -> data/settings fallback.
 */
function get_xai_api_key() {
    $key = getenv('XAI_API_KEY');
    if (!empty($key)) {
        return trim($key);
    }

    // Simple .env parser (no external libs)
    $envPath = __DIR__ . '/.env';
    if (file_exists($envPath) && is_readable($envPath)) {
        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#') continue;
            if (stripos($line, 'XAI_API_KEY') === 0) {
                $parts = explode('=', $line, 2);
                if (isset($parts[1])) {
                    $val = trim($parts[1]);
                    $val = trim($val, "\"'");
                    if (!empty($val)) return $val;
                }
            }
        }
    }

    // Fallback to JSON settings (owner can set via admin or direct edit)
    $data = get_data();
    if (!empty($data['settings']['xai_api_key'])) {
        return trim($data['settings']['xai_api_key']);
    }
    if (!empty($data['site_settings']['xai_api_key'])) {
        return trim($data['site_settings']['xai_api_key']);
    }

    return null;
}

/**
 * Load Gemini API key (AI Studio key).
 * Same priority as xAI.
 */
function get_gemini_api_key() {
    $key = getenv('GEMINI_API_KEY');
    if (!empty($key)) {
        return trim($key);
    }

    $envPath = __DIR__ . '/.env';
    if (file_exists($envPath) && is_readable($envPath)) {
        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#') continue;
            if (stripos($line, 'GEMINI_API_KEY') === 0) {
                $parts = explode('=', $line, 2);
                if (isset($parts[1])) {
                    $val = trim($parts[1]);
                    $val = trim($val, "\"'");
                    if (!empty($val)) return $val;
                }
            }
        }
    }

    $data = get_data();
    if (!empty($data['settings']['gemini_api_key'])) {
        return trim($data['settings']['gemini_api_key']);
    }
    if (!empty($data['site_settings']['gemini_api_key'])) {
        return trim($data['site_settings']['gemini_api_key']);
    }

    return null;
}

/**
 * Returns the chosen provider for Smile Simulator + resolved keys.
 * Possible providers: 'auto', 'xai', 'gemini', 'local'
 */
function get_smile_simulator_config() {
    $data = get_data();
    $settings = $data['settings'] ?? [];

    $provider = $settings['smile_ai_provider'] ?? 'auto';
    $geminiModel = $settings['gemini_model'] ?? 'gemini-2.0-flash';

    // Vertex Imagen model IDs (for gemini provider image editing).
    // WARNING: imagen-3.0-capability-001 is retiring June 30, 2026.
    // Prefer the latest "Editing and Customization" model from Model Garden in the correct project.
    // User can paste short ID or full path (we sanitize it).
    $editModel = $settings['vertex_imagen_edit_model'] ?? 'imagen-3.0-capability-001';
    $genModel  = $settings['vertex_imagen_gen_model']  ?? 'imagen-3.0-capability-001';

    return [
        'provider'            => $provider,
        'xai_key'             => get_xai_api_key(),
        'gemini_key'          => get_gemini_api_key(),
        'gemini_model'        => $geminiModel,
        'vertex_edit_model'   => $editModel,
        'vertex_gen_model'    => $genModel,
    ];
}

/**
 * Resize image data (string) to max dimension using GD and return as JPEG binary.
 * Returns original data on failure or if GD unavailable.
 * Used before sending user photos to xAI to control cost/latency.
 */
function resize_image_to_jpeg($imageData, $maxDim = 1280, $jpegQuality = 88) {
    if (empty($imageData) || !function_exists('imagecreatefromstring')) {
        return $imageData;
    }

    $src = @imagecreatefromstring($imageData);
    if ($src === false) {
        return $imageData;
    }

    $w = imagesx($src);
    $h = imagesy($src);

    if ($w <= $maxDim && $h <= $maxDim) {
        // No resize needed — but ensure clean JPEG output for API consistency
        ob_start();
        imagejpeg($src, null, $jpegQuality);
        $jpeg = ob_get_clean();
        imagedestroy($src);
        return $jpeg ?: $imageData;
    }

    $scale = min($maxDim / $w, $maxDim / $h);
    $newW = (int)round($w * $scale);
    $newH = (int)round($h * $scale);

    $dst = imagecreatetruecolor($newW, $newH);
    // Preserve transparency for PNGs -> white bg for dental photos
    $white = imagecolorallocate($dst, 255, 255, 255);
    imagefilledrectangle($dst, 0, 0, $newW, $newH, $white);
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $w, $h);

    ob_start();
    imagejpeg($dst, null, $jpegQuality);
    $jpeg = ob_get_clean();

    // imagedestroy() is deprecated and has no effect in PHP 8.0+
    // @imagedestroy($src);
    // @imagedestroy($dst);

    return $jpeg ?: $imageData;
}

if (!function_exists('hex_to_rgba_style')) {
    function hex_to_rgba_style($hex, $alpha = 1.0) {
        $hex = str_replace('#', '', $hex);
        if (strlen($hex) == 3) {
            $r = hexdec(substr($hex, 0, 1) . substr($hex, 0, 1));
            $g = hexdec(substr($hex, 1, 1) . substr($hex, 1, 1));
            $b = hexdec(substr($hex, 2, 1) . substr($hex, 2, 1));
        } else {
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));
        }
        return "rgba($r, $g, $b, $alpha)";
    }
}

if (!function_exists('resolve_admin_img_path')) {
    function resolve_admin_img_path($path) {
        if (empty($path)) {
            return '';
        }
        $path = trim($path);
        if (strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0 || strpos($path, '//') === 0) {
            return $path;
        }
        return '../' . $path;
    }
}

if (!function_exists('is_light_color')) {
    function is_light_color($hex) {
        $hex = str_replace('#', '', $hex);
        if (strlen($hex) == 3) {
            $r = hexdec(substr($hex, 0, 1) . substr($hex, 0, 1));
            $g = hexdec(substr($hex, 1, 1) . substr($hex, 1, 1));
            $b = hexdec(substr($hex, 2, 1) . substr($hex, 2, 1));
        } else if (strlen($hex) == 6) {
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));
        } else {
            return false;
        }
        $brightness = ($r * 299 + $g * 587 + $b * 114) / 1000;
        return ($brightness > 170);
    }
}

if (!function_exists('get_color_scheme_defaults')) {
    function get_color_scheme_defaults($bg_color, $settings = []) {
        $bg_color = $bg_color ?: '#121414';
        $is_light = is_light_color($bg_color);

        if ($is_light) {
            return [
                'text_color' => !empty($settings['text_color']) ? $settings['text_color'] : '#1b1c1c',
                'text_muted_color' => !empty($settings['text_muted_color']) ? $settings['text_muted_color'] : '#625c4e',
                'surface_lowest' => '#ffffff',
                'surface_low' => '#f4f3f3',
                'surface' => '#efeded',
                'surface_high' => '#e9e8e8',
                'surface_highest' => '#e3e2e2',
                'outline' => '#b5b3ad',
                'outline_variant' => '#e2e0d9',
                'bg_light_color' => !empty($settings['bg_light_color']) ? $settings['bg_light_color'] : '#f5f4f4',
            ];
        } else {
            return [
                'text_color' => !empty($settings['text_color']) ? $settings['text_color'] : '#e2e2e2',
                'text_muted_color' => !empty($settings['text_muted_color']) ? $settings['text_muted_color'] : '#d0c5af',
                'surface_lowest' => '#0c0f0f',
                'surface_low' => '#1a1c1c',
                'surface' => '#1e2020',
                'surface_high' => '#282a2b',
                'surface_highest' => '#333535',
                'outline' => '#99907c',
                'outline_variant' => '#4d4635',
                'bg_light_color' => !empty($settings['bg_light_color']) ? $settings['bg_light_color'] : '#1e2020',
            ];
        }
    }
}
?>

