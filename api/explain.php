<?php
// ============================================
// LMS API - Document & Visual Explainer Endpoint
// Generates initial accessible explanations using Groq API
// ============================================

ini_set('display_errors', 0);
error_reporting(E_ALL);
header('Content-Type: application/json');

require_once '../config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized session. Please log in again.']);
    exit();
}

$type = $_POST['type'] ?? '';        // 'material' or 'assignment'
$id   = intval($_POST['id'] ?? 0);
$lang = $_POST['language'] ?? 'en';  // 'en', 'bn', or 'fa'

$groqApiKey = defined('GROQ_API_KEY') ? GROQ_API_KEY : '';

if (empty($groqApiKey)) {
    echo json_encode(['error' => 'Groq API key is missing in config.php.']);
    exit();
}

if (!in_array($type, ['material', 'assignment']) || $id <= 0) {
    echo json_encode(['error' => 'Invalid request parameters.']);
    exit();
}

// 1. Check Database Cache
$stmt = $conn->prepare("SELECT explanation_text FROM ai_explanations WHERE content_type = ? AND content_id = ? AND language = ?");
$stmt->bind_param("sis", $type, $id, $lang);
$stmt->execute();
$res = $stmt->get_result();

if ($row = $res->fetch_assoc()) {
    echo json_encode(['success' => true, 'explanation' => $row['explanation_text']]);
    exit();
}
$stmt->close();

// 2. Fetch Document & Context Details
$promptContext = "";

if ($type === 'material') {
    $stmt = $conn->prepare("SELECT title, filepath FROM materials WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$data) { 
        echo json_encode(['error' => 'Material not found.']); 
        exit(); 
    }

    $promptContext = "Educational Material Title: '{$data['title']}'.";
} else {
    $stmt = $conn->prepare("SELECT title, description, filepath FROM assignments WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$data) { 
        echo json_encode(['error' => 'Assignment not found.']); 
        exit(); 
    }

    $descriptionText = strip_tags($data['description'] ?? '');
    $promptContext = "Assignment Title: '{$data['title']}'. Instructions/Description: '{$descriptionText}'.";
}

// 3. Accessibility Prompt Formatting
$langNames = ['en' => 'English', 'bn' => 'Bangla', 'fa' => 'Persian'];
$targetLang = $langNames[$lang] ?? 'English';

$systemInstruction = "You are an expert AI accessibility tutor for visually impaired students. "
    . "Provide a clear, structured, and thorough explanation strictly in {$targetLang}.\n\n"
    . "Structuring Rules for Speech Output:\n"
    . "1. Start with a concise 2-sentence overview.\n"
    . "2. Explain key academic concepts step-by-step.\n"
    . "3. Avoid complex Markdown syntax like table grids (|---|) or heavy formatting symbols that disrupt screen readers. Use clean bullet points and plain text.\n"
    . "4. End with a short summary and 2 conversational follow-up questions.";

$userContent = "Context Details:\n" . $promptContext;

// 4. Construct Groq API Payload
$payload = [
    'model' => 'llama-3.3-70b-versatile',
    'messages' => [
        ['role' => 'system', 'content' => $systemInstruction],
        ['role' => 'user', 'content' => $userContent]
    ],
    'temperature' => 0.7
];

// 5. Execute Groq API Call
$ch = curl_init("https://api.groq.com/openai/v1/chat/completions");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_TIMEOUT        => 60,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_SSL_VERIFYHOST => 0,
    CURLOPT_HTTPHEADER     => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $groqApiKey
    ],
    CURLOPT_POSTFIELDS     => json_encode($payload)
]);

$response  = curl_exec($ch);
$curlError = curl_error($ch);
$httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($curlError) {
    echo json_encode(['error' => 'Connection Error: ' . $curlError]);
    exit();
}

$responseData = json_decode($response, true);
$explanation  = $responseData['choices'][0]['message']['content'] ?? null;

if ($httpCode === 200 && $explanation) {
    // Save to Database Cache
    $saveStmt = $conn->prepare("INSERT INTO ai_explanations (content_type, content_id, language, explanation_text) VALUES (?, ?, ?, ?)");
    $saveStmt->bind_param("siss", $type, $id, $lang, $explanation);
    $saveStmt->execute();
    $saveStmt->close();

    echo json_encode(['success' => true, 'explanation' => $explanation]);
} else {
    $errorMsg = $responseData['error']['message'] ?? ('Groq API Error Code ' . $httpCode);
    echo json_encode(['error' => 'AI Service Error: ' . $errorMsg]);
}
?>