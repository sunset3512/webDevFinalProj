// handles drag/drop logic and update model view

const stage = document.querySelector(".model-stage");

// designate the clothing slots
const outfitSlots = document.querySelectorAll(".outfit-slot");

// clear outfit button + message
const clearButton = document.querySelector("#clear-outfit");
const message = document.querySelector("#builder-message");

function getSlot(category) {
    return document.querySelector(`.outfit-slot[data-category="${category}"]`);
}

function clearSlot(slot) {
    const img = slot.querySelector(".outfit-item");
    img.removeAttribute("src");
    img.alt = "";
    img.hidden = true;
    slot.querySelector(".remove-item").hidden = true;
    slot.querySelector("span").hidden = false;
}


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

// the category picks the slot, and you drag it onto
stage.addEventListener("dragover", (event) => {
    event.preventDefault();
    event.dataTransfer.dropEffect = "copy";
});

stage.addEventListener("drop", (event) => {
    event.preventDefault();

    let clothing;
    try {
        clothing = JSON.parse(event.dataTransfer.getData("text/plain"));
    } 
    catch {
        return;
    }

    const slot = getSlot(clothing.category);
    if(!slot) return;

    // a dress replaces top + bottoms; a top or bottoms replaces the dress
    if (clothing.category === "dresses") {
        clearSlot(getSlot("tops"));
        clearSlot(getSlot("bottoms"));
    } else if (clothing.category === "tops" || clothing.category === "bottoms") {
        clearSlot(getSlot("dresses"));
    }

    const img = slot.querySelector(".outfit-item");
    img.src = clothing.image;
    img.alt = clothing.name;
    img.hidden = false;
    slot.querySelector(".remove-item").hidden = false;
    slot.querySelector("span").hidden = true;

    message.textContent = clothing.name + " is now added to your outfit.";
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

// complete clear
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
