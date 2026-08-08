// accessibility/js/pages/announcements.js
// Voice commands for announcements page

LMSCommands.register("announcements", function(command){

    const announcements = [];
    const cards = document.querySelectorAll(".card, .announcement-item, .list-group-item");

    cards.forEach(function(card){
        const title = card.querySelector(".card-header h5, .card-title, h5, h4, h3");
        const removeButton = card.querySelector(".card-header a.btn, button.btn-close, .btn-remove, .btn-danger, a.btn");

        if(title || card.innerText.trim()){
            announcements.push({
                title: title ? title.innerText.trim() : "",
                card: card,
                removeButton: removeButton
            });
        }
    });

    const idx = LMSCommands.parseIndex(command);

    // 1. Read latest / newest announcement
    if(command.includes("latest") || command.includes("newest")){
        if(announcements[0]){
            if(typeof speakAccessibility === "function"){
                speakAccessibility(announcements[0].card.innerText.replace(/\s+/g, " ").trim());
            }
        } else if(typeof speakAccessibility === "function"){
            speakAccessibility("No announcements were found.");
        }
        return true;
    }

    // 2. Read announcement by index (e.g., "read first announcement", "read announcement 2")
    if(command.includes("read") && idx !== -1){
        if(announcements[idx]){
            if(typeof speakAccessibility === "function"){
                speakAccessibility(announcements[idx].card.innerText.replace(/\s+/g, " ").trim());
            }
        } else if(typeof speakAccessibility === "function"){
            speakAccessibility("Announcement number " + (idx + 1) + " was not found.");
        }
        return true;
    }

    // 3. Hide or remove announcement by index (e.g., "hide first announcement", "dismiss announcement 2")
    if((command.includes("hide") || command.includes("remove") || command.includes("dismiss")) && idx !== -1){
        if(announcements[idx] && announcements[idx].removeButton){
            announcements[idx].removeButton.click();
        } else if(typeof speakAccessibility === "function"){
            speakAccessibility(announcements[idx] ? "Remove button not found for this announcement." : "Announcement not found.");
        }
        return true;
    }

    // 4. Read announcement matching keyword topic (e.g., "read announcement about exam")
    if(command.includes("read") && (command.includes("about") || command.includes("for"))){
        const target = command.replace(/.*(about|for)\s+/, "").trim();

        for(const item of announcements){
            if(item.card.innerText.toLowerCase().includes(target)){
                if(typeof speakAccessibility === "function"){
                    speakAccessibility(item.card.innerText.replace(/\s+/g, " ").trim());
                }
                return true;
            }
        }
    }

    return false;

});