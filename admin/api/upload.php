<?php
require_once '../../functions.php';
check_auth();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $file = $_FILES['file'];
    
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $message = 'Upload error code: ' . $file['error'];
        switch ($file['error']) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                $message = 'File is too large. Max upload size exceeded.';
                break;
            case UPLOAD_ERR_PARTIAL:
                $message = 'File was only partially uploaded.';
                break;
            case UPLOAD_ERR_NO_FILE:
                $message = 'No file was uploaded.';
                break;
            case UPLOAD_ERR_NO_TMP_DIR:
                $message = 'Missing a temporary folder.';
                break;
            case UPLOAD_ERR_CANT_WRITE:
                $message = 'Failed to write file to disk.';
                break;
            case UPLOAD_ERR_EXTENSION:
                $message = 'File upload stopped by extension.';
                break;
        }
        echo json_encode(['success' => false, 'message' => $message]);
        exit;
    }

    if (empty($file['tmp_name']) || !file_exists($file['tmp_name'])) {
        echo json_encode(['success' => false, 'message' => 'Temp file not found.']);
        exit;
    }

    // Robust validation
    try {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);
    } catch (Exception $e) {
        // Fallback or error
        echo json_encode(['success' => false, 'message' => 'MIME detection failed: ' . $e->getMessage()]);
        exit;
    }

    $allowedMimes = [
        'image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml', 'image/bmp', 'image/tiff',
        'video/mp4', 'video/webm', 'video/quicktime', 'video/x-msvideo', 'video/mpeg', 'video/ogg'
    ];

    // Debugging: uncomment if needed to see what mime type is detected
    // error_log("Detected MIME: " . $mimeType);

    if (!in_array($mimeType, $allowedMimes)) {
        echo json_encode(['success' => false, 'message' => 'Invalid file type (' . $mimeType . '). Allowed: JPG, PNG, GIF, WEBP, SVG, BMP, TIFF, MP4, WEBM, MOV, AVI.']);
        exit;
    }

    $uploadDir = __DIR__ . '/../../uploads/images/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Generate unique name
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('img_') . '.' . $ext;
    $targetPath = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        // Return relative path for frontend
        $publicUrl = 'uploads/images/' . $filename;
        echo json_encode(['success' => true, 'url' => $publicUrl]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Upload failed. Check permissions.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'No file uploaded.']);
}
?>
