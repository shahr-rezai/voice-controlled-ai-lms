// accessibility/js/pages/course-view.js
// Voice commands for a single course detail view page

LMSCommands.register("course-view", function(command){

    const materialButtons = [];
    const assignmentButtons = [];

    document.querySelectorAll("a.btn, button.btn").forEach(function(button){
        const text = button.innerText.toLowerCase();

        if(text.includes("open") || text.includes("download") || text.includes("material")){
            materialButtons.push(button);
        }

        if(text.includes("view") || text.includes("submit") || text.includes("assignment")){
            assignmentButtons.push(button);
        }
    });

    const idx = LMSCommands.parseIndex(command);

    // 1. Open material by index (e.g. "open first material", "open material 2")
    if(command.includes("material")){
        if(idx !== -1 && materialButtons[idx]){
            materialButtons[idx].click();
            return true;
        }
    }

    // 2. Open assignment by index (e.g. "view assignment 1", "open second assignment")
    if(command.includes("assignment")){
        if(idx !== -1 && assignmentButtons[idx]){
            assignmentButtons[idx].click();
            return true;
        }
    }

    // 3. Open any button matching spoken title
    if(command.startsWith("open ") || command.startsWith("view ")){
        const query = command.replace("open ", "").replace("view ", "").trim();
        const allButtons = document.querySelectorAll("a.btn, button.btn");

        for(const button of allButtons){
            const card = button.closest(".mb-3, .card, .list-group-item, tr");
            if(card && card.innerText.toLowerCase().includes(query)){
                button.click();
                return true;
            }
        }
    }

    return false;

});