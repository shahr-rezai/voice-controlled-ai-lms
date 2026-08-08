// accessibility/js/pages/groups.js
// Voice commands for groups page

LMSCommands.register("groups", function(command){

    const groups = [];
    const items = document.querySelectorAll(".card, .list-group-item, tr");

    items.forEach(function(item){
        const title = item.querySelector("h5, .card-title, h3, h4, .fw-semibold, td");
        const button = item.querySelector("a.btn-primary, a.btn, button");

        if(title){
            groups.push({
                title: title.innerText.trim(),
                button: button,
                card: item
            });
        }
    });

    const idx = LMSCommands.parseIndex(command);

    // 1. Open group by index (e.g., "open first group", "open group 2")
    if(idx !== -1 && groups[idx]){
        if(groups[idx].button){
            groups[idx].button.click();
        } else if(typeof speakAccessibility === "function"){
            speakAccessibility("No action button found for " + groups[idx].title);
        }
        return true;
    }

    // 2. Open group by title match
    if(command.startsWith("open ") || command.startsWith("view ") || command.startsWith("go to ")){
        const target = command.replace("open ", "").replace("view ", "").replace("go to ", "").trim();

        for(const group of groups){
            if(group.title.toLowerCase().includes(target) || target.includes(group.title.toLowerCase())){
                if(group.button){
                    group.button.click();
                } else if(typeof speakAccessibility === "function"){
                    speakAccessibility("No action button found for " + group.title);
                }
                return true;
            }
        }
    }

    // 3. Read specific group information
    if(command.includes("read group") || command.includes("group information")){
        const info = document.querySelector(".card-body, .group-info, #group-details");
        if(info && typeof speakAccessibility === "function"){
            speakAccessibility("Group Information: " + info.innerText.replace(/\s+/g, " ").trim());
        } else if(typeof speakAccessibility === "function"){
            speakAccessibility("Group information not found.");
        }
        return true;
    }

    // 4. Read group members list
    if(command.includes("read member") || command.includes("group member")){
        const membersList = document.querySelector("table, .members-list, #members-section");
        if(membersList && typeof speakAccessibility === "function"){
            speakAccessibility("Group Members: " + membersList.innerText.replace(/\s+/g, " ").trim());
        } else if(typeof speakAccessibility === "function"){
            speakAccessibility("Group members list not found.");
        }
        return true;
    }

    return false;

});