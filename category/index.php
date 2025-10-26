<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION["user"])) {
        header("Location: /PenaconyExchange/authentication/");
        exit;
    }

    include "../db/db.php";
    include "../db/retrieveCategoryGames.php";
    include "../db/retrieveGameDetail.php";

    $categoryId = intval($_GET['categoryId'] ?? 0);

    $category = retrieveCategoryDetails($conn, $categoryId);
    $games = retrieveGamesByCategory($conn, $categoryId);
    $gamePreviews = retrieveGamePreviewsByCategory($conn, $categoryId);

    if (!$category) {
        die("Category not found.");
    }

    $gameCount = count($games);
    $randomKeys = $gameCount > 3 ? array_rand($games, 3) : array_keys($games);
    $randomKeys = (array) $randomKeys;

    $allGameDetails = [];
    $allGamePreviews = [];
    $allGameCategories = [];

    foreach ($randomKeys as $key) {
        $gameId = $games[$key]['gameId'];
        $allGameDetails[$gameId] = retrieveGameDetails($conn, $gameId);
        $allGamePreviews[$gameId] = retrieveGamePreviews($conn, $gameId);
        $allGameCategories[$gameId] = retrieveGameCategories($conn, $gameId);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title><?= htmlspecialchars($category['categoryName']) ?> - Category Games</title>
    <link rel="stylesheet" href="/PenaconyExchange/common_style.css"/>
    <link rel="stylesheet" href="/PenaconyExchange/category/styles.css"/>
    <link rel="icon" href="/PenaconyExchange/assets/images/harmony.png">
</head>
<body class="category">
    <?php include("../includes/header.php"); ?>

    <div class="pageWrapper">
        <div class="pageContent">
            <div class="sub-nav">
                <?php include("../includes/subHeader.php"); ?>
            </div>
            <div class="category-games">
                <h1><?= htmlspecialchars($category['categoryName']) ?></h1>
 
                <div class="game-list">
                    <?php if (!empty($games)): ?>
                        <h2>Featured Games</h2>
                        <?php include("../includes/gameDisplaySlider.php"); ?>              
                        <h2><?= htmlspecialchars($category['categoryName']) ?> Game List</h2>

                        <?php foreach ($games as $game): ?>
                            <a class="game-card-link" href="/PenaconyExchange/game_detail/index.php?gameId=<?= $game['gameId'] ?>">
                                <div class="game-card">

                                    <div class="game-left">
                                        <img src="<?= htmlspecialchars($game['mainPicture']) ?>" 
                                            alt="<?= htmlspecialchars($game['gameTitle']) ?>">
                                    </div>

                                    <div class="game-middle">
                                        <h2 class="game-title"><?= htmlspecialchars($game['gameTitle']) ?></h2>

                                        <div class="game-description">
                                            <?= nl2br(htmlspecialchars($game['gameDesc'] ?? '')) ?>
                                        </div>
                                    </div>

                                    <div class="game-right">
                                        <span class="release-date">
                                            <?= htmlspecialchars($game['releaseDate']) ?>
                                        </span>
                                        <span class="price-badge">
                                            RM<?= htmlspecialchars($game['price']) ?>
                                        </span>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No games found for this category.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php include("../includes/footer.php"); ?>
</body>
</html>
