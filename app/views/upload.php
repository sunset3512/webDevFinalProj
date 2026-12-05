<div class="upload-section">
    <h2>Upload Your Clothes</h2>

    <form id="upload-form"
          action=""
          method="POST"
          enctype="multipart/form-data">
		<input type="hidden" name="upload_garment" value="1">
		<input type="hidden" name="form_token" value="<?= formToken() ?>">

        <label for="clothing-name">
            Clothing Item name: 
        </label>

        <input
            type="text"
            id="clothing-name"
            name="name"
            maxlength="100"
            placeholder="Example: flare jeans"
            required
        >

        <label for="clothing-category">
            Category: 
        </label>

        <select id="clothing-category"
                name="category"
                required>

            <option value="">choose a category</option>
            <option value="tops">Tops</option>
            <option value="bottoms">Bottoms</option>
            <option value="dresses">Dresses</option>
            <option value="shoes">Shoes</option>

        </select>

        <label for="clothing-color">
            Color: 
        </label>

        <input
            type="text"
            id="clothing-color"
            name="color"
            maxlength="40"
            placeholder="Example: red"
            required
        >

        <label for="clothing-subtype">
            Type (optional): 
        </label>

        <input
            type="text"
            id="clothing-subtype"
            name="subtype"
            maxlength="40"
            placeholder="Example: tank top"
        >

        <label for="clothing-image">
            Choose image
        </label>

        <input
            type="file"
            id="clothing-image"
            name="clothing-image"
            accept="image/png, image/jpeg, image/webp"
            required
        >

        <div id="image-preview-container" hidden>
            <p>image preview: </p>

            <img
                id="image-preview"
                src=""
                alt="Selected clothing preview"
            >
        </div>

        <button type="submit">
            Upload Picture
        </button>

    </form>

    <p id="upload-message" aria-live="polite">
    <?php
    if(($_GET['upload'] ?? '') === 'success') {
        echo 'Your clothing item was uploaded successfully!';
    } 
    elseif(($_GET['upload'] ?? '') === 'error') {
        echo 'Something went wrong. Please check your information and try again.';
    }
    ?>
    </p>
</div>
