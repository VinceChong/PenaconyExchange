<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION["user"])) {
        header("Location: /PenaconyExchange/authentication/");
        exit;
    }

    require "../db/db.php";
    require "../db/retrieveGameDetail.php";

    $gameId = $_GET['gameId'] ?? 0;
    $gameDetails = retrieveGameDetails($conn, $gameId);
    $gamePreviews = retrieveGamePreviews($conn, $gameId);
    $gameCategories = retrieveGameCategories($conn, $gameId);

    if (!$gameDetails) {
        die("Game not found.");
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST"){
        $gameId = isset($_POST['gameId']) ? (int)$_POST['gameId'] : 0;
        $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
        $commentDesc = isset($_POST['commentDesc']) ? trim($_POST['commentDesc']) : '';
        $userId = $_SESSION['user']['userId'] ?? 0; // or null if you allow anonymous

        if ($gameId <= 0 || $rating < 1 || $rating > 5 || $commentDesc === '') {
            http_response_code(400);
            exit('Invalid review');
        }

        $sql = "INSERT INTO comment (userId, gameId, rating, message) VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) {
            http_response_code(500);
            exit('Prepare failed: ' . mysqli_connect_error());
        }
        mysqli_stmt_bind_param($stmt, "iiis", $userId, $gameId, $rating, $commentDesc);

        if (!mysqli_stmt_execute($stmt)) {
            http_response_code(500);
            exit('Execute failed: ' . mysqli_stmt_error($stmt));
        }
        
        mysqli_stmt_close($stmt);

        // redirect back to the game page
        header('Location: /PenaconyExchange/purchased_game/index.php?gameId=' . urlencode($gameId) . '&review=success');
        exit;
    }
?>

<!DOCTYPE html>

<html lang = "en">
    <head>
        <meta charset="UTF-8"/>
        <meta name = "viewport" content = "width=device-width, initial-scale=1.0"/>
        <title> <?= htmlspecialchars($gameDetails['gameTitle']) ?> </title>
        <link rel = "stylesheet" href = "/PenaconyExchange/common_style.css"/>
        <link rel = "stylesheet" href="/PenaconyExchange/common_style_game.css"/>
        <link rel = "stylesheet" href = "/PenaconyExchange/purchased_game/styles.css"/>
        <link rel = "icon" href = "/PenaconyExchange/assets/images/harmony.png">
    </head>

    <body style="background: linear-gradient(rgba(9,12,17,0.9), rgba(3,12,22,0.8)),
            url('<?= htmlspecialchars($gamePreviews['image'][0]['url'] ?? $gameDetails['mainPicture']) ?>') no-repeat center center / cover;">
        
        <?php include("../includes/header.php"); ?>

        <div class="pageWrapper">
            <div class="pageContent">
                <div class="sub-nav">
                    <?php include("../includes/subHeader.php"); ?>
                </div>

                <h1 class = "gameTitle"><?= htmlspecialchars($gameDetails['gameTitle']) ?></h1>

                <div class="game-main">
                    <div class="left-side">
                        <div class="video-player" id="main-preview">
                            <?php if (!empty($gamePreviews['video'])): 
                                $first = $gamePreviews['video'][0];
                                if (!empty($first['isYouTube'])): ?>
                                    <iframe width="100%" height="100%" 
                                        src="<?= htmlspecialchars($first['embedUrl']) ?>" 
                                        title="YouTube video player" frameborder="0" 
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        allowfullscreen></iframe>
                                <?php else: ?>
                                    <video controls id="mainVideo" class="active">
                                        <source src="<?= htmlspecialchars($first['url']) ?>" type="video/mp4">
                                        Your browser does not support video playback.
                                    </video>
                                    <img id="mainImage" src="<?= htmlspecialchars($first['thumbnail'] ?? $gameDetails['mainPicture']) ?>" class="hidden" alt="Main Preview">
                                <?php endif; ?>
                            <?php elseif (!empty($gamePreviews['image'])): ?>
                                <img id="mainImage" src="<?= htmlspecialchars($gamePreviews['image'][0]['url']) ?>" alt="Main Preview" class="active">
                                <video controls id="mainVideo" class="hidden"><source></video>
                            <?php else: ?>
                                <img id="mainImage" src="<?= htmlspecialchars($gameDetails['mainPicture']) ?>" alt="Main Preview" class="active">
                                <video controls id="mainVideo" class="hidden"><source></video>
                            <?php endif; ?>
                        </div>

                        <div class="preview-thumbs">
                            <?php
                            foreach ($gamePreviews['video'] as $vid) {
                                $thumb = $vid['thumbnail'] ?? $gameDetails['mainPicture'];
                                $dataSrc = !empty($vid['isYouTube']) ? ($vid['embedUrl'] ?? '') : ($vid['url'] ?? '');
                                $isYt = !empty($vid['isYouTube']) ? '1' : '0';
                                echo '<img class="thumb" data-type="video" data-yt="'.$isYt.'" data-src="'.htmlspecialchars($dataSrc).'" src="'.htmlspecialchars($thumb).'" alt="Video Preview">';
                            }
                            foreach ($gamePreviews['image'] as $img) {
                                echo '<img class="thumb" data-type="image" data-src="'.htmlspecialchars($img['url']).'" src="'.htmlspecialchars($img['url']).'" alt="Image Preview">';
                            }
                            ?>
                        </div>
                    </div>

                    <div class="right-side">
                        <div class="game-thumbnail">
                            <img id="mainImage" src="<?= htmlspecialchars($gamePreviews['image'][0]['url'] ?? $gameDetails['mainPicture']) ?>" alt="Main Preview" class="active">
                        </div>

                        <div class="categories">
                            <?php foreach ($gameCategories['categories'] as $cat): ?>
                                <a href="/PenaconyExchange/category/index.php?categoryId=<?= htmlspecialchars($cat['categoryId']) ?>" class="game-main-link">
                                    <span><?= htmlspecialchars($cat['categoryName']) ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>

                        <div class="game-description"><?= nl2br(htmlspecialchars($gameDetails['gameDesc'])) ?></div>

                        <div class="game-description">
                            <p><span class="attribute">Release Date: </span><?= htmlspecialchars($gameDetails['releaseDate']) ?></p>
                            <p><span class="attribute">Publisher: </span>
                                <a class="publisher" href="/PenaconyExchange/publisher/index.php?publisherId=<?= urlencode($gameDetails['publisherId']) ?>">
                                    <?= htmlspecialchars($gameDetails['publisherName']) ?>
                                </a>
                            </p>
                        </div>

                        <div class="action-buttons">
                            <button class="installBtn" onclick="installGame('<?php echo htmlspecialchars($gameDetails['gameTitle']); ?>')"> Install </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class ="game-detail">
                <div class="game-info">
            
                    <div class="game-description">
                        <h2>About This Game</h2>
                        <p><?= nl2br(htmlspecialchars($gameDetails['gameDesc'])) ?></p>
                    </div>
                    
                    <form class="comment" method="post">
                        <input type="hidden" name="gameId" value="<?= htmlspecialchars($gameDetails['gameId'] ?? '') ?>">

                        <h3>Write a Comment for <?= htmlspecialchars($gameDetails['gameTitle'] ?? 'this game', ENT_QUOTES, 'UTF-8') ?></h3>


                        <!-- Stars (accessible radio buttons styled as stars) -->
                        <div class="star-rating" aria-label="Rating">
                            <!-- Note: row-reverse lets us use the sibling selector for hover/checked -->
                            <input type="radio" id="r5" name="rating" value="5"><label for="r5">★</label>
                            <input type="radio" id="r4" name="rating" value="4"><label for="r4">★</label>
                            <input type="radio" id="r3" name="rating" value="3"><label for="r3">★</label>
                            <input type="radio" id="r2" name="rating" value="2"><label for="r2">★</label>
                            <input type="radio" id="r1" name="rating" value="1"><label for="r1">★</label>
                        </div>

                        <textarea name="commentDesc" rows="5" placeholder="Share what you liked or disliked…" maxlength="2000"></textarea>

                        <div class="comment-actions">
                            <span aria-live="polite"></span>
                            <button type="submit">Post comment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <?php include("../includes/footer.php"); ?>
        <script src = "purchased_game.js"></script>
    </body>
</html>