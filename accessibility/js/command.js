// accessibility/js/command.js
// Command registry and execution engine

const LMSCommands = (function(){

    const pages = {};
    const globalHandlers = [];

    function register(page, handler){
        pages[page] = handler;
    }

    function registerGlobal(handler){
        globalHandlers.push(handler);
    }

    function getCurrentPage(){
        const path = window.location.pathname;

        if(path.includes("/student/dashboard")) return "dashboard";
        if(path.includes("/student/courses/join")) return "join-course";
        if(path.includes("/student/courses/view")) return "course-view";
        if(path.includes("/student/courses")) return "courses";
        if(path.includes("/student/assignments/submit")) return "assignment-submit";
        if(path.includes("/student/assignments/view")) return "assignment-view";
        if(path.includes("/student/assignments")) return "assignments";
        if(path.includes("/student/materials/view")) return "material-view";
        if(path.includes("/student/materials")) return "materials";
        if(path.includes("/student/announcements")) return "announcements";
        if(path.includes("/student/groups")) return "groups";

        return "page";
    }

    // Helper method to extract zero-based index from spoken numbers or ordinals
    function parseIndex(text) {
        if(!text) return -1;
        const normalized = text.toLowerCase();

        const map = {
            "first": 0, "1st": 0, "one": 0, "1": 0,
            "second": 1, "2nd": 1, "two": 1, "2": 1, "to": 1, "too": 1,
            "third": 2, "3rd": 2, "three": 2, "3": 2,
            "fourth": 3, "4th": 3, "four": 3, "4": 3, "for": 3,
            "fifth": 4, "5th": 4, "five": 4, "5": 4,
            "sixth": 5, "6th": 5, "six": 5, "6": 5,
            "seventh": 6, "7th": 6, "seven": 6, "7": 6,
            "eighth": 7, "8th": 7, "eight": 7, "8": 7,
            "ninth": 8, "9th": 8, "nine": 8, "9": 8,
            "tenth": 9, "10th": 9, "ten": 9, "10": 9
        };

        const words = normalized.split(/\s+/);
        for(let word of words) {
            if(map[word] !== undefined) return map[word];
        }
        return -1;
    }

    function normalize(command){
        let text = command
            .toLowerCase()
            .trim()
            .replace(/[.,!?]/g, "")
            .replace(/\s+/g, " ");

        // Exact aliases (preserves target numbers/code parameters from being swallowed)
        const exactAliases = [
            { patterns:["read this page", "read the page", "read page", "read current page"], command:"read page" },
            { patterns:["repeat", "say that again", "repeat that"], command:"repeat" },
            { patterns:["pause", "pause reading"], command:"pause" },
            { patterns:["resume", "resume reading", "continue reading", "continue"], command:"resume" },
            { patterns:["stop", "stop reading", "quiet", "shut up"], command:"stop" },
            { patterns:["go back", "previous page", "back"], command:"go back" },
            { patterns:["help", "voice help", "accessibility help"], command:"help" },

            { patterns:["open dashboard", "go to dashboard", "show dashboard", "dashboard"], command:"open dashboard" },
            { patterns:["show my courses", "list my courses", "courses index"], command:"open courses" },
            { patterns:["show my assignments", "list my assignments", "assignments index"], command:"open assignments" },
            { patterns:["show materials", "list materials", "materials index"], command:"open materials" },
            { patterns:["show announcements", "list announcements"], command:"open announcements" },
            { patterns:["show my groups", "list my groups"], command:"open groups" },

            { patterns:["read deadlines", "read upcoming deadlines", "show deadlines"], command:"read deadlines" }
        ];

        for(const alias of exactAliases){
            for(const pattern of alias.patterns){
                if(text === pattern){
                    return alias.command;
                }
            }
        }

        return text;
    }

    function execute(command){
        const page = getCurrentPage();
        const normalized = normalize(command);
        const raw = command.toLowerCase().trim();

        // 1. Direct Accessibility Toolbar Button Triggers
        if (normalized === "stop" || raw === "stop reading" || raw === "quiet" || raw === "shut up") {
            const btn = document.getElementById("accessibility-stop");
            if (btn) btn.click();
            else if (typeof window.stopAccessibilityReading === "function") window.stopAccessibilityReading();
            return true;
        }
        if (normalized === "pause" || raw === "pause reading") {
            const btn = document.getElementById("accessibility-pause");
            if (btn) btn.click();
            else if (typeof window.pauseAccessibilityReading === "function") window.pauseAccessibilityReading();
            return true;
        }
        if (normalized === "resume" || raw === "resume reading" || raw === "continue reading" || raw === "continue") {
            const btn = document.getElementById("accessibility-resume");
            if (btn) btn.click();
            else if (typeof window.resumeAccessibilityReading === "function") window.resumeAccessibilityReading();
            return true;
        }
        if (normalized === "repeat" || raw === "repeat reading" || raw === "say again") {
            const btn = document.getElementById("accessibility-repeat");
            if (btn) btn.click();
            else if (typeof window.repeatAccessibilityReading === "function") window.repeatAccessibilityReading();
            return true;
        }
        if (normalized === "read page") {
            const btn = document.getElementById("accessibility-read");
            if (btn) btn.click();
            else if (typeof window.readCurrentPage === "function") window.readCurrentPage();
            return true;
        }
        if (normalized === "help") {
            const btn = document.getElementById("accessibility-help");
            if (btn) btn.click();
            return true;
        }

        // 2. Try page-specific handler first
        if(pages[page] && typeof pages[page] === "function"){
            let handled = pages[page](normalized, raw);
            if(!handled && normalized !== raw){
                handled = pages[page](raw, raw);
            }
            if(handled) return true;
        }

        // 3. Try global registered handlers
        for(const handler of globalHandlers){
            if(typeof handler === "function"){
                const handled = handler(normalized) || handler(raw);
                if(handled) return true;
            }
        }

        // 4. Direct global navigation fallbacks
        if(normalized === "open dashboard" || raw.includes("go to dashboard")){
            window.location.href = "/lms/student/dashboard.php";
            return true;
        }
        if(normalized === "open courses" || raw === "go to courses" || raw === "courses"){
            window.location.href = "/lms/student/courses/index.php";
            return true;
        }
        if(normalized === "open assignments" || raw === "go to assignments" || raw === "assignments"){
            window.location.href = "/lms/student/assignments/index.php";
            return true;
        }
        if(normalized === "open materials" || raw === "go to materials" || raw === "materials"){
            window.location.href = "/lms/student/materials/index.php";
            return true;
        }
        if(normalized === "open announcements" || raw === "go to announcements" || raw === "announcements"){
            window.location.href = "/lms/student/announcements/index.php";
            return true;
        }
        if(normalized === "open groups" || raw === "go to groups" || raw === "groups"){
            window.location.href = "/lms/student/groups/index.php";
            return true;
        }
        if(normalized === "go back"){
            window.history.back();
            return true;
        }

        return false;
    }

    return {
        register,
        registerGlobal,
        execute,
        getCurrentPage,
        parseIndex
    };

})();

window.LMSCommands = LMSCommands;