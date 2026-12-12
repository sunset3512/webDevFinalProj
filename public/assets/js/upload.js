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

        const trimmedBlob = await trimTransparent(blob);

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
// mess with this for correct sizing. when garment slots don't size correctly, it is probably this.
async function trimTransparent(blob, maxSize = 800) {
    const bitmap = await createImageBitmap(blob);
    const canvas = document.createElement("canvas");
    canvas.width = bitmap.width;
    canvas.height = bitmap.height;
    const ctx = canvas.getContext("2d", { willReadFrequently: true });
    ctx.drawImage(bitmap, 0, 0);

    const { data, width, height } = ctx.getImageData(0, 0, canvas.width, canvas.height);
    let top = height, left = width, right = -1, bottom = -1;

    for(let y = 0; y < height; y++) {
        for(let x = 0; x < width; x++) {
            if(data[(y * width + x) * 4 + 3] > 10) {
                if (x < left) left = x;
                if (x > right) right = x;
                if (y < top) top = y;
                if (y > bottom) bottom = y;
            }
        }
    }

    if(right < 0) return blob;   

    const w = right - left + 1;
    const h = bottom - top + 1;
    const scale = Math.min(1, maxSize / Math.max(w, h));

    const out = document.createElement("canvas");
    out.width = Math.round(w * scale);
    out.height = Math.round(h * scale);
    out.getContext("2d").drawImage(canvas, left, top, w, h, 0, 0, out.width, out.height);

    return new Promise((resolve) => out.toBlob(resolve, "image/png"));
}
