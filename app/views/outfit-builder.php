// left panel with model and drop panel
// left panel with model and drop panel

<div class = "outfit-builder">
    <p>click and drag the clothes from your closet into our model</p>

    <div class = "model-stage">
        <div class = "model-placeholder">
            the model 
        </div>
    
        <div class = "outfit-slot" data-category = "tops">
            <span>Top</span>
            <img class="outfit-item" hidden alt="">
            <button class="remove-item" type="button" hidden>×</button>
        </div>

        <div class = "outfit-slot" data-category = "bottoms">
            <span>Pants</span>
            <img class="outfit-item" hidden alt="">
            <button class="remove-item" type="button" hidden>×</button>
        </div>

        <div class = "outfit-slot" data-category = "dresses">
            <span>Dress</span>
            <img class="outfit-item" hidden alt="">
            <button class="remove-item" type="button" hidden>×</button>
        </div>

        <div class = "outfit-slot" data-category = "shoes">
            <span>Shoes</span>
            <img class="outfit-item" hidden alt="">
            <button class="remove-item" type="button" hidden>×</button>
        </div>
    </div>

    <button type = "button" id = "clear-outfit">
        clear outfit
    </button>

    <p id = "builder-message" aria-live = "polite">
        Your outfit is empty.
    </p>
</div>


