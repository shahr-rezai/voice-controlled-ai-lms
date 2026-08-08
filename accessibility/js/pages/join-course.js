// accessibility/js/pages/join-course.js
// Voice commands for joining a course with a code

LMSCommands.register("join-course", function(command, rawCommand){

    const input = document.querySelector("input[name='code'], input[type='text'], input[type='number'], #course_code");
    const submitBtn = document.querySelector("button[type='submit'], input[type='submit'], .btn-primary");

    // 1. Enter 6-digit course code (e.g., "code 123456" or "123456")
    const digitsMatch = (rawCommand || command).match(/\d{6}/) || (rawCommand || command).match(/\d+/);

    if(digitsMatch && input){
        input.value = digitsMatch[0];
        input.dispatchEvent(new Event('input', { bubbles: true }));
        if(typeof speakAccessibility === "function"){
            speakAccessibility("Entered course code " + digitsMatch[0].split("").join(" "));
        }
        return true;
    }

    // 2. Confirm and submit course join form
    if(command.includes("confirm course join") || command.includes("confirm join") || command.includes("join course")){
        if(submitBtn){
            submitBtn.click();
            return true;
        } else if(typeof speakAccessibility === "function"){
            speakAccessibility("Join button was not found on this page.");
        }
        return true;
    }

    return false;

});