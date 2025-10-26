<link rel = "stylesheet" href = "/PenaconyExchange/includes/styles.css"/>

<div class="subheader">
    <div class="subheader-content">
        <div class="search-container">
            <form id="game-search-form" onsubmit="return false;">
                <input type="text" id="game" class="search-input" placeholder="Search Games..." onkeyup="game_search()">
                <div id="game-search"></div>
            </form>
        </div>

        <div class="subheader-actions">
            <a href="/PenaconyExchange/cart/" class="action-item">
                <span>Cart</span>
            </a>
            <a href="/PenaconyExchange/wishlist" class="action-item">
                <span>Wishlist</span>
            </a>
            <a href="javascript:void(0);" class="action-item" onclick="showCategories()">
                <span>Category</span>
            </a>
        </div>
    </div>

    <div id="category-container" class="category-dropdown" style="display:none;"></div>
</div>



<script src="/PenaconyExchange/includes/subHeader.js"></script>

