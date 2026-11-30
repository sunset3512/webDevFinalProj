// handles drag/drop logic and update model view

// designate the clothing slots
const outfitSlots = document.querySelectorAll(".outfit-slot");

// clear outfit button + message
const clearButton = document.querySelector("#clear-outfit");
const message = document.querySelector("#builder-message");

// detecting when someone is dragging images
document.addEventListener("dragstart", (event) => {
    console.log("images are being dragged, and we are responsible ! ");

    const image = event.target.closest(".garment-card img");

    if (!image) 
        return;

    const card = image.closest(".garment-card");
    const clothing = {
        name: image.alt, image: image.src, category: card.dataset.category
    };

    event.dataTransfer.setData(
        "text/plain",
        JSON.stringify(clothing)
    );

    event.dataTransfer.effectAllowed = "copy";
});

// letting it be dropped into an outfit slot
outfitSlots.forEach((slot)=>{
    slot.addEventListener("dragover", (event) => {
        event.preventDefault();
        event.dataTransfer.dropEffect = "copy";
    });

    slot.addEventListener("drop", (event) => {
        event.preventDefault();

        let clothing;
        try{
            clothing = JSON.parse(
                event.dataTransfer.getData("text/plain")
            );
        }
        catch {
            return;
        }

        // keeping things in the right place, i.e. pants can't go in the tops section
        if(clothing.category !== slot.dataset.category) {
            message.textContent = "That is not the correct clothing slot.";
            return;
        }

        const outfitImage = slot.querySelector(".outfit-item");
        const removeButton = slot.querySelector(".remove-item");
        const label = slot.querySelector("span");

        outfitImage.src = clothing.image;
        outfitImage.alt = clothing.name;
        outfitImage.hidden = false;
        removeButton.hidden = false;
        label.hidden = true;

        message.textContent = clothing.name + "is now added to your outfit.";
            
    });

});

// removing just one item
document.querySelectorAll(".remove-item").forEach((button) => {
    button.addEventListener("click", () => {
        const slot = button.closest(".outfit-slot");
        const outfitImage = slot.querySelector(".outfit-item");
        const label = slot.querySelector("span");

        outfitImage.removeAttribute("src");
        outfitImage.alt = "";
        outfitImage.hidden = true;
        button.hidden = true;
        label.hidden = false;

        message.textContent = "Item now removed from your outfit.";
    });
});

//complete clear
clearButton.addEventListener("click", () => {
    outfitSlots.forEach((slot) => {
        const outfitImage = slot.querySelector(".outfit-item");
        const removeButton = slot.querySelector(".remove-item");
        const label = slot.querySelector("span");

        outfitImage.removeAttribute("src");
        outfitImage.alt = "";
        outfitImage.hidden = true;

        removeButton.hidden = true;
        label.hidden = false;

        message.textContent = "Your outfit is now empty.";

    });

});

// handles drag/drop logic and update model view
