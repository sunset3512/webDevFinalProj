
<style>
    .model-stage {
        position: relative;
        width: 400px;
        height: 800px;
        margin: 0 auto;
        isolation: isolate;
        border: 1px solid #ccc;
    }
    .model-stage .model-figure {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
    }
    .model-stage .outfit-slot {
        position: absolute;
        z-index: 2;
        display: flex;
        justify-content: center;
        align-items: flex-start;   
        pointer-events: none;      
    }
    .model-stage .outfit-slot span {
        display: none;
    }
    .model-stage .outfit-slot[data-category="tops"] {
        top: 20%; height: 30%; left: 15%; width: 70%;
    }
    .model-stage .outfit-slot[data-category="bottoms"] {
        top: 46%; height: 41%; left: 25%; width: 50%;
    }
    /* change both of these, and find the other sizing problem */
    .model-stage .outfit-slot[data-category="dresses"] {
        top: 20%; height: 52%; left: 18%; width: 64%; z-index: 3;
    }
    .model-stage .outfit-slot[data-category="shoes"] {
        top: 84%; height: 14%; left: 25%; width: 50%; align-items: center;
    }
    .model-stage .outfit-item {
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: center top;
    }
    .model-stage .outfit-slot[data-category="shoes"] .outfit-item {
        object-position: center;
    }
    .model-stage .remove-item {
        position: absolute;
        top: 0;
        right: 0;
        z-index: 4;
        pointer-events: auto;
    }
    /* when we add model
    .model-stage .model-figure {
        object-fit: contain;
    }*/
</style>

<div class = "outfit-builder">
    <p>Click and drag the clothes from your closet onto our model</p>

    <div class = "model-stage">
        <!-- for model
        <img class="model-figure" src="assets/images/model.png" alt="Model" draggable="false">
        -->
        <div class = "outfit-slot" data-category = "tops">
            <span>Top</span>
            <img class="outfit-item" hidden alt="">
            <button class="remove-item" type="button" hidden>×</button>
        </div>

        <div class = "outfit-slot" data-category = "bottoms">
            <span>Bottoms</span>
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

