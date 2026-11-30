// upload form elements
const imageInput = document.querySelector("#clothing-image");
const previewContainer = document.querySelector("#image-preview-container");
const imagePreview = document.querySelector("#image-preview");
const uploadMessage = document.querySelector("#upload-message");

let currentImageURL = null;

// preview of selected image
ImageInput.addEventListener("change", () => {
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
