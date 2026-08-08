// accessibility/js/voice.js
// Persistent Voice Assistant Engine with Custom Handler Registration

let recognition = null;
let voiceActive = false;
let isSpeaking = false;

// Custom Handler Registry for Page-Specific Voice Commands
const pageVoiceHandlers = {};

function registerVoiceHandler(pageKey, handlerFn) {
    if (typeof handlerFn === "function") {
        pageVoiceHandlers[pageKey] = handlerFn;
    }
}
window.registerVoiceHandler = registerVoiceHandler;

function updateVoiceButton() {
    const button = document.getElementById("lms-voice-button");
    const icon = document.getElementById("lms-voice-icon");
    const text = document.getElementById("lms-voice-button-text");

    if (!button) return;

    if (voiceActive) {
        button.classList.add("active");
        if (icon) icon.className = "bi bi-mic-fill me-1";
        if (text) text.innerText = "Listening";
    } else {
        button.classList.remove("active");
        if (icon) icon.className = "bi bi-mic-fill me-1";
        if (text) text.innerText = "Voice Assistant";
    }
}

function speakFeedback(text) {
    if (!('speechSynthesis' in window)) return;

    isSpeaking = true;
    window.speechSynthesis.cancel();

    const utterance = new SpeechSynthesisUtterance(text);
    utterance.rate = 0.95;

    utterance.onend = function() {
        isSpeaking = false;
    };

    utterance.onerror = function() {
        isSpeaking = false;
    };

    window.speechSynthesis.speak(utterance);
}
window.speakFeedback = speakFeedback;

function normalizeCommand(command) {
    return command
        .toLowerCase()
        .trim()
        .replace(/[.,!?]/g, "")
        .replace(/\s+/g, " ");
}

function processVoiceCommand(command) {
    const text = normalizeCommand(command);
    if (!text) return;

    console.log("Processing command:", text);

    // 1. Shutdown / Voice Assistant Power Commands
    if (text.includes("close voice assistant") || text.includes("stop voice assistant") || text.includes("turn off voice assistant") || text === "voice assistant close") {
        stopVoiceAssistant();
        return;
    }

    // 2. Direct Control of Accessibility Toolbar Buttons
    // Read Page
    if (text === "read" || text === "read page" || text === "read this page" || text === "read screen") {
        const btn = document.getElementById("accessibility-read");
        if (btn) {
            btn.click();
        } else if (typeof window.readCurrentPage === "function") {
            window.readCurrentPage();
        }
        return;
    }

    // Pause
    if (text === "pause" || text === "pause reading") {
        const btn = document.getElementById("accessibility-pause");
        if (btn) {
            btn.click();
        } else if (typeof window.pauseAccessibilityReading === "function") {
            window.pauseAccessibilityReading();
        }
        return;
    }

    // Resume
    if (text === "resume" || text === "resume reading" || text === "continue" || text === "continue reading") {
        const btn = document.getElementById("accessibility-resume");
        if (btn) {
            btn.click();
        } else if (typeof window.resumeAccessibilityReading === "function") {
            window.resumeAccessibilityReading();
        }
        return;
    }

    // Stop
    if (text === "stop" || text === "stop reading" || text === "quiet" || text === "shut up") {
        window.speechSynthesis.cancel();
        isSpeaking = false;
        const btn = document.getElementById("accessibility-stop");
        if (btn) {
            btn.click();
        } else if (typeof window.stopAccessibilityReading === "function") {
            window.stopAccessibilityReading();
        }
        return;
    }

    // Repeat
    if (text === "repeat" || text === "repeat reading" || text === "say again") {
        const btn = document.getElementById("accessibility-repeat");
        if (btn) {
            btn.click();
        } else if (typeof window.repeatAccessibilityReading === "function") {
            window.repeatAccessibilityReading();
        }
        return;
    }

    // Help
    if (text === "help" || text === "accessibility help" || text === "voice help") {
        const btn = document.getElementById("accessibility-help");
        if (btn) {
            btn.click();
        }
        return;
    }

    // Direct block while generic feedback synthesis is active
    if (isSpeaking && window.speechSynthesis.speaking) {
        return;
    }

    // 3. Registered Page-Specific Voice Handlers (e.g. Assignments, AI)
    let handledByPage = false;
    for (const key in pageVoiceHandlers) {
        if (typeof pageVoiceHandlers[key] === "function") {
            if (pageVoiceHandlers[key](text)) {
                handledByPage = true;
                break;
            }
        }
    }

    if (handledByPage) {
        return;
    }

    // 4. Command Execution via LMSCommands
    if (window.LMSCommands && typeof window.LMSCommands.execute === "function") {
        const handled = window.LMSCommands.execute(text);
        if (!handled) {
            // 5. Smart Fallback for Spoken Questions to AI Assistant Input
            const followUpInput = document.querySelector("#user-tutor-query, input[placeholder*='follow-up'], input[placeholder*='question']");
            if (followUpInput) {
                followUpInput.value = command;
                if (typeof window.sendInteractiveQuery === "function") {
                    window.sendInteractiveQuery();
                } else {
                    const sendBtn = document.querySelector("#btn-send, .btn-send, button[type='submit']");
                    if (sendBtn) sendBtn.click();
                }
            } else {
                speakFeedback("Sorry, I did not understand that command.");
            }
        }
    } else {
        console.error("LMSCommands is not loaded");
        speakFeedback("Voice command system is not available.");
    }
}

function initRecognition() {
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

    if (!SpeechRecognition) {
        speakFeedback("Voice recognition is not supported in this browser.");
        return null;
    }

    const instance = new SpeechRecognition();
    instance.continuous = true;
    instance.interimResults = false;
    instance.lang = "en-US";

    instance.onstart = function() {
        updateVoiceButton();
    };

    instance.onresult = function(event) {
        const result = event.results[event.results.length - 1];
        if (result && result[0]) {
            const command = result[0].transcript;
            processVoiceCommand(command);
        }
    };

    instance.onerror = function(event) {
        if (event.error === "not-allowed") {
            voiceActive = false;
            localStorage.setItem("lms_voice_active", "false");
            updateVoiceButton();
            speakFeedback("Microphone permission was denied.");
        }
    };

    instance.onend = function() {
        if (voiceActive) {
            setTimeout(function() {
                if (voiceActive && recognition) {
                    try {
                        recognition.start();
                    } catch(e) {
                        console.log("Recognition restart error handled:", e);
                    }
                }
            }, 300);
        }
    };

    return instance;
}

function startVoiceAssistant(announce = true) {
    if (voiceActive && recognition) return;

    voiceActive = true;
    localStorage.setItem("lms_voice_active", "true");
    updateVoiceButton();

    if (announce) {
        speakFeedback("Voice assistant is active.");
    }

    if (!recognition) {
        recognition = initRecognition();
    }

    if (recognition) {
        try {
            recognition.start();
        } catch(e) {
            console.error("Error starting speech recognition:", e);
        }
    }
}

function stopVoiceAssistant() {
    voiceActive = false;
    localStorage.setItem("lms_voice_active", "false");

    if (recognition) {
        recognition.onend = null;
        recognition.stop();
        recognition = null;
    }

    updateVoiceButton();
    speakFeedback("Voice assistant closed.");
}

function toggleVoiceAssistant() {
    if (voiceActive) {
        stopVoiceAssistant();
    } else {
        startVoiceAssistant(true);
    }
}

// Global API Object Export
window.LMSVoice = {
    start: startVoiceAssistant,
    stop: stopVoiceAssistant,
    toggle: toggleVoiceAssistant
};

window.toggleVoiceAssistant = toggleVoiceAssistant;

document.addEventListener("DOMContentLoaded", function() {
    if (localStorage.getItem("lms_voice_active") === "true") {
        startVoiceAssistant(false);
    } else {
        updateVoiceButton();
    }
});