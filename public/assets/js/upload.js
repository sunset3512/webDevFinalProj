// upload form elements
const imageInput = document.querySelector("#clothing-image");
const previewContainer = document.querySelector("#image-preview-container");
const imagePreview = document.querySelector("#image-preview");
const uploadMessage = document.querySelector("#upload-message");

let currentImageURL = null;

// preview of selected image
imageInput.addEventListener("change", () => {
    const file = imageInput.files[0];

    if(currentImageURL) {
        URL.revokeObjectURL(currentImageURL);
        currentImageURL = null;
    }
    if(!file) {
        previewContainer.hidden = true;
        imagePreview.removeAttribute("src");
        return;
    }

    //allowed file types
    const allowedTypes = [
        "image/png",
        "image/jpeg",
        "image/jpg",
        "image/webp"
    ];

    if(!allowedTypes.includes(file.type)) {
        uploadMessage.textContent = "select a PNG, JPG, or WEBP image.";

        imageInput.value = "";
        previewContainer.hidden = true;
        return;
    }

    uploadMessage.textContent = "";

    // temporary preview
    currentImageURL = URL.createObjectURL(file);

    imagePreview.src = currentImageURL;
    previewContainer.hidden = false;
});

// remove background in browser before uploading images using library @imgly/background-removal
imageInput.addEventListener("change", async () => {
    const file = imageInput.files[0];
    if(!file || file.type === "image/png" && file.name === "garment.png")
        return;

    const submitButton = document.querySelector("#upload-form button[type='submit']");
    submitButton.disabled = true;
    uploadMessage.textContent = "removing background... (the first time can take a minute)";

    try{
        const{ removeBackground } = await import(
            "https://cdn.jsdelivr.net/npm/@imgly/background-removal/+esm"
        );
        const blob = await removeBackground(file);

        // swap selected file for transparent PNG
        const cleaned = new File([blob], "garment.png", { type: "image/png" });
        const transfer = new DataTransfer();
        transfer.items.add(cleaned);
        imageInput.files = transfer.files;

        // update the image preview
        if (currentImageURL) URL.revokeObjectURL(currentImageURL);
        currentImageURL = URL.createObjectURL(cleaned);
        imagePreview.src = currentImageURL;

        uploadMessage.textContent = "background removed.";
    } 
    catch(error){
        console.error(error);
        uploadMessage.textContent = "Couldn't remove the background from uploaded image. The original image will be uploaded instead.";
    } 
    finally{
        submitButton.disabled = false;
    }
});
