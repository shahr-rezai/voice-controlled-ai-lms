// accessibility/js/pages/assignments.js
// Voice commands for assignments listing page

LMSCommands.register("assignments", function(command){

    const assignments = [];
    const items = document.querySelectorAll(".card, tbody tr, .list-group-item");

    items.forEach(function(item){
        const title = item.querySelector(".card-title, h5, h4, .fw-semibold, td");
        const button = item.querySelector("a.btn-primary, a.btn, button");

        if(title && button){
            assignments.push({
                title: title.innerText.trim(),
                button: button
            });
        }
    });

    const idx = LMSCommands.parseIndex(command);

    // 1. Open assignment by index (e.g., "open first assignment", "view assignment 2")
    if(idx !== -1 && assignments[idx]){
        assignments[idx].button.click();
        return true;
    }

    // 2. Open assignment by title match
    if(command.startsWith("open ") || command.startsWith("view ") || command.startsWith("submit ")){
        const target = command.replace("open ", "").replace("view ", "").replace("submit ", "").trim();

        for(const assignment of assignments){
            if(assignment.title.toLowerCase().includes(target) || target.includes(assignment.title.toLowerCase())){
                assignment.button.click();
                return true;
            }
        }
    }

    return false;

});