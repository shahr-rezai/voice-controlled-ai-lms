<?php
// ============================================
// Student - View Material & AI Explanation
// Voice & Interactive Audio Assistant Enabled
// ============================================

session_start();
require_once '../../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header('Location: ../../login.php');
    exit();
}

$student_id  = $_SESSION['user_id'];
$material_id = intval($_GET['id'] ?? 0);

if ($material_id <= 0) {
    header('Location: index.php');
    exit();
}

// Fetch material details and verify student course enrollment
$sql = 'SELECT 
            materials.id,
            materials.title,
            materials.filename,
            materials.filepath,
            materials.uploaded_at,
            courses.title AS course_title
        FROM materials
        INNER JOIN courses ON materials.course_id = courses.id
        INNER JOIN enrollments ON courses.id = enrollments.course_id
        WHERE materials.id = ? AND enrollments.student_id = ?';

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'ii', $material_id, $student_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$material = mysqli_fetch_assoc($result);

if (!$material) {
    include '../../includes/header.php';
    echo '<main id="main-content"><div class="container py-5"><div class="alert alert-danger">Material not found or you do not have permission to access it.</div><a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Back to Materials</a></div></main>';
    include '../../includes/footer.php';
    exit();
}

include '../../includes/header.php';
?>

<main id="main-content">
<div class="container-fluid py-4 px-4" id="material-view-page" data-page="material-view">

    <!-- Header & Navigation -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="badge mb-2" style="background:#0096C7;color:#FFFFFF;">
                <i class="bi bi-book me-1"></i> <?= htmlspecialchars($material['course_title']); ?>
            </span>
            <h2 class="mb-0">
                <i class="bi bi-file-earmark-text me-2"></i>
                <?= htmlspecialchars($material['title']); ?>
            </h2>
        </div>
        <a href="index.php" class="btn btn-secondary" data-voice-action="back-materials">
            <i class="bi bi-arrow-left me-1"></i> Back to Materials
        </a>
    </div>

    <!-- Main Content Layout -->
    <div class="row g-4">
        
        <!-- Left Pane: Embedded Document -->
        <div class="col-lg-7 col-xl-7">
            <div class="card border rounded-4 overflow-hidden shadow-sm h-100">
                <div class="card-header py-3" style="background:#0096C7;color:#FFFFFF;">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">
                            <i class="bi bi-file-earmark-pdf me-2"></i> Document Content
                        </span>
                        <?php if (!empty($material['filename'])): ?>
                            <small class="opacity-75"><?= htmlspecialchars($material['filename']); ?></small>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-body p-0" style="min-height: 650px; background: #f8f9fa;">
                    <iframe src="/lms/<?= htmlspecialchars($material['filepath']); ?>" 
                            width="100%" 
                            height="100%" 
                            style="border:none; min-height: 650px;"
                            title="<?= htmlspecialchars($material['title']); ?>">
                    </iframe>
                </div>
            </div>
        </div>

        <!-- Right Pane: Interactive AI Audio Assistant Widget -->
        <div class="col-lg-5 col-xl-5">
            <div class="card border rounded-4 overflow-hidden shadow-sm h-100">
                <div class="card-header py-3" style="background:#0077B6;color:#FFFFFF;">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">
                            <i class="bi bi-robot me-2"></i> AI Audio Assistant
                        </span>
                        
                        <!-- Language Selector -->
                        <select id="ai-language-select" class="form-select form-select-sm w-auto border-0 shadow-sm">
                            <option value="en">English</option>
                            <option value="bn">বাংলা (Bangla)</option>
                            <option value="fa">فارسی (Persian)</option>
                        </select>
                    </div>
                </div>

                <div class="card-body d-flex flex-column p-4">
                    <button id="btn-explain-now" 
                            class="btn text-white w-100 py-2 fw-semibold mb-3 rounded-3 shadow-sm" 
                            style="background:#0096C7; border-color:#0096C7;"
                            onclick="startInitialExplanation()">
                        <i class="bi bi-stars me-1"></i> Explain Material & Visuals
                    </button>
                    
                    <!-- Chat & Explanation Display Container -->
                    <div id="ai-explanation-box" 
                         class="border rounded-3 p-3 flex-grow-1 bg-light mb-3" 
                         aria-live="polite" 
                         style="overflow-y: auto; max-height: 420px; min-height: 280px; font-size: 0.95rem; line-height: 1.6;">
                        <span class="text-muted d-block text-center mt-4">
                            <i class="bi bi-info-circle me-1"></i> 
                            Click <strong>"Explain Material & Visuals"</strong> or ask a question below.
                        </span>
                    </div>

                    <!-- Audio Controls Panel -->
                    <div id="audio-control-panel" class="p-2 mb-3 bg-white border rounded-3 d-flex align-items-center justify-content-between d-none">
                        <div class="d-flex align-items-center">
                            <button id="btn-toggle-audio" class="btn btn-sm btn-primary rounded-circle me-2" onclick="toggleAudioPlayback()">
                                <i class="bi bi-pause-fill" id="audio-icon"></i>
                            </button>
                            <small class="text-muted fw-semibold" id="audio-status-label">Speaking AI Response...</small>
                        </div>
                        <button class="btn btn-sm btn-link text-secondary p-0" onclick="replayAudio()">
                            <i class="bi bi-arrow-counterclockwise"></i> Replay
                        </button>
                    </div>

                    <!-- Student Voice & Text Interactive Query Input -->
                    <div class="input-group">
                        <input type="text" 
                               id="user-tutor-query" 
                               class="form-control" 
                               placeholder="Ask follow-up question..." 
                               onkeydown="if(event.key === 'Enter') sendInteractiveQuery();">
                        <button class="btn btn-outline-secondary" type="button" onclick="startVoiceInput()" title="Speak Question">
                            <i class="bi bi-mic-fill text-danger"></i>
                        </button>
                        <button class="btn btn-primary" type="button" onclick="sendInteractiveQuery()" style="background:#0077B6;">
                            <i class="bi bi-send-fill"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
</main>

<script>
const MATERIAL_ID = <?= $material_id; ?>;
let currentAudio = new Audio();
let currentAudioUrl = null;
let lastSpokenText = "";
let systemVoices = [];

// Load system voices for multilingual TTS support (Bangla/Persian/English)
function loadVoices() {
    if ('speechSynthesis' in window) {
        systemVoices = window.speechSynthesis.getVoices();
    }
}
loadVoices();
if ('speechSynthesis' in window && window.speechSynthesis.onvoiceschanged !== undefined) {
    window.speechSynthesis.onvoiceschanged = loadVoices;
}

// Stop ongoing speech or native audio playback
function stopAllAudio() {
    if ('speechSynthesis' in window) {
        window.speechSynthesis.cancel();
    }
    if (currentAudio) {
        currentAudio.pause();
        currentAudio.currentTime = 0;
    }
    currentAudioUrl = null;
}

// Format Markdown into structured HTML
function formatAiResponse(rawText) {
    if (!rawText) return '';

    let text = escapeHtml(rawText);
    text = text.replace(/\*\*(.*?)\*\*/g, '<strong class="fw-bold text-dark">$1</strong>');
    text = text.replace(/^### (.*$)/gim, '<h6 class="fw-bold text-primary mt-3 mb-1">$1</h6>');
    text = text.replace(/^## (.*$)/gim, '<h5 class="fw-bold text-primary mt-3 mb-1">$1</h5>');
    text = text.replace(/^# (.*$)/gim, '<h4 class="fw-bold text-primary mt-3 mb-1">$1</h4>');
    text = text.replace(/^\* (.*$)/gim, '<li class="ms-3 mb-1">$1</li>');
    text = text.replace(/^- (.*$)/gim, '<li class="ms-3 mb-1">$1</li>');
    text = text.replace(/\n\n/g, '<br><br>');
    text = text.replace(/\n/g, '<br>');

    return text;
}

// Speech Synthesis with native voice lookup
function speakText(rawText, lang) {
    if (!('speechSynthesis' in window)) return;

    stopAllAudio();
    lastSpokenText = rawText;

    const plainText = rawText
        .replace(/\*\*/g, '')
        .replace(/###/g, '')
        .replace(/##/g, '')
        .replace(/#/g, '')
        .replace(/[\*-]/g, '');

    const utterance = new SpeechSynthesisUtterance(plainText);

    if (!systemVoices.length) {
        systemVoices = window.speechSynthesis.getVoices();
    }

    const langPrefix = lang === 'bn' ? 'bn' : (lang === 'fa' ? 'fa' : 'en');
    const matchingVoice = systemVoices.find(v => 
        v.lang.toLowerCase().startsWith(langPrefix) || 
        v.lang.toLowerCase().replace('_', '-').startsWith(langPrefix)
    );

    const panel = document.getElementById('audio-control-panel');
    const icon = document.getElementById('audio-icon');
    const label = document.getElementById('audio-status-label');

    if (matchingVoice) {
        utterance.voice = matchingVoice;
        utterance.lang = matchingVoice.lang;
        label.innerText = 'Speaking AI Response...';
    } else {
        const langMap = { 'en': 'en-US', 'bn': 'bn-BD', 'fa': 'fa-IR' };
        utterance.lang = langMap[lang] || 'en-US';
        if (lang !== 'en') {
            label.innerText = `No native ${lang.toUpperCase()} voice installed on device`;
        }
    }

    utterance.rate = 0.95;
    panel.classList.remove('d-none');
    icon.className = 'bi bi-pause-fill';

    utterance.onend = () => {
        icon.className = 'bi bi-play-fill';
        label.innerText = 'Audio Finished';
    };

    utterance.onerror = () => {
        icon.className = 'bi bi-play-fill';
        label.innerText = 'Audio Error';
    };

    window.speechSynthesis.speak(utterance);
}

function toggleAudioPlayback() {
    const icon = document.getElementById('audio-icon');
    const label = document.getElementById('audio-status-label');

    if (currentAudioUrl) {
        if (currentAudio.paused) {
            currentAudio.play();
            icon.className = 'bi bi-pause-fill';
            label.innerText = 'Playing AI Audio...';
        } else {
            currentAudio.pause();
            icon.className = 'bi bi-play-fill';
            label.innerText = 'Audio Paused';
        }
    } else if ('speechSynthesis' in window) {
        if (window.speechSynthesis.speaking) {
            if (window.speechSynthesis.paused) {
                window.speechSynthesis.resume();
                icon.className = 'bi bi-pause-fill';
                label.innerText = 'Speaking AI Response...';
            } else {
                window.speechSynthesis.pause();
                icon.className = 'bi bi-play-fill';
                label.innerText = 'Audio Paused';
            }
        } else {
            const lang = document.getElementById('ai-language-select').value;
            speakText(lastSpokenText, lang);
        }
    }
}

function replayAudio() {
    const lang = document.getElementById('ai-language-select').value;
    if (currentAudioUrl) {
        currentAudio.currentTime = 0;
        currentAudio.play();
        document.getElementById('audio-icon').className = 'bi bi-pause-fill';
        document.getElementById('audio-status-label').innerText = 'Playing AI Audio...';
    } else if (lastSpokenText) {
        speakText(lastSpokenText, lang);
    }
}

function playNativeAudio(base64AudioUrl) {
    if (!base64AudioUrl) return;
    
    stopAllAudio();
    currentAudioUrl = base64AudioUrl;
    currentAudio.src = base64AudioUrl;
    
    const panel = document.getElementById('audio-control-panel');
    const icon = document.getElementById('audio-icon');
    const label = document.getElementById('audio-status-label');
    
    panel.classList.remove('d-none');
    icon.className = 'bi bi-pause-fill';
    label.innerText = 'Playing AI Audio...';

    currentAudio.play().catch(e => console.log('Audio autoplay prevented:', e));

    currentAudio.onended = () => {
        icon.className = 'bi bi-play-fill';
        label.innerText = 'Audio Finished';
    };
}

function startInitialExplanation() {
    const lang = document.getElementById('ai-language-select').value;
    const initialQuery = "Analyze this educational material. Explain its key concepts, formulas, charts, and visual figures clearly.";
    
    document.getElementById('ai-explanation-box').innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary mb-2" role="status"></div>
            <br><span class="text-muted">Analyzing document & preparing structured explanation...</span>
        </div>`;
    
    executeTutorCall(initialQuery, lang);
}

function sendInteractiveQuery() {
    const input = document.getElementById('user-tutor-query');
    const query = input.value.trim();
    if (!query) return;

    const lang = document.getElementById('ai-language-select').value;
    const box = document.getElementById('ai-explanation-box');

    box.innerHTML += `<div class="text-end mb-3">
        <span class="d-inline-block bg-primary text-white p-2 px-3 rounded-3 small"><b>You:</b> ${escapeHtml(query)}</span>
    </div>`;
    
    box.innerHTML += `<div id="ai-loading-indicator" class="text-start mb-2">
        <span class="text-muted italic small"><i class="bi bi-hourglass-split me-1"></i> AI Tutor is thinking...</span>
    </div>`;
    
    box.scrollTop = box.scrollHeight;
    input.value = '';

    executeTutorCall(query, lang);
}

function executeTutorCall(userQuery, lang) {
    stopAllAudio();

    const formData = new FormData();
    formData.append('type', 'material');
    formData.append('id', MATERIAL_ID);
    formData.append('query', userQuery);
    formData.append('language', lang);

    fetch('../../api/interactive_tutor.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            document.getElementById('ai-loading-indicator')?.remove();
            const box = document.getElementById('ai-explanation-box');

            if (data.success) {
                const formattedResponse = formatAiResponse(data.text);
                
                box.innerHTML += `<div class="text-start mb-3 bg-white p-3 rounded-3 border shadow-sm">
                    <b class="text-primary d-block mb-2"><i class="bi bi-robot me-1"></i> AI Tutor:</b>
                    <div>${formattedResponse}</div>
                </div>`;
                box.scrollTop = box.scrollHeight;

                if (data.audio_url) {
                    playNativeAudio(data.audio_url);
                } else {
                    speakText(data.text, lang);
                }
            } else {
                box.innerHTML += `<div class="alert alert-danger p-2 small">Error: ${escapeHtml(data.error || 'Server error')}</div>`;
            }
        })
        .catch(() => {
            document.getElementById('ai-loading-indicator')?.remove();
            const box = document.getElementById('ai-explanation-box');
            box.innerHTML += `<div class="alert alert-danger p-2 small">Connection failed. Please check network.</div>`;
        });
}

function startVoiceInput() {
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    if (!SpeechRecognition) {
        alert("Speech input is not supported in this browser.");
        return;
    }

    const recognition = new SpeechRecognition();
    const langSelect = document.getElementById('ai-language-select').value;
    const langMap = { 'en': 'en-US', 'bn': 'bn-BD', 'fa': 'fa-IR' };
    
    recognition.lang = langMap[langSelect] || 'en-US';
    
    const input = document.getElementById('user-tutor-query');
    input.placeholder = "Listening... Speak your question now.";

    recognition.onresult = (e) => {
        input.value = e.results[0][0].transcript;
        sendInteractiveQuery();
        input.placeholder = "Ask follow-up question...";
    };

    recognition.onerror = () => {
        input.placeholder = "Ask follow-up question...";
    };

    recognition.start();
}

function escapeHtml(text) {
    return text.replace(/[&<>"']/g, function(m) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
    });
}
</script>

<?php include '../../includes/footer.php'; ?>