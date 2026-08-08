// accessibility/js/pages/courses.js
// Voice commands for the course index listing page

LMSCommands.register("courses", function(command){

    const cards = document.querySelectorAll(".card, .course-card, tr");
    const courses = [];

    cards.forEach(function(card){
        const title = card.querySelector(".card-title, h5, h4, .course-title, td");
        const button = card.querySelector("a.btn-primary, a.btn, button");

        if(title && button){
            courses.push({
                title: title.innerText.trim(),
                button: button
            });
        }
    });

    // 1. Go to Join Course page
    if(command.includes("join page") || command.includes("join course")){
        window.location.href = "/lms/student/courses/join.php";
        return true;
    }

    // 2. Open course by number/ordinal (e.g. "open course 1", "open second course")
    const idx = LMSCommands.parseIndex(command);
    if(idx !== -1 && courses[idx]){
        courses[idx].button.click();
        return true;
    }

    // 3. Open course by matching title text
    if(command.startsWith("open ") || command.startsWith("go to ") || command.startsWith("view ")){
        const target = command.replace("open ", "").replace("go to ", "").replace("view ", "").trim();

        for(const course of courses){
            if(course.title.toLowerCase().includes(target) || target.includes(course.title.toLowerCase())){
                course.button.click();
                return true;
            }
        }
    }

    return false;

});