<style>
.game-cards-container {
    display: flex;
    flex-wrap: wrap;     
    justify-content: center; 
    gap: 20px;           
    margin: 20px 0;
}

.game-main-link {
    text-decoration: none;
    color: inherit;
    display: block;
}

.game-main {
    display: flex;
    margin: 10px auto;
    width: 1100px;
    height: 450px;
    align-items: flex-start;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.6); 
}

.left-side {
    width: 800px;
    height: 450px;
    background: #1c5fa5;
    overflow: hidden;
    margin-bottom: 15px;
}

.left-side img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
}

.preview-thumbs {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    row-gap: 7px;
}

.preview-thumbs img {
    width: 128px;
    height: 70px;
    object-fit: cover;
    border-radius: 4px;
    cursor: pointer;
    border: 2px solid transparent;
    transition: transform 0.3s ease, border 0.3s ease;
}

.preview-thumbs img:hover {
    border: 2px solid #66c0f4;
    transform: scale(1.1);  
    z-index: 2;             
}

.right-side {
    background-color: #2a475e;
    padding: 10px;
    width: 280px;
    height: 430px;
    display: flex;              
    flex-direction: column; 
}

.right-side h2 {
    margin-top: 0;
    color: white;
    font-size: 24px;
    padding-bottom: 10px;
}

.right-side h3 {
    color: #66c0f4;
    margin-top: 10px;
    margin-bottom: 10px;
    font-size: 18px;
}

.categories {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
}

.categories span {
    background-color: #1b2838;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    color: #c7d5e0;
}

.game-description {
    margin-top: 15px;
    font-size: 10px;
    font-weight: 100;
}

.game-price {
    margin: auto 0 0 0; 
    display: flex;
    flex-direction: column;
    justify-content: flex-end; 
}

.game-price h6{
    font-size: 14px;
    line-height: 1.6;
    text-shadow: 1px 1px 3px rgba(0,0,0,0.7);
    color: #eee;
}

.preview-thumbs {
    display: flex;
    gap: 5px;
    margin: 5px 0;
}

.preview-thumb {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border-radius: 3px;
}

.game-slider {
    width: 100%;
    overflow: hidden; 
    position: relative;
}

.game-slider-track {
    display: flex;
    transition: transform 0.5s ease-in-out;
}

.game-slide {
    min-width: 100%; 
    box-sizing: border-box;
}
</style>

<div class="game-slider">
    <div class="game-slider-track">
        <?php foreach (array_keys($allGameDetails) as $gameId):  
            $sgameDetails = $allGameDetails[$gameId];
            $sgamePreviews = $allGamePreviews[$gameId] ?? [];
            $sgameCategories = $allGameCategories[$gameId] ?? [];
        ?>
        <div class="game-slide">
            <a href="/PenaconyExchange/game_detail/index.php?gameId=<?= $gameId ?>" class="game-main-link">
                <div class="game-main" data-gameid="<?= $gameId ?>">
                    <div class="left-side">
                    <img class="main-image" src="<?= htmlspecialchars($sgamePreviews['image'][0]['url'])?>" 
                            alt="<?= htmlspecialchars($sgameDetails['gameTitle']) ?> Main Image">
                    </div>

                    <div class="right-side">
                        <h2><?= htmlspecialchars($sgameDetails['gameTitle']) ?></h2>
                        <div class="preview-thumbs">
                            <?php if (!empty($sgamePreviews['image'])): ?>
                                <?php 
                                $previewSubset = array_slice($sgamePreviews['image'], 1, 4); 
                                foreach ($previewSubset as $index => $img): 
                                ?>
                                    <img 
                                        src="<?= htmlspecialchars($img['url'] ?? $sgameDetails['mainPicture']) ?>" 
                                        alt="Preview <?= $index + 1?>" 
                                        class="preview-thumb">
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                        <h3>Now Available</h3>
                        <div class="categories">
                            <?php foreach ($sgameCategories['categories'] as $cat): ?>
                            <a href="/PenaconyExchange/category/index.php?categoryId=<?= htmlspecialchars($cat['categoryId']) ?>" class="game-main-link">
                                <span><?= htmlspecialchars($cat['categoryName']) ?></span>
                            </a>
                            <?php endforeach; ?>
                        </div>
                        <div class="game-description">
                            <?= nl2br(htmlspecialchars($sgameDetails['gameDesc'])) ?>
                        </div>
                        <div class="game-price">
                            <h6>RM<?= htmlspecialchars($sgameDetails['price']) ?></h6>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="/PenaconyExchange/includes/gameDisplaySlider.js"></script>