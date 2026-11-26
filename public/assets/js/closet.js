// to handle closet tabs, clothing filters and cards

document.querySelectorAll(".closet-slider").forEach((slider) => {
    const track = slider.querySelector(".closet-track");

    slider.querySelectorAll(".closet-arrow").forEach((button) => {
        button.addEventListener("click", () => {
            const card = track.querySelector(".garment-card");
            const gap = parseFloat(getComputedStyle(track).columnGap);
            const step = card.getBoundingClientRect().width + gap;

            track.scrollBy({
                left: step * Number(button.dataset.direction),
                behavior: "smooth"
            });
        });
    });
});
