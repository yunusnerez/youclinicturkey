<?php
header('Content-Type: application/json');
require_once '../functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$section_id = $_POST['section_id'] ?? '';
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$message = trim($_POST['message'] ?? '');

if (empty($section_id) || empty($name) || empty($email)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in required fields (Name, Email).']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
    exit;
}

// Google reCAPTCHA Verification
$recaptcha_response = $_POST['g-recaptcha-response'] ?? '';
if (empty($recaptcha_response)) {
    echo json_encode(['success' => false, 'message' => 'Please complete the reCAPTCHA verification.']);
    exit;
}

$recaptcha_secret = '6LdY6rssAAAAAGQgOtzmjj14WiMFKyG4ELJ7NTHX';
$verify_response = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret=' . $recaptcha_secret . '&response=' . $recaptcha_response);
$response_data = json_decode($verify_response);

if (!$response_data->success) {
    echo json_encode(['success' => false, 'message' => 'reCAPTCHA verification failed. Please try again.']);
    exit;
}

// Get the target email from the section data
$data = get_data();
$target_email = '';

// Check in sections (home page)
foreach ($data['sections'] ?? [] as $section) {
    if ($section['id'] === $section_id && isset($section['data']['form_email'])) {
        $target_email = $section['data']['form_email'];
        break;
    }
}

// Check in pages if not found
if (empty($target_email) && isset($data['pages'])) {
    foreach ($data['pages'] as $page) {
        foreach ($page['sections'] ?? [] as $section) {
             if ($section['id'] === $section_id && isset($section['data']['form_email'])) {
                $target_email = $section['data']['form_email'];
                break 2;
            }
        }
    }
}

if (empty($target_email)) {
    // Fallback to site setting email or default
    $target_email = $data['site_settings']['contact_email'] ?? 'admin@example.com';
}

$to = $target_email; // We keep this logic for reference or future use, but won't mail() anymore.
$email_subject = "New Contact Form Submission from $name";

// Prepare message data
$newMessage = [
    'id' => uniqid('msg_'),
    'timestamp' => date('Y-m-d H:i:s'),
    'section_id' => $section_id,
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'message' => $message,
    'read' => false
];

// Save to data/messages.json
$messagesFile = '../data/messages.json';
$messages = [];

if (file_exists($messagesFile)) {
    $json = file_get_contents($messagesFile);
    $messages = json_decode($json, true) ?? [];
}

// Prepend new message
array_unshift($messages, $newMessage);

if (file_put_contents($messagesFile, json_encode($messages, JSON_PRETTY_PRINT))) {
    echo json_encode(['success' => true, 'message' => 'Your message has been received. Thank you!']);
} else {
    // Log error if file write fails, but frontend should just show error
    error_log("Failed to write to $messagesFile");
    echo json_encode(['success' => false, 'message' => 'Failed to save message. Please try again later.']);
}
