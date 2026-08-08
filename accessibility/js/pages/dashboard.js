// accessibility/js/pages/dashboard.js
// Voice commands for student dashboard

LMSCommands.register("dashboard", function(command){

    // 1. Read upcoming deadlines section
    if(command.includes("deadline") || command === "read deadlines"){
        const section = document.querySelector("#deadlines-section, .deadlines-section, [data-section='deadlines'], .deadlines-card");

        if(section && section.innerText.trim()){
            const text = section.innerText.replace(/\s+/g, " ").trim();
            if(typeof speakAccessibility === "function"){
                speakAccessibility("Upcoming Deadlines: " + text);
            }
        } else if(typeof speakAccessibility === "function"){
            speakAccessibility("No upcoming deadlines were found on your dashboard.");
        }
        return true;
    }

    // 2. Navigation Actions
    const routes = {
        "courses": "/lms/student/courses/index.php",
        "assignments": "/lms/student/assignments/index.php",
        "groups": "/lms/student/groups/index.php",
        "announcements": "/lms/student/announcements/index.php",
        "materials": "/lms/student/materials/index.php",
        "join": "/lms/student/courses/join.php"
    };

    for(const [key, path] of Object.entries(routes)){
        if(command.includes(key)){
            window.location.href = path;
            return true;
        }
    }

    return false;

});