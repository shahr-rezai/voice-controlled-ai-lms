// accessibility/js/pages/material-view.js
// Voice commands specifically for materials view page (materials/view.php)

LMSCommands.register("material-view", function(command){

    // 1. Back to Materials / Navigation
    if (command === "back" || command === "go back" || command === "back to materials") {
        const backLink = document.querySelector("a[href*='index'], a[href*='materials'], .btn-back");
        if (backLink) {
            backLink.click();
        } else {
            window.history.back();
        }
        return true;
    }

    // 2. Explain Material & Visuals
    if (command === "explain" || command === "explain material" || command === "explain visuals" || command === "explain material and visuals") {
        if (typeof startInitialExplanation === "function") {
            startInitialExplanation();
        } else {
            const explainBtn = document.querySelector("#btn-explain, .btn-explain, [data-voice-action='explain']");
            if (explainBtn) explainBtn.click();
        }
        return true;
    }

    // 3. Audio Playback Controls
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

    // 4. Select Language Options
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

    // 5. Send / Submit Question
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