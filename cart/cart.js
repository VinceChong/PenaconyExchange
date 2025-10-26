document.addEventListener('DOMContentLoaded', function () {
    const checkboxes = document.querySelectorAll('.game-checkbox');
    const selectAll = document.getElementById('selectAll');
    const totalDisplay = document.getElementById('total-amount');

    // Load selected items from localStorage
    let checkoutGames = JSON.parse(localStorage.getItem('checkoutGames')) || [];

    // Restore checked state on refresh
    checkboxes.forEach(checkbox => {
        const cartItem = checkbox.closest('.cart-item');
        const title = cartItem.querySelector('.cart-item-title').textContent.trim();

        checkbox.checked = checkoutGames.some(g => g.title === title);

        // Update storage and total on change
        checkbox.addEventListener('change', () => {
            updateCheckoutStorage();
            calculateTotal();
            updateSelectAllState();
        });
    });

    // Select All toggle
    if (selectAll) {
        selectAll.addEventListener('change', () => {
            checkboxes.forEach(cb => cb.checked = selectAll.checked);
            updateCheckoutStorage();
            calculateTotal();
        });
    }

    // Update Select All checked state based on items
    function updateSelectAllState() {
        if (!selectAll) return;
        const allChecked = [...checkboxes].every(cb => cb.checked);
        const noneChecked = [...checkboxes].every(cb => !cb.checked);

        if (allChecked) {
            selectAll.checked = true;
            selectAll.indeterminate = false;
        } else if (noneChecked) {
            selectAll.checked = false;
            selectAll.indeterminate = false;
        } else {
            selectAll.checked = false;
            selectAll.indeterminate = true;
        }
    }

    // Update storage whenever user changes selection
    function updateCheckoutStorage() {
        checkoutGames = [];
        document.querySelectorAll('.game-checkbox:checked').forEach(checkbox => {
            const cartItem = checkbox.closest('.cart-item');
            checkoutGames.push({
                title: cartItem.querySelector('.cart-item-title').textContent.trim(),
                price: cartItem.querySelector('.cart-item-price').textContent.trim(),
                releaseDate: cartItem.querySelector('.cart-item-release')?.textContent.trim() || '',
                image: cartItem.querySelector('img')?.src || '/PenaconyExchange/assets/image/placeholder.png'
            });
        });
        localStorage.setItem('checkoutGames', JSON.stringify(checkoutGames));
    }

    // Calculate total of checked items
    function calculateTotal() {
        let total = 0;
        document.querySelectorAll('.game-checkbox:checked').forEach(checkbox => {
            const priceText = checkbox.closest('.cart-item')
                .querySelector('.cart-item-price').textContent;
            const price = parseFloat(priceText.replace('RM', '').replace(',', ''));
            if (!isNaN(price)) total += price;
        });
        if (totalDisplay) {
            totalDisplay.textContent = 'RM' + total.toFixed(2);
        }
    }

    // Initial run
    calculateTotal();
    updateSelectAllState();
});
