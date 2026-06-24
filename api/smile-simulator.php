<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../functions.php';

// Enable error reporting for debugging but capture it
ini_set('display_errors', 0);
error_reporting(E_ALL);

$xaiKey = get_xai_api_key();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method. Only POST is allowed.']);
    exit;
}

// Check if image data is uploaded
$rawImage = '';
if (isset($_FILES['image'])) {
    if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $rawImage = file_get_contents($_FILES['image']['tmp_name']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error uploading file. Code: ' . $_FILES['image']['error']]);
        exit;
    }
} elseif (isset($_POST['image'])) {
    // Check if it's base64 data URI
    $rawImage = $_POST['image'];
    if (preg_match('/^data:image\/(\w+);base64,/', $rawImage, $type)) {
        $rawImage = substr($rawImage, strpos($rawImage, ',') + 1);
        $rawImage = base64_decode($rawImage);
        if ($rawImage === false) {
            echo json_encode(['success' => false, 'message' => 'Base64 decode failed.']);
            exit;
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid base64 image data.']);
        exit;
    }
} else {
    echo json_encode(['success' => false, 'message' => 'No image provided. Please upload an image or provide base64 data.']);
    exit;
}

// === SECURITY: MIME, size, validity + preprocessing ===
$finfo = false;
$mimeType = null;
try {
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->buffer($rawImage);
} catch (Exception $e) {
    // continue with fallback checks
}

$allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
if ($mimeType && !in_array($mimeType, $allowedMimes)) {
    echo json_encode(['success' => false, 'message' => 'Invalid file type (' . $mimeType . '). Only JPG, PNG and WEBP allowed for smile simulation.']);
    exit;
}

$decodedSize = strlen($rawImage);
if ($decodedSize > 10 * 1024 * 1024) { // 10 MB hard limit on decoded bytes
    echo json_encode(['success' => false, 'message' => 'Image too large. Maximum 10 MB allowed.']);
    exit;
}

// Validate it is a real image and (optionally) resize for API efficiency + cost control
$rawImage = resize_image_to_jpeg($rawImage, 1280, 88);
if (empty($rawImage)) {
    echo json_encode(['success' => false, 'message' => 'Could not process uploaded image (corrupt or unsupported format).']);
    exit;
}

// Re-check size after possible resize
if (strlen($rawImage) > 8 * 1024 * 1024) {
    // Should not happen after resize, but guard
    echo json_encode(['success' => false, 'message' => 'Processed image still too large.']);
    exit;
}

// === LOAD USER PREFERENCE FROM ADMIN SETTINGS ===
$config = get_smile_simulator_config();
$provider     = $config['provider'];      // auto | xai | gemini | local
$xaiKey       = $config['xai_key'];
$geminiKey    = $config['gemini_key'];
$geminiModel  = $config['gemini_model'];

// Determine if we are using Service Account or API Key (legacy Google paths kept for compatibility)
$keyFile = __DIR__ . '/../google-key.json';
$vertexEnabled = false;
$keyData = null;
$errorMsg = '';
$imageError = '';
$analysisError = '';

if (file_exists($keyFile)) {
    $keyData = json_decode(file_get_contents($keyFile), true);
    if (isset($keyData['private_key']) && isset($keyData['client_email']) && isset($keyData['project_id'])) {
        $vertexEnabled = true;
    }
}

// Gemini key already resolved via get_smile_simulator_config() above as $geminiKey
// $geminiModel is also available from config.

// Helper to base64url encode
if (!function_exists('base64UrlEncode')) {
    function base64UrlEncode($data) {
        return str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($data));
    }
}

// Sanitize model ID: user may paste the full "publishers/google/models/imagen-3.0-capability-001"
// We only want the short name after the last slash for the :predict URL.
if (!function_exists('sanitizeVertexModelId')) {
    function sanitizeVertexModelId($rawId) {
        if (empty($rawId)) return 'imagen-3.0-capability-001';
        $id = trim($rawId);
        if (strpos($id, '/models/') !== false) {
            $id = substr($id, strrpos($id, '/') + 1);
        }
        // Remove any accidental query or extra
        $id = preg_replace('~[^a-zA-Z0-9\.\-_]~', '', $id);
        return $id ?: 'imagen-3.0-capability-001';
    }
}

// Function to get access token from Google Service Account
function getGoogleAccessToken($keyData) {
    $header = json_encode(['alg' => 'RS256', 'typ' => 'JWT']);
    $now = time();
    $claims = json_encode([
        'iss' => $keyData['client_email'],
        'scope' => 'https://www.googleapis.com/auth/cloud-platform',
        'aud' => 'https://oauth2.googleapis.com/token',
        'exp' => $now + 3600,
        'iat' => $now
    ]);

    $unsignedToken = base64UrlEncode($header) . '.' . base64UrlEncode($claims);
    $signature = '';
    
    if (!openssl_sign($unsignedToken, $signature, $keyData['private_key'], OPENSSL_ALGO_SHA256)) {
        return null;
    }
    
    $jwt = $unsignedToken . '.' . base64UrlEncode($signature);
    
    $ch = curl_init('https://oauth2.googleapis.com/token');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
        'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
        'assertion' => $jwt
    ]));
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $response = curl_exec($ch);
    $err = curl_error($ch);
    @curl_close($ch);
    
    if ($err) {
        return null;
    }
    
    $res = json_decode($response, true);
    return $res['access_token'] ?? null;
}

$simulatedImageBase64 = null;
$aiAnalysis = '';

// === Decide what to do based on admin setting ===
$doXaiImage       = false;
$doGeminiAnalysis = false;
$doVertexImage    = false;   // Google's Imagen via Vertex for image editing

if ($provider === 'local') {
    $doXaiImage = false;
    $doGeminiAnalysis = false;
    $doVertexImage = false;
} elseif ($provider === 'xai') {
    $doXaiImage = !empty($xaiKey);
    $doGeminiAnalysis = !empty($geminiKey);
    $doVertexImage = false;
} elseif ($provider === 'gemini') {
    $doXaiImage = false;                 // User explicitly does not want xAI (paid). Only use Gemini/Vertex.
    $doGeminiAnalysis = !empty($geminiKey); // Use your Gemini key + chosen model for the text analysis/report
    $doVertexImage = $vertexEnabled;     // Force Vertex Imagen for image editing when google-key.json is available (user's free tokens)
} else {
    // auto
    $doXaiImage = !empty($xaiKey);
    $doGeminiAnalysis = !empty($geminiKey);
    $doVertexImage = !$doXaiImage && $vertexEnabled;  // fallback to Vertex if no xAI
}

// ==================== xAI GROK IMAGINE (image transformation) ====================
if ($doXaiImage && empty($simulatedImageBase64)) {
    $model = 'grok-imagine-image-quality';
    $endpoint = 'https://api.x.ai/v1/images/edits';

    $b64 = base64_encode($rawImage);

    $prompt = 'Transform ONLY the teeth in this front-facing smiling portrait into a perfect natural Hollywood Smile. Make teeth bright, evenly aligned, straight, and naturally white as after premium dental veneers or professional whitening. Preserve exact face, skin tone/color, lips, eyes, hair, eyebrows, expression, lighting, background, and all non-teeth features 100% unchanged. Photorealistic, high-resolution professional clinical dental photography, front view, natural smile, no distortion, no artifacts.';

    $payload = [
        'model' => $model,
        'prompt' => $prompt,
        'image' => [
            'url' => 'data:image/jpeg;base64,' . $b64
        ],
        'response_format' => 'b64_json',
        'n' => 1
    ];

    $ch = curl_init($endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $xaiKey,
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_TIMEOUT, 75);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr = curl_error($ch);
    @curl_close($ch);

    if (!$curlErr && $httpCode === 200) {
        $resData = json_decode($response, true);
        if (isset($resData['data'][0]['b64_json']) && !empty($resData['data'][0]['b64_json'])) {
            $simulatedImageBase64 = 'data:image/jpeg;base64,' . $resData['data'][0]['b64_json'];
        } elseif (isset($resData['data'][0]['url']) && !empty($resData['data'][0]['url'])) {
            $genUrl = $resData['data'][0]['url'];
            $genBytes = @file_get_contents($genUrl);
            if ($genBytes !== false) {
                $simulatedImageBase64 = 'data:image/jpeg;base64,' . base64_encode($genBytes);
            } else {
                $imageError = 'xAI returned a URL but the image could not be downloaded.';
            }
        } else {
            $imageError = 'xAI Grok Imagine succeeded but returned no usable image data.';
        }
    } else {
        $imageError = 'Grok Imagine request failed (HTTP ' . $httpCode . '). ' . ($curlErr ? $curlErr : (is_string($response) ? substr($response, 0, 180) : ''));
    }
}

// === Gemini Analysis (text report) using selected model ===
if ($doGeminiAnalysis && empty($aiAnalysis) && !empty($geminiKey)) {
    $modelToUse = $geminiModel ?: 'gemini-2.0-flash';
    $url = "https://generativelanguage.googleapis.com/v1beta/models/{$modelToUse}:generateContent?key={$geminiKey}";
    
    $payload = [
        'contents' => [
            [
                'parts' => [
                    [
                        'text' => "Lütfen bu gülüş fotoğrafını profesyonel bir estetik diş hekimi gözüyle analiz et. Türkçe dilinde, en fazla 3-4 cümle olacak şekilde, samimi, teşvik edici ve profesyonel bir analiz raporu yaz. Dişlerin beyazlığı, dizilimi ve Hollywood Smile tedavisinin (lamine, zirkonyum veya beyazlatma) bu gülüşe katacağı estetik değeri belirt. Metin içerisinde 'Analiz Raporu:' başlığını kullanma, direkt analiz metnini döndür."
                    ],
                    [
                        'inlineData' => [
                            'mimeType' => 'image/jpeg',
                            'data' => base64_encode($rawImage)
                        ]
                    ]
                ]
            ]
        ]
    ];
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_TIMEOUT, 20);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr = curl_error($ch);
    @curl_close($ch);
    
    if (!$curlErr && $httpCode === 200) {
        $resData = json_decode($response, true);
        $aiAnalysis = $resData['candidates'][0]['content']['parts'][0]['text'] ?? '';
    } else {
        $analysisError = "Gemini ({$modelToUse}) API call failed (HTTP {$httpCode}).";
    }
}

// Google's Vertex AI Imagen (for real image editing when using Google stack)
if ($doVertexImage && empty($simulatedImageBase64)) {
    // We are intentionally using Vertex under the "Gemini" provider selection
    // because the user wants Google-side image editing + their Gemini key for analysis.
    // "sadece AI" — no local GD fallback when gemini provider is chosen.
    //
    // Senin verdiğin tam ID: publishers/google/models/imagen-3.0-capability-001
    // Bu ID (kısa hali: imagen-3.0-capability-001) hem edit hem gen için varsayılan.
    // İstersen Model Garden'dan ayrı "Editing and Customization" kartı + "Image Generation" kartı ID'lerini alıp
    // admin Settings'ten iki kutuya farklı yazabilirsin (senin önerin).
    //
    // Önemli: Model Garden'ı MUTLAKA google-key.json içindeki proje ile aynı projede aç (axial-keep-...).
    // Yanlış projede 404/403 alırsın. Modeli "enable" et ve quota kontrol et.
    $accessToken = getGoogleAccessToken($keyData);
    if ($accessToken) {
        $projectId = $keyData['project_id'];
        $location = 'us-central1';

        $baseImage = [
            'bytesBase64Encoded' => base64_encode($rawImage),
            'mimeType' => 'image/jpeg'
        ];

        $editedBytes = null;
        $errorMsg = null;

        // === 1. Editing / targeted model (maskeleme / customization) ===
        // DİKKAT: imagen-3.0-capability-001 30 Haziran 2026'da emekli oluyor!
        // Bu eski bir capability/instruct modeli. En iyi sonuç için Model Garden'dan
        // güncel "Imagen for Editing and Customization" veya Imagen 4 edit kartından ID al.
        // Mask-free / instruction editing için 'context_image' + 'referenceImages' kombinasyonu
        // bazı sürümlerde gerekiyor. Prompt'u çok net "ONLY the teeth" diye tuttuk.
        $rawEditModel = $config['vertex_edit_model'] ?? 'imagen-3.0-capability-001';
        $editModelId = sanitizeVertexModelId($rawEditModel);
        $url = "https://{$location}-aiplatform.googleapis.com/v1/projects/{$projectId}/locations/{$location}/publishers/google/models/{$editModelId}:predict";

        $editInstance = [
            'prompt' => 'Give the person in the photo a perfect Hollywood Smile. Modify ONLY the teeth: make them perfectly straight, natural white, and beautifully aligned. Do not change the person\'s face, lips, skin, hair, eyes, or background. Keep the result highly realistic and professional.',
            'image' => $baseImage,
            // Mask-free editing için gereken anahtar (senin aldığın 400 hatası: "Must provide at least one context_image")
            'context_image' => [ $baseImage ],
            // Bazı Imagen 4 edit modelleri referenceImages bekler
            'referenceImages' => [ $baseImage ]
        ];

        $payload = [
            'instances' => [ $editInstance ],
            'parameters' => [
                'sampleCount' => 1,
                'aspectRatio' => '1:1',
                'personGeneration' => 'allow_adult'
            ]
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        @curl_close($ch);

        if ($httpCode === 200) {
            $resData = json_decode($response, true);
            $editedBytes = $resData['predictions'][0]['bytesBase64Encoded'] ?? null;
        } else {
            $imageError = "Vertex AI (edit model {$editModelId}) returned HTTP {$httpCode}. Reason: " . (json_decode($response, true)['error']['message'] ?? $response);
        }

        if ($editedBytes) {
            $simulatedImageBase64 = 'data:image/jpeg;base64,' . $editedBytes;
        } else {
            // === 2. Generation model fallback (güçlü reference ile aynı yüzü koru, sadece dişleri değiştir) ===
            // Senin önerin: ayrı modeller kullan. Edit başarısız olursa gen ile dene.
            $rawGenModel = $config['vertex_gen_model'] ?? 'imagen-3.0-capability-001';
            $genModelId = sanitizeVertexModelId($rawGenModel);
            $url = "https://{$location}-aiplatform.googleapis.com/v1/projects/{$projectId}/locations/{$location}/publishers/google/models/{$genModelId}:predict";

            $payload = [
                'instances' => [
                    [
                        'prompt' => 'Photorealistic front-facing portrait of the EXACT same person, identical face, skin tone, hair, eyes, eyebrows, lighting, background, angle and expression. ONLY the teeth have been transformed into a perfect natural Hollywood Smile (bright, straight, evenly shaped and aligned high-quality result). No other changes to the face or photo whatsoever.',
                        // Güçlü referans — kimlik kilidi
                        'referenceImages' => [ $baseImage ]
                        // Gen modelleri genellikle context_image istemez, o yüzden eklemiyoruz.
                    ]
                ],
                'parameters' => [
                    'sampleCount' => 1,
                    'aspectRatio' => '1:1',
                    'personGeneration' => 'allow_adult'
                ]
            ];

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $accessToken,
                'Content-Type: application/json'
            ]);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            @curl_close($ch);

            if ($httpCode === 200) {
                $resData = json_decode($response, true);
                $editedBytes = $resData['predictions'][0]['bytesBase64Encoded'] ?? null;
                if ($editedBytes) {
                    $simulatedImageBase64 = 'data:image/jpeg;base64,' . $editedBytes;
                }
            } else {
                $imageError = ($imageError ? $imageError . ' | ' : '') . "Vertex AI (gen model {$genModelId}) returned HTTP {$httpCode}. Reason: " . (json_decode($response, true)['error']['message'] ?? $response);
            }
        }

        if (empty($simulatedImageBase64)) {
            // Per your explicit request ("sadece AI, yerel simülasyon istemiyorum"): return original photo, no local GD.
            // This keeps it 100% AI (even if both editing and generation attempts failed).
            $simulatedImageBase64 = 'data:image/jpeg;base64,' . base64_encode($rawImage);
            $imageError = $imageError ?: 'Both Vertex Imagen editing and generation models failed for the gemini provider. No local simulation was applied.';
        }
    } else {
        $imageError = 'Failed to generate Google OAuth2 token using the service account key.';
    }
}

// Fallback logic (GD local whitening) — only runs if no simulated image was produced above
// IMPORTANT: When user chooses "gemini" provider, we respect "only AI" — do NOT fall back to local simulation.
if (empty($simulatedImageBase64) && $provider !== 'gemini') {
    
    // We will generate a fallback image using GD if available to show a "whitened" teeth area
    ob_start();
    $im = @imagecreatefromstring($rawImage);
    if ($im !== false) {
        $width = imagesx($im);
        $height = imagesy($im);
        
        // Define region where teeth/mouth usually reside - enlarged for more visible effect in fallback
        $minX = (int)($width * 0.28);
        $maxX = (int)($width * 0.72);
        $minY = (int)($height * 0.42);
        $maxY = (int)($height * 0.78);
        
        $centerX = ($minX + $maxX) / 2;
        $centerY = ($minY + $maxY) / 2;
        $radiusX = ($maxX - $minX) / 2;
        $radiusY = ($maxY - $minY) / 2;
        
        // teeth-like pixels brightening and desaturating yellow - stronger for fallback mode
        for ($x = $minX; $x < $maxX; $x++) {
            for ($y = $minY; $y < $maxY; $y++) {
                // Calculate elliptical distance factor for smooth feathering
                $dx = ($x - $centerX) / ($radiusX ? $radiusX : 1);
                $dy = ($y - $centerY) / ($radiusY ? $radiusY : 1);
                $dist = sqrt($dx*$dx + $dy*$dy);
                
                if ($dist >= 1.0) continue; // Outside the ellipse
                
                // Smooth falloff factor (1 at center, 0 at boundary)
                $factor = 1.0 - $dist;
                
                $rgb = imagecolorat($im, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                
                $brightness = ($r + $g + $b) / 3;
                if ($brightness > 70) {  // lowered threshold
                    $rgDiff = abs($r - $g);
                    $rbDiff = $r - $b;
                    
                    // More permissive condition
                    if ($rgDiff < 32 && $rbDiff >= -5 && $rbDiff < 80) {
                        // Stronger whitening for visible Hollywood effect in local mode
                        $targetR = min(255, (int)($r * 1.18));
                        $targetG = min(255, (int)($g * 1.22));
                        $targetB = min(255, (int)($b * 1.55)); // stronger blue boost
                        
                        // Blend
                        $r = (int)($r + ($targetR - $r) * $factor * 1.15);   // reduced to avoid overflow
                        $g = (int)($g + ($targetG - $g) * $factor * 1.15);
                        $b = (int)($b + ($targetB - $b) * $factor * 1.15);
                    }
                }
                
                // CRITICAL FIX: Clamp RGB to 0-255. 
                // imagecolorallocate() throws ValueError (as seen in your terminal) if any value is outside 0-255 in PHP 8+.
                $r = max(0, min(255, $r));
                $g = max(0, min(255, $g));
                $b = max(0, min(255, $b));
                
                $newColor = imagecolorallocate($im, $r, $g, $b);
                imagesetpixel($im, $x, $y, $newColor);
            }
        }
        
        imagejpeg($im, null, 90);
        $modifiedData = ob_get_clean();
        $simulatedImageBase64 = 'data:image/jpeg;base64,' . base64_encode($modifiedData);
        // imagedestroy deprecated in PHP 8+
        // @imagedestroy($im);
    } else {
        ob_end_clean();
        $simulatedImageBase64 = 'data:image/jpeg;base64,' . base64_encode($rawImage);
    }
}

// When provider is explicitly "gemini" and we wanted Vertex but failed to produce an AI-edited image,
// do NOT fall back to local GD simulation (user explicitly wants only AI, no local).
// Return the original image as "after" so there is no fake local change, and the Vertex error remains visible.
if ($provider === 'gemini' && empty($simulatedImageBase64) && $doVertexImage) {
    $simulatedImageBase64 = 'data:image/jpeg;base64,' . base64_encode($rawImage);
}

// Return result
$isDemo = true;
// If either AI provider was used for image generation and succeeded without imageError, it's not a demo
if (($doXaiImage || $doVertexImage) && !empty($simulatedImageBase64) && empty($imageError)) {
    $isDemo = false;
}

// Map final errorMsg to be returned
if (!empty($imageError)) {
    $errorMsg = $imageError;
} elseif (!empty($analysisError)) {
    $errorMsg = $analysisError;
}

// Tell the frontend which provider actually ran
$providerUsed = 'local';
if ($provider === 'gemini') {
    $providerUsed = 'gemini';
} elseif (!empty($simulatedImageBase64) && empty($imageError)) {
  if ($doXaiImage) {
    $providerUsed = $doGeminiAnalysis && empty($analysisError) ? 'gemini+xai' : 'xai';
  } elseif ($doVertexImage) {
    $providerUsed = 'gemini_vertex';
  }
} elseif (!empty($aiAnalysis) && $doGeminiAnalysis && empty($analysisError)) {
    $providerUsed = 'gemini';
}

echo json_encode([
    'success' => true,
    'is_demo' => $isDemo,
    'provider_used' => $providerUsed,
    'used_model' => $providerUsed === 'gemini' ? $geminiModel : ($providerUsed === 'xai' ? 'grok-imagine-image-quality' : null),
    'error' => $errorMsg ? $errorMsg : null,
    'before' => 'data:image/jpeg;base64,' . base64_encode($rawImage),
    'after' => $simulatedImageBase64,
    'ai_analysis' => $aiAnalysis ? $aiAnalysis : null
]);
