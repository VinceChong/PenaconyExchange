<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION["user"])) {
        header("Location: /PenaconyExchange/authentication/");
        exit;
    }

        include "../db/db.php";
        include "../db/retrievePublisherDetail.php";

    $publisherId = intval($_GET['publisherId'] ?? 0);

    // Fetch publisher details
    $publisher = retrievePublisherDetails($conn, $publisherId);
    $games = retrieveGamesByPublisher($conn, $publisherId);
    $gamePreviews = getGamePreviewsByPublisher($conn, $publisherId);

    if (!$publisher) {
        die("Publisher not found.");
    }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <title><?= htmlspecialchars($publisher['publisherName']) ?> - Publisher</title>
        <link rel="stylesheet" href="/PenaconyExchange/common_style_game.css"/>
        <link rel="stylesheet" href="/PenaconyExchange/publisher/styles.css"/>
        <link rel="icon" href="/PenaconyExchange/assets/images/harmony.png">
    </head>
    <body class="publisher">
        <?php include("../includes/header.php"); ?>

        <div class="pageWrapper">
            <div class="pageContent">
                <div class="sub-nav">
                    <?php include("../includes/subHeader.php"); ?>
                </div>

                <div class="publisher-details">
                    <img src="<?= htmlspecialchars($publisher['logo']) ?>" alt="Publisher Logo">
                    <h1><?= htmlspecialchars($publisher['publisherName']) ?></h1>
                    <p><strong>Description:</strong></p>
                    <p><?= nl2br(htmlspecialchars($publisher['description'] ?? 'No description available.')) ?></p>
                </div>

                <div class="publisher-games">
                    <h1 class=""gamesby>Games by <span class="name"><?= htmlspecialchars($publisher['publisherName']) ?></span></h1>
                    <div class="game-list">
                    <?php if (!empty($games)): ?>
                        <?php foreach ($games as $game): ?>
                        <a class="game-card-link" href="/PenaconyExchange/game_detail/index.php?gameId=<?= $game['gameId'] ?>">
                            <div class="game-card">
            
                            <div class="game-left">
                                <img src="<?= htmlspecialchars($game['mainPicture']) ?>" 
                                    alt="<?= htmlspecialchars($game['gameTitle']) ?>">
                            </div>

                            <div class="game-right">
                                <h2 class="game-title"><?= htmlspecialchars($game['gameTitle']) ?></h2>

                                <?php if (!empty($gamePreviews[$game['gameId']]['image'])): ?>
                                <div class="game-thumbnails">
                                    <?php foreach ($gamePreviews[$game['gameId']]['image'] as $image): ?>
                                    <img src="<?= htmlspecialchars($image['url']) ?>" alt="Preview">
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>

                                <div class="game-description">
                                <?= nl2br(htmlspecialchars($game['gameDesc'] ?? '')) ?>
                                </div>

                                <div class="game-meta">
                                <p class="release-date">
                                    Release Date: <?= htmlspecialchars($game['releaseDate']) ?>
                                </p>
                                <span class="price-badge">
                                    RM<?= htmlspecialchars($game['price']) ?>
                                </span>
                                </div>
                            </div>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No games found for this publisher.</p>
                    <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <?php include("../includes/footer.php"); ?>

    </body>
</html>
