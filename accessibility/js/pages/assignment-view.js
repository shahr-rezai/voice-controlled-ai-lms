// accessibility/js/pages/assignment-view.js
// Voice commands for assignment view page

LMSCommands.register("assignment-view", function(command){

    function speakDataSection(selector, fallbackText) {
        const section = document.querySelector(selector);
        if (section && section.innerText.trim()) {
            speakAccessibility(section.innerText.trim());
        } else if (typeof speakAccessibility === "function") {
            speakAccessibility(fallbackText || "Information not available.");
        }
    }

    const readMap = {
        "read description": "[data-voice-read='description']",
        "read assignment description": "[data-voice-read='description']",
        "read due date": "[data-voice-read='due-date']",
        "read deadline": "[data-voice-read='due-date']",
        "read submission status": "[data-voice-read='submission-status']",
        "check submission status": "[data-voice-read='submission-status']",
        "read grade": "[data-voice-read='grade']",
        "check my grade": "[data-voice-read='grade']",
        "read feedback": "[data-voice-read='feedback']",
        "read professor feedback": "[data-voice-read='feedback']"
    };

    // 1. Read entire assignment view page
    if (command === "read assignment" || command === "read assignment details") {
        if (typeof readCurrentPage === "function") {
            readCurrentPage();
        }
        return true;
    }

    // 2. Read mapped data section text
    if (readMap[command]) {
        speakDataSection(readMap[command]);
        return true;
    }

    // 3. Navigate to submission page
    if (command === "open submission page" || command === "go to submission page") {
        const button = document.querySelector("a.btn-primary, button.btn-primary");
        if (button) {
            button.click();
        } else if (typeof speakAccessibility === "function") {
            speakAccessibility("Submission link was not found.");
        }
        return true;
    }

    // 4. Open file attachment by index (e.g., "open first file", "open file 2")
    const idx = LMSCommands.parseIndex(command);
    if (command.includes("file") && idx !== -1) {
        const files = document.querySelectorAll("a.btn-outline-primary, .file-link, a[download]");
        if (files[idx]) {
            files[idx].click();
        } else if (typeof speakAccessibility === "function") {
            speakAccessibility("File attachment not found.");
        }
        return true;
    }

    // 5. Back to Materials / Navigation
    if (command === "back" || command === "go back" || command === "back to materials") {
        const backLink = document.querySelector("a[href*='material'], a[href*='index'], .btn-back");
        if (backLink) {
            backLink.click();
        } else {
            window.history.back();
        }
        return true;
    }

    // 6. Explain Material & Visuals
    if (command === "explain" || command === "explain material" || command === "explain assignment" || command === "explain visuals" || command === "explain material and visuals") {
        if (typeof startInitialExplanation === "function") {
            startInitialExplanation();
        } else {
            const explainBtn = document.querySelector("#btn-explain, .btn-explain, [data-voice-action='explain']");
            if (explainBtn) explainBtn.click();
        }
        return true;
    }

    // 7. Audio Playback Controls
    if (command === "pause" || command === "play" || command === "resume") {
        if (typeof toggleAudioPlayback === "function") toggleAudioPlayback();
        return true;
    }
    if (command === "replay" || command === "repeat" || command === "read again") {
        if (typeof replayAudio === "function") replayAudio();
        return true;
    }
    if (command === "stop" || command === "silence") {
        if (typeof stopAllAudio === "function") stopAllAudio();
        return true;
    }

    // 8. Select Language Options
    if (command === "english" || command === "set english") {
        const langSelect = document.getElementById("ai-language-select");
        if (langSelect) langSelect.value = "en";
        return true;
    }
    if (command === "bangla" || command === "set bangla") {
        const langSelect = document.getElementById("ai-language-select");
        if (langSelect) langSelect.value = "bn";
        return true;
    }
    if (command === "persian" || command === "set persian") {
        const langSelect = document.getElementById("ai-language-select");
        if (langSelect) langSelect.value = "fa";
        return true;
    }

    // 9. Send / Submit Question
    if (command === "send" || command === "send question" || command === "submit question") {
        if (typeof sendInteractiveQuery === "function") {
            sendInteractiveQuery();
        } else {
            const sendBtn = document.querySelector("#btn-send, .btn-send, button[type='submit']");
            if (sendBtn) sendBtn.click();
        }
        return true;
    }

    return false;

});