const track = document.querySelector('.game-slider-track');
const slides = Array.from(document.querySelectorAll('.game-slide'));
const slideCount = slides.length;

const firstClone = slides[0].cloneNode(true);
track.appendChild(firstClone);

let currentIndex = 0;
let isTransitioning = false;

function showNextSlide() {
    if (isTransitioning) return;
    isTransitioning = true;

    currentIndex++;
    track.style.transition = 'transform 0.5s ease-in-out';
    track.style.transform = `translateX(-${currentIndex * 100}%)`;

    if (currentIndex === slideCount) {
        setTimeout(() => {
            track.style.transition = 'none';
            track.style.transform = 'translateX(0)';
            currentIndex = 0;
            isTransitioning = false;
        }, 500); 
    } else {
        setTimeout(() => { isTransitioning = false; }, 500);
    }
}
setInterval(showNextSlide, 4500);

document.addEventListener("DOMContentLoaded", () => {
    const gameCards = document.querySelectorAll(".game-main");

    gameCards.forEach(card => {
        const mainImage = card.querySelector(".main-image");
        const thumbs = card.querySelectorAll(".preview-thumbs img");

        if (!mainImage) return;

        const originalSrc = mainImage.src;

        thumbs.forEach(thumb => {
            thumb.addEventListener("mouseenter", () => {
                mainImage.src = thumb.getAttribute("src"); 
            });

            thumb.addEventListener("mouseleave", () => {
                mainImage.src = originalSrc; 
            });
        });
    });
});
