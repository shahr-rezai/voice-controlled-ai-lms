// accessibility/js/pages/assignment-submit.js
// Voice commands for assignment submission page

LMSCommands.register("assignment-submit", function(command){

    // 1. Read submission page
    if (command === "read submission page" || command === "read upload page") {
        if (typeof readCurrentPage === "function") {
            readCurrentPage();
        }
        return true;
    }

    // 2. Trigger file picker input
    if (command === "choose file" || command === "select file" || command === "upload file") {
        const input = document.querySelector("input[type='file']");
        if (input) {
            input.click();
            if (typeof speakAccessibility === "function") {
                speakAccessibility("Please choose your assignment file.");
            }
        } else if (typeof speakAccessibility === "function") {
            speakAccessibility("File input field was not found.");
        }
        return true;
    }

    // 3. Submit assignment form
    if (command === "upload assignment" || command === "send assignment" || command === "submit assignment") {
        const form = document.querySelector("form");
        if (form) {
            if (typeof form.requestSubmit === "function") {
                form.requestSubmit();
            } else {
                form.submit();
            }
        } else if (typeof speakAccessibility === "function") {
            speakAccessibility("Submission form was not found.");
        }
        return true;
    }

    return false;

});