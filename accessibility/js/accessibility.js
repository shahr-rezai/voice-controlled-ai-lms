// accessibility/js/accessibility.js
// Accessibility Engine

let accessibilitySpeech = null;
let lastAccessibilityText = "";
let currentPage = "";
let currentVoice = null;
let isPaused = false;

// Automatically select the best available natural voice
function loadBestVoice() {
    if (!("speechSynthesis" in window)) return;
    const voices = speechSynthesis.getVoices();
    
    currentVoice = voices.find(v => 
        v.lang.startsWith("en") && 
        (v.name.includes("Natural") || v.name.includes("Google") || v.name.includes("Enhanced") || v.name.includes("Premium"))
    ) || voices.find(v => v.lang.startsWith("en")) || voices[0];
}

if (typeof speechSynthesis !== "undefined" && speechSynthesis.onvoiceschanged !== undefined) {
    speechSynthesis.onvoiceschanged = loadBestVoice;
}

function getSelectedSpeed() {
    const rateSelect = document.getElementById("lms-speech-rate");
    if (rateSelect && rateSelect.value) {
        return parseFloat(rateSelect.value);
    }
    return 1.0;
}

function speakAccessibility(text) {
    if (!text) return;

    // Reset synthesis state
    speechSynthesis.cancel();
    isPaused = false;

    lastAccessibilityText = text;
    accessibilitySpeech = new SpeechSynthesisUtterance(text);

    if (!currentVoice) {
        loadBestVoice();
    }
    if (currentVoice) {
        accessibilitySpeech.voice = currentVoice;
    }

    accessibilitySpeech.rate = getSelectedSpeed();
    accessibilitySpeech.pitch = 1.0;

    accessibilitySpeech.onend = function() {
        isPaused = false;
    };

    accessibilitySpeech.onerror = function() {
        isPaused = false;
    };

    speechSynthesis.speak(accessibilitySpeech);
}

function stopAccessibilityReading() {
    if ("speechSynthesis" in window) {
        speechSynthesis.cancel();
        isPaused = false;
    }
}

function pauseAccessibilityReading() {
    if (!("speechSynthesis" in window)) return;

    if (speechSynthesis.speaking && !isPaused) {
        speechSynthesis.pause();
        isPaused = true;
    }
}

function resumeAccessibilityReading() {
    if (!("speechSynthesis" in window)) return;

    if (isPaused) {
        // Direct browser resume call
        speechSynthesis.resume();

        // Chromium workaround: Trigger duplicate resume to kickstart audio buffer
        setTimeout(() => {
            if (speechSynthesis.paused) {
                speechSynthesis.resume();
            }
        }, 100);

        isPaused = false;
    } else if (!speechSynthesis.speaking && lastAccessibilityText) {
        // Fallback: If the browser dropped the speech buffer while paused, restart reading
        speakAccessibility(lastAccessibilityText);
    }
}

function repeatAccessibilityReading() {
    if (lastAccessibilityText) {
        speakAccessibility(lastAccessibilityText);
    }
}

/*
============================================
Detect Current LMS Page
============================================
*/

function detectCurrentPage() {
    let path = window.location.pathname;

    if (path.includes("/dashboard")) return "dashboard";
    if (path.includes("/courses/join")) return "join course";
    if (path.includes("/courses/view")) return "course view";
    if (path.includes("/courses")) return "courses";
    if (path.includes("/assignments/submit")) return "assignment submission";
    if (path.includes("/assignments/view")) return "assignment view";
    if (path.includes("/assignments")) return "assignments";
    if (path.includes("/groups")) return "groups";
    if (path.includes("/announcements")) return "announcements";
    if (path.includes("/materials")) return "materials";

    return "current";
}

/*
============================================
Get Intelligent Page Content
============================================
*/

function getAccessibilityContent() {
    currentPage = detectCurrentPage();

    let mainContent = document.querySelector("main") || document.querySelector(".content") || document.querySelector("#content") || document.body;
    let clone = mainContent.cloneNode(true);

    let removeElements = clone.querySelectorAll(
        "header, footer, nav, script, style, .accessibility, #accessibility-controls, .accessibility-controls, .student-accessibility-bar, [aria-label*='accessibility' i]"
    );

    removeElements.forEach(function (element) {
        element.remove();
    });

    const blockSelectors = "h1, h2, h3, h4, h5, h6, p, li, dt, dd, blockquote, th, td, button, a";
    const rawBlocks = Array.from(clone.querySelectorAll(blockSelectors));

    const blocks = rawBlocks.filter(
        (block) => !block.parentElement.closest(blockSelectors)
    );

    let readableBlocks = [];

    if (blocks.length > 0) {
        blocks.forEach(function (block) {
            let blockText = block.innerText.replace(/\s+/g, " ").trim();
            if (blockText) {
                if (!/[.!?:]$/.test(blockText)) {
                    blockText += ".";
                }
                readableBlocks.push(blockText);
            }
        });
    } else {
        let text = clone.innerText.replace(/\s+/g, " ").trim();
        if (text && !/[.!?:]$/.test(text)) {
            text += ".";
        }
        readableBlocks.push(text);
    }

    let structuredText = readableBlocks.join(" ");
    structuredText = structuredText.replace(/^LMS\.?/i, "").trim();

    if (!structuredText) {
        structuredText = "There is no readable information on this page.";
    }

    return `You are viewing the ${currentPage} page. ${structuredText}`;
}

/*
============================================
Read Current Page
============================================
*/

function readCurrentPage() {
    let content = getAccessibilityContent();
    speakAccessibility(content);
}

/*
============================================
Global Voice Command Handler Registration
============================================
*/

function registerGlobalAccessibilityCommands() {
    if (window.LMSCommands && typeof window.LMSCommands.registerGlobal === "function") {
        window.LMSCommands.registerGlobal(function(command) {
            const norm = command.toLowerCase().trim();

            if (norm === "read page" || norm.includes("read page") || norm.includes("read this page") || norm.includes("read screen")) {
                readCurrentPage();
                return true;
            }
            if (norm === "help" || norm.includes("accessibility help") || norm.includes("voice help") || norm.includes("help command")) {
                speakAccessibility(
                    "Voice Assistant is active. Available commands include: read page, pause, resume, stop, repeat, go back, open courses, open assignments, open materials, open groups, or open announcements."
                );
                return true;
            }
            if (norm === "pause" || norm.includes("pause reading")) {
                pauseAccessibilityReading();
                return true;
            }
            if (norm === "resume" || norm.includes("resume reading") || norm.includes("continue reading")) {
                resumeAccessibilityReading();
                return true;
            }
            if (norm === "stop" || norm.includes("stop reading") || norm.includes("quiet")) {
                stopAccessibilityReading();
                return true;
            }
            if (norm === "repeat" || norm.includes("say again")) {
                repeatAccessibilityReading();
                return true;
            }
            return false;
        });
    }
}

// Global Exports
window.speakAccessibility = speakAccessibility;
window.stopAccessibilityReading = stopAccessibilityReading;
window.pauseAccessibilityReading = pauseAccessibilityReading;
window.resumeAccessibilityReading = resumeAccessibilityReading;
window.repeatAccessibilityReading = repeatAccessibilityReading;
window.readCurrentPage = readCurrentPage;

/*
============================================
Accessibility Initialization & Event Bindings
============================================
*/

document.addEventListener("DOMContentLoaded", function () {
    loadBestVoice();
    registerGlobalAccessibilityCommands();

    const readButton = document.getElementById("accessibility-read");
    const pauseButton = document.getElementById("accessibility-pause");
    const resumeButton = document.getElementById("accessibility-resume");
    const stopButton = document.getElementById("accessibility-stop");
    const repeatButton = document.getElementById("accessibility-repeat");
    const helpButton = document.getElementById("accessibility-help");

    if (readButton) readButton.onclick = () => readCurrentPage();
    if (pauseButton) pauseButton.onclick = () => pauseAccessibilityReading();
    if (resumeButton) resumeButton.onclick = () => resumeAccessibilityReading();
    if (stopButton) stopButton.onclick = () => stopAccessibilityReading();
    if (repeatButton) repeatButton.onclick = () => repeatAccessibilityReading();

    if (helpButton) {
        helpButton.onclick = function () {
            speakAccessibility(
                "Accessibility assistant is active. You can read the current page, pause reading, resume reading, stop reading, repeat information, or navigate using voice commands."
            );
        };
    }
});