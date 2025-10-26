<?php
    include "./db/db.php";
    include "./db/retrieveGameDetail.php";

    // Fetch all games
    $query = "SELECT gameId, gameTitle, mainPicture, price FROM Game ORDER BY gameTitle ASC";
    $result = mysqli_query($conn, $query);
    $games = [];
    $games = array_values($games); 

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $games[$row['gameId']] = $row;
        }
        mysqli_free_result($result);
    }

    $gameCount = count($games);
    $randomKeys = $gameCount > 5 ? array_rand($games, 5) : array_keys($games);
    $randomKeys = (array) $randomKeys;

    $allGameDetails = [];
    $allGamePreviews = [];
    $allGameCategories = [];

    foreach ($randomKeys as $gameId) {
        $allGameDetails[$gameId] = retrieveGameDetails($conn, $gameId);
        $allGamePreviews[$gameId] = retrieveGamePreviews($conn, $gameId);
        $allGameCategories[$gameId] = retrieveGameCategories($conn, $gameId);
    }

    foreach ($games as $game) {
        $gameId = $game['gameId'];

        $gameDetails = retrieveGameDetails($conn, $gameId);
        $gamePreviews = retrieveGamePreviews($conn, $gameId);
        $gameCategories = retrieveGameCategories($conn, $gameId);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Home</title>
    <link rel="stylesheet" href="/PenaconyExchange/common_style.css"/>
    <link rel="stylesheet" href="/PenaconyExchange/index.css"/>
    <link rel="icon" href="/PenaconyExchange/assets/images/harmony.png">
</head>
<body>
    <div class="pageWrapper">
        <?php include("./includes/header.php"); ?>
        <div class="pageContent">
            <div class="index">
                <?php include("./includes/subHeader.php"); ?>
            </div>

            <section class="main-banner">
                <a href="/PenaconyExchange/game_detail/index.php?gameId=4">
                    <img src="assets/images/mainBanner.png" alt="Penacony Exchange Main Banner">
                </a>
            </section>

            <section class="home-content">
                <h2>Featured & Recommended</h2>
                <?php include("./includes/gameDisplaySlider.php"); ?>                    

                <?php include("./includes/discount.php"); ?>
                
                <h2>Game List</h2>
                <div class="game-list" id="gameList">
                    <?php if (!empty($games)): ?>
                        <?php 
                            $counter = 0;
                            foreach ($games as $game): 
                            ?>
                                <a class="game-card-link game-card-item <?= $counter >= 5 ? 'hidden' : '' ?>"
                                href="/PenaconyExchange/game_detail/index.php?gameId=<?= $game['gameId'] ?>">
                                    <div class="game-card">
                                        <div class="game-left">
                                            <img src="<?= htmlspecialchars($game['mainPicture']) ?>" 
                                                alt="<?= htmlspecialchars($game['gameTitle']) ?>">
                                        </div>
                                        <div class="game-middle">
                                            <h2 class="game-title"><?= htmlspecialchars($game['gameTitle']) ?></h2>
                                        </div>
                                        <div class="game-right">
                                            <span class="price-badge">
                                                RM<?= htmlspecialchars($game['price']) ?>
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            <?php 
                                $counter++;
                                endforeach; 
                            ?>
                    <?php else: ?>
                        <p>No games found for this category.</p>
                    <?php endif; ?>
                
                    <?php if (count($games) > 5): ?>
                        <button id="showMoreBtn">Show More</button>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </div>

    <?php include("./includes/footer.php"); ?>
    <script src="./index.js"></script>
</body>
</html>
