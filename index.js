const showMoreBtn = document.getElementById('showMoreBtn');
const gameItems = document.querySelectorAll('.game-card-item');
let visibleCount = 5;

gameItems.forEach((item, index) => {
    if (index >= visibleCount) {
        item.classList.add('hidden');
    }
});

if (showMoreBtn) {
    showMoreBtn.addEventListener('click', () => {
        const nextCount = visibleCount + 5;

        for (let i = visibleCount; i < nextCount && i < gameItems.length; i++) {
            gameItems[i].classList.remove('hidden');
        }

        visibleCount = nextCount;

        if (visibleCount >= gameItems.length) {
            showMoreBtn.style.display = 'none';
        }
    });
}
