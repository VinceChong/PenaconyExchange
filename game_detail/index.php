<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION["user"])) {
        header("Location: /PenaconyExchange/authentication/");
        exit;
    }

    include "../db/db.php";
    include "../db/retrieveGameDetail.php";

    $gameId = $_GET['gameId'] ?? 0;
    $gameDetails = retrieveGameDetails($conn, $gameId);
    $gamePreviews = retrieveGamePreviews($conn, $gameId);
    $gameCategories = retrieveGameCategories($conn, $gameId);
    $gameRequirements = retrieveSystemRequirements($conn, $gameId);

    if (!$gameDetails) {
        die("Game not found.");
    }

    $user = $_SESSION["user"];
    $userId = $user["userId"];

    $stmt = $conn->prepare("SELECT gameId FROM cart WHERE userId=?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $userCart = $result->fetch_all(MYSQLI_ASSOC);
    $userCart = array_column($userCart, 'gameId');

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['wishlistBtn'])) {
        $postGameId = intval($_POST['gameId']);
        $stmt = $conn->prepare("SELECT * FROM wishlist WHERE userId = ? AND gameId = ?");
        $stmt->bind_param("ii", $userId, $postGameId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
 
            $stmt = $conn->prepare("DELETE FROM wishlist WHERE userId = ? AND gameId = ?");
            $stmt->bind_param("ii", $userId, $postGameId);
            $stmt->execute();
        } else {
  
            $stmt = $conn->prepare("INSERT INTO wishlist (userId, gameId) VALUES (?, ?)");
            $stmt->bind_param("ii", $userId, $postGameId);
            $stmt->execute();
        }

        header("Location: " . $_SERVER['REQUEST_URI']);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cartBtn'])) {
        $postGameId = intval($_POST['gameId']);

        $stmt = $conn->prepare("SELECT 1 FROM cart WHERE userId = ? AND gameId = ?");
        $stmt->bind_param("ii", $userId, $postGameId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // remove from cart
            $stmt = $conn->prepare("DELETE FROM cart WHERE userId = ? AND gameId = ?");
            $stmt->bind_param("ii", $userId, $postGameId);
            $stmt->execute();

            // optional: show a different popup for removal
            $_SESSION['cart_popup'] = ['action' => 'removed', 'ids' => [$postGameId]];
        } else {
            // add to cart
            $stmt = $conn->prepare("INSERT INTO cart (userId, gameId) VALUES (?, ?)");
            $stmt->bind_param("ii", $userId, $postGameId);
            $stmt->execute();

            $_SESSION['cart_popup'] = ['action' => 'added', 'ids' => [$postGameId]];
        }

        header("Location: " . $_SERVER['REQUEST_URI']);
        exit;
    }

    $selectedGames = [];
    $popupAction   = null;

    if (!empty($_SESSION['cart_popup']['ids'])) {
        $popupAction = $_SESSION['cart_popup']['action'] ?? 'added';
        $ids = array_map('intval', (array)$_SESSION['cart_popup']['ids']);
        $in  = implode(',', $ids);

        $sql = "SELECT * FROM Game WHERE gameId IN ($in)";
        if ($res = $conn->query($sql)) {
            while ($row = $res->fetch_assoc()) {
                $selectedGames[] = $row;
            }
            $res->free();
        }
        // one-shot flash
        unset($_SESSION['cart_popup']);
    }

    $result = $conn->query("SELECT gameId FROM wishlist WHERE userId = $userId");
    $userWishlist = array_column($result->fetch_all(MYSQLI_ASSOC), 'gameId');

    $result = $conn->query("SELECT gameId FROM cart WHERE userId = $userId");
    $userCart = array_column($result->fetch_all(MYSQLI_ASSOC), 'gameId');

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <title><?= htmlspecialchars($gameDetails['gameTitle']) ?> - Game Details</title>
        <link rel="stylesheet" href="/PenaconyExchange/common_style.css"/>
        <link rel="stylesheet" href="/PenaconyExchange/common_style_game.css"/>
        <link rel="stylesheet" href="/PenaconyExchange/game_detail/styles.css"/>
        <link rel="stylesheet" href="/PenaconyExchange/includes/popup.css"/>
        <link rel="icon" href="/PenaconyExchange/assets/images/harmony.png">
    </head>
    <body style="background: linear-gradient(rgba(9,12,17,0.9), rgba(3,12,22,0.8)),
            url('<?= htmlspecialchars($gamePreviews['image'][0]['url'] ?? $gameDetails['mainPicture']) ?>') no-repeat center center / cover;">

        <?php include("../includes/header.php"); ?>

        <div class="pageWrapper">
            <div class="pageContent">
                <?php include("../includes/popUpMessage.php"); ?>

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
                            <h3 class="price-badge">RM<?= htmlspecialchars($gameDetails['price']) ?></h3>
                        </div>

                        <div class="action-buttons">
                            <div class="wishlist-wrapper">
                                <!-- Wishlist main button group -->
                                <div class="wishlist-btn-group">
                                    <form method="post" class="wishlist-form">
                                        <input type="hidden" name="gameId" value="<?= $gameDetails['gameId']; ?>">
                                        <button 
                                            type="<?= in_array($gameDetails['gameId'], $userWishlist) ? 'button' : 'submit' ?>" 
                                            name="wishlistBtn" 
                                            class="wishlistBtn <?= in_array($gameDetails['gameId'], $userWishlist) ? 'active-state' : '' ?>">
                                            <?= in_array($gameDetails['gameId'], $userWishlist) ? 'On Wishlist' : 'Add to Wishlist'; ?>
                                        </button>
                                    </form>

                                    <?php if (in_array($gameDetails['gameId'], $userWishlist)): ?>

                                    <button type="button" class="wishlist-dropdown-toggle"></button>

                                    <div class="wishlist-dropdown">
                                        <a href="/PenaconyExchange/wishlist/" class="wishlist-item">Manage your wishlist</a>
                                        <form method="post" class="wishlist-remove-form">
                                            <input type="hidden" name="gameId" value="<?= $gameDetails['gameId']; ?>">
                                            <button type="submit" name="wishlistBtn" class="wishlist-item remove">
                                                Remove from your wishlist
                                            </button>
                                        </form>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <form method="post" class="cart-form" style="display:inline-block;">
                                <input type="hidden" name="gameId" value="<?= $gameDetails['gameId']; ?>">
                                <button type="submit" name="cartBtn" class="cartBtn">
                                    <?= in_array($gameDetails['gameId'], $userCart) ? 'In Cart' : 'Add to Cart'; ?>
                                </button>
                            </form>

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
                    
                    <div class="game-description">
                    <h2>System Requirements</h2>
                    </div>
                    <div class="tabs">
                        <h2 class="tab active">Windows</h2>
                    </div>

                    <div id="windows" class="reqs-content active">
                        <div class="reqs-box">
                            <h3>Minimum:</h3>
                            <ul>
                                <li>OS: <?= htmlspecialchars($gameRequirements['Minimum']['os'] ?? '') ?></li>
                                <li>Processor: <?= htmlspecialchars($gameRequirements['Minimum']['processor'] ?? '') ?></li>
                                <li>Memory: <?= htmlspecialchars($gameRequirements['Minimum']['memory'] ?? '') ?></li>
                                <li>Graphics: <?= htmlspecialchars($gameRequirements['Minimum']['graphics'] ?? '') ?></li>
                                <li>Storage: <?= htmlspecialchars($gameRequirements['Minimum']['storage'] ?? '') ?></li>
                                <li>Sound Card: <?= htmlspecialchars($gameRequirements['Minimum']['soundCard'] ?? '') ?></li>
                            </ul>
                        </div>
                        <div class="reqs-box">
                            <h3>Recommended:</h3>
                            <ul>
                                <li>OS: <?= htmlspecialchars($gameRequirements['Recommended']['os'] ?? '') ?></li>
                                <li>Processor: <?= htmlspecialchars($gameRequirements['Recommended']['processor'] ?? '') ?></li>
                                <li>Memory: <?= htmlspecialchars($gameRequirements['Recommended']['memory'] ?? '') ?></li>
                                <li>Graphics: <?= htmlspecialchars($gameRequirements['Recommended']['graphics'] ?? '') ?></li>
                                <li>Storage: <?= htmlspecialchars($gameRequirements['Recommended']['storage'] ?? '') ?></li>
                                <li>Sound Card: <?= htmlspecialchars($gameRequirements['Recommended']['soundCard'] ?? '') ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php include("../includes/footer.php"); ?>
        <script src="/PenaconyExchange/game_detail/game_detail.js"></script>
        <script src="/PenaconyExchange/includes/popup.js"></script>
        
        <?php if (!empty($selectedGames)): ?>
            <script>
                (function () {
                    const items = <?= json_encode($selectedGames, JSON_UNESCAPED_SLASHES) ?>;
                    const action = <?= json_encode($popupAction) ?>;

                    if (Array.isArray(items) && items.length && action === 'added') {
                        // Count currently in cart if you want it in the button label
                        const countInCart = <?= (int)count($userCart) ?>;

                        showPopupMessage(items, {
                            title: "Added to your cart!",
                            label: `View My Cart (${countInCart})`,
                            url: "/PenaconyExchange/cart/",
                            showContinue: true
                        });
                    }
                })();
            </script>
        <?php endif; ?>

    </body>
</html>