// accessibility/js/pages/materials.js
// Voice commands for materials page

LMSCommands.register("materials", function(command){

    const materials = [];
    const rows = document.querySelectorAll("tbody tr, .card, .list-group-item");

    rows.forEach(function(row){
        const title = row.querySelector(".fw-semibold, .card-title, h5, h4, td");
        const button = row.querySelector("a.btn-primary, a.btn, button");

        if(title && button){
            materials.push({
                title: title.innerText.trim(),
                button: button
            });
        }
    });

    const idx = LMSCommands.parseIndex(command);

    // 1. Read specific material title by index (e.g., "read first material", "read material 2")
    if(command.includes("read") && idx !== -1 && materials[idx]){
        if(typeof speakAccessibility === "function"){
            speakAccessibility(materials[idx].title);
        }
        return true;
    }

    // 2. Open material by index (e.g., "open first material", "download material 2")
    if((command.includes("open") || command.includes("download")) && idx !== -1 && materials[idx]){
        materials[idx].button.click();
        return true;
    }

    // 3. Open material by title match
    if(command.startsWith("open ") || command.startsWith("download ")){
        const target = command.replace("open ", "").replace("download ", "").trim();

        for(const material of materials){
            if(material.title.toLowerCase().includes(target) || target.includes(material.title.toLowerCase())){
                material.button.click();
                return true;
            }
        }
    }

    return false;

});