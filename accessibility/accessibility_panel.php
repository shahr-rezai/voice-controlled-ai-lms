<section class="student-accessibility-bar" aria-label="Accessibility tools">
    <div class="container accessibility-inner">

        <!-- Accessibility Title -->
        <div class="accessibility-title">
            <div class="accessibility-title-icon">
                <i class="bi bi-universal-access"></i>
            </div>
            <div>
                <strong>Accessibility Tools</strong>
                <small>Read and control this page</small>
            </div>
        </div>

        <!-- Reader Controls -->
        <div class="reader-controls">
            <button
                type="button"
                class="btn reader-button"
                id="accessibility-read"
                aria-label="Read this page"
            >
                <i class="bi bi-volume-up-fill me-1"></i>
                Read Page
            </button>

            <button
                type="button"
                class="btn reader-button"
                id="accessibility-pause"
                aria-label="Pause reading"
            >
                <i class="bi bi-pause-fill me-1"></i>
                Pause
            </button>

            <button
                type="button"
                class="btn reader-button"
                id="accessibility-resume"
                aria-label="Resume reading"
            >
                <i class="bi bi-play-fill me-1"></i>
                Resume
            </button>

            <button
                type="button"
                class="btn reader-button"
                id="accessibility-stop"
                aria-label="Stop reading"
            >
                <i class="bi bi-stop-fill me-1"></i>
                Stop
            </button>

            <button
                type="button"
                class="btn reader-button"
                id="accessibility-repeat"
                aria-label="Repeat reading"
            >
                <i class="bi bi-arrow-repeat me-1"></i>
                Repeat
            </button>

            <select
                id="lms-speech-rate"
                class="form-select reader-speed"
                aria-label="Reading speed"
            >
                <option value="0.7">Slow</option>
                <option value="1" selected>Normal</option>
                <option value="1.25">Fast</option>
            </select>

            <button
                type="button"
                class="btn reader-button"
                id="accessibility-help"
                aria-label="Accessibility help"
            >
                <i class="bi bi-question-circle-fill me-1"></i>
                Help
            </button>
        </div>

        <!-- Voice Assistant -->
        <button
            type="button"
            id="lms-voice-button"
            class="voice-command-button"
            onclick="toggleVoiceAssistant()"
            aria-label="Start voice assistant"
            title="Start voice assistant"
        >
            <i id="lms-voice-icon" class="bi bi-mic-fill me-1"></i>
            <span id="lms-voice-button-text">Voice Assistant</span>
        </button>

    </div>
</section>