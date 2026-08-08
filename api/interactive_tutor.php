<?php
// ============================================
// API: Interactive AI Tutor Engine (Groq Backend)
// Multi-lingual Support: English, Bangla, Persian
// ============================================

session_start();
require_once '../config.php';

header('Content-Type: application/json');

// 1. Session & Input Validation
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized access. Please log in.']);
    exit();
}

$type       = $_POST['type'] ?? 'assignment';
$id         = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$user_query = trim($_POST['query'] ?? '');
$language   = $_POST['language'] ?? 'en';

if (!$id || empty($user_query)) {
    echo json_encode(['success' => false, 'error' => 'Missing required parameters.']);
    exit();
}

$groqApiKey = defined('GROQ_API_KEY') ? GROQ_API_KEY : '';
if (empty($groqApiKey)) {
    echo json_encode(['success' => false, 'error' => 'Groq API key is missing in config.php.']);
    exit();
}

// 2. Path Resolver Helper
function locateServerFile($dbFilePath) {
    if (empty($dbFilePath)) return null;

    $cleanPath = ltrim($dbFilePath, '/');
    $candidates = [
        __DIR__ . '/../' . $cleanPath,
        __DIR__ . '/../../' . $cleanPath,
        $_SERVER['DOCUMENT_ROOT'] . '/lms/' . $cleanPath,
        $_SERVER['DOCUMENT_ROOT'] . '/' . $cleanPath
    ];

    foreach ($candidates as $path) {
        if (file_exists($path) && is_file($path)) {
            return realpath($path);
        }
    }
    return null;
}

// 3. Text Extractor Helper
function extractTextFromFile($fullPath) {
    if (!$fullPath || !file_exists($fullPath)) return '';

    $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));

    if (in_array($ext, ['txt', 'md', 'csv', 'html', 'json'])) {
        return mb_substr(file_get_contents($fullPath), 0, 4000);
    }

    if ($ext === 'pdf') {
        if (function_exists('exec')) {
            $output = [];
            @exec("pdftotext " . escapeshellarg($fullPath) . " -", $output);
            if (!empty($output)) {
                $cliText = trim(implode("\n", $output));
                if (strlen($cliText) > 20) return mb_substr($cliText, 0, 4000);
            }
        }

        $rawPdf = @file_get_contents($fullPath);
        if (!$rawPdf) return '';

        preg_match_all('/stream[\r\n]+(.*?)[\r\n]+endstream/s', $rawPdf, $matches);
        $extractedText = '';

        foreach ($matches[1] as $stream) {
            $decompressed = @gzuncompress($stream);
            $data = $decompressed ? $decompressed : $stream;

            if (preg_match_all('/(?<=\()(.+?)(?=\))/s', $data, $textMatches)) {
                foreach ($textMatches[0] as $txt) {
                    if (strlen(trim($txt)) > 1) {
                        $extractedText .= $txt . " ";
                    }
                }
            }
        }

        $cleanText = preg_replace('/[^\x20-\x7E\n\r]/', '', $extractedText);
        if (strlen(trim($cleanText)) > 30) {
            return mb_substr(trim($cleanText), 0, 4000);
        }
    }

    return '';
}

// 4. Database Context Fetching
$contextText = '';

if ($type === 'material') {
    $sql = "SELECT title, filepath FROM materials WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $material = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);

    if (!$material) {
        echo json_encode(['success' => false, 'error' => 'Material record not found.']);
        exit();
    }

    $absoluteFilePath = locateServerFile($material['filepath']);
    $extractedText = $absoluteFilePath ? extractTextFromFile($absoluteFilePath) : '';

    $contextText = "Study Material Title: '{$material['title']}'.\n";
    if (!empty($extractedText)) {
        $contextText .= "Document Content Snippet:\n\"{$extractedText}\"";
    } else {
        $contextText .= "(Note: File details unavailable or non-readable plain text.)";
    }

} else {
    $sql = "SELECT title, description FROM assignments WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $assignment = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);

    if (!$assignment) {
        echo json_encode(['success' => false, 'error' => 'Assignment record not found.']);
        exit();
    }

    $desc = strip_tags($assignment['description'] ?? '');
    $contextText = "Assignment Title: '{$assignment['title']}'.\nTask Instructions: '{$desc}'.";
}

// 5. Enforce Language Persona & Dispatch Request
$langMap = [
    'en' => 'English',
    'bn' => 'Bangla (Bengali)',
    'fa' => 'Persian (Farsi)'
];

$targetLang = $langMap[$language] ?? 'English';

$systemPrompt = "You are an empathetic, clear, and interactive AI academic tutor assisting a student. "
              . "Your responses MUST be written strictly and entirely in {$targetLang}. "
              . "If the language is Bangla, write using native Bengali script. If Persian, write using native Perso-Arabic script. "
              . "Provide clear, structured explanations using short paragraphs and bullet points for ease of reading and audio speaking.";

$userMessage = "Context Information:\n{$contextText}\n\nStudent Question: {$user_query}";

$payload = [
    "model" => "llama-3.3-70b-versatile",
    "messages" => [
        ["role" => "system", "content" => $systemPrompt],
        ["role" => "user", "content" => $userMessage]
    ],
    "temperature" => 0.6
];

$ch = curl_init("https://api.groq.com/openai/v1/chat/completions");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => json_encode($payload),
    CURLOPT_HTTPHEADER     => [
        "Content-Type: application/json",
        "Authorization: Bearer " . $groqApiKey
    ]
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode !== 200 || !$response) {
    echo json_encode(['success' => false, 'error' => 'Unable to connect to AI tutor service.']);
    exit();
}

$responseData = json_decode($response, true);
$aiReply = $responseData['choices'][0]['message']['content'] ?? 'No response generated.';

echo json_encode([
    'success' => true,
    'text'    => $aiReply
]);
?>