<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION["user"])) {
        header("Location: /PenaconyExchange/authentication/");
        exit;
    }

    // Database connection
    require "../db/db.php";

    $user = $_SESSION["user"];
    $userId = $user["userId"];
    $username = $user["username"];
    $profilePicture = $user["profilePicture"];

    // Initialize added games array
    $addedGames = [];

    // Check if we have added games from a previous request
    if (isset($_SESSION['added_to_cart_games']) && !empty($_SESSION['added_to_cart_games'])) {
        $addedGames = $_SESSION['added_to_cart_games'];
        unset($_SESSION['added_to_cart_games']);
    }

    // Fetch wishlist
    function retrieveWishlist($conn, $userId) {
        $query = "
            SELECT g.gameId, g.gameTitle, g.gameDesc, g.mainPicture, g.price, g.releaseDate
            FROM Wishlist w
            INNER JOIN Game g ON w.gameId = g.gameId
            WHERE w.userId = ?
        ";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);
        return mysqli_stmt_get_result($stmt);
    }

    $result = retrieveWishlist($conn, $userId);

    // Store items
    $wishlistItems = [];
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $wishlistItems[] = $row;
        }
    }

    // Sorting
    $sortBy = isset($_GET['sort']) ? $_GET['sort'] : 'title';
    if ($sortBy === 'date') {
        usort($wishlistItems, function($a, $b) {
            return strtotime($a['releaseDate']) - strtotime($b['releaseDate']);
        });
    } else {
        usort($wishlistItems, function($a, $b) {
            return strcmp($a['gameTitle'], $b['gameTitle']);
        });
    }

    // Add to cart
    if (isset($_POST['add_to_cart']) && isset($_POST['selected_games'])) {
        $selectedGames = $_POST['selected_games'];
        $addedGames = [];

        foreach ($selectedGames as $gameId) {
            // Insert into Cart
            $addToCartQuery = "INSERT INTO Cart (userId, gameId) VALUES (?, ?) 
                            ON DUPLICATE KEY UPDATE gameId = gameId";
            $stmt = mysqli_prepare($conn, $addToCartQuery);
            mysqli_stmt_bind_param($stmt, "ii", $userId, $gameId);
            mysqli_stmt_execute($stmt);

            // Remove from Wishlist
            $removeFromWishlistQuery = "DELETE FROM Wishlist WHERE userId = ? AND gameId = ?";
            $stmt = mysqli_prepare($conn, $removeFromWishlistQuery);
            mysqli_stmt_bind_param($stmt, "ii", $userId, $gameId);
            mysqli_stmt_execute($stmt);
            
            // Get game details for popup
            $gameQuery = "SELECT gameId, gameTitle, mainPicture, price, releaseDate FROM Game WHERE gameId = ?";
            $stmt = mysqli_prepare($conn, $gameQuery);
            mysqli_stmt_bind_param($stmt, "i", $gameId);
            mysqli_stmt_execute($stmt);
            $gameResult = mysqli_stmt_get_result($stmt);
            
            if ($gameRow = mysqli_fetch_assoc($gameResult)) {
                $addedGames[] = $gameRow;
            }
        }

        // Store added games in session for display after redirect
        $_SESSION['added_to_cart_games'] = $addedGames;
        
        // Redirect to prevent form resubmission
        header("Location: " . $_SERVER['PHP_SELF'] . "?sort=" . $sortBy);
        exit();
    }

    // Remove from wishlist
    if (isset($_POST['remove_from_wishlist']) && isset($_POST['game_id'])) {
        $gameId = $_POST['game_id'];
        $removeQuery = "DELETE FROM Wishlist WHERE userId = ? AND gameId = ?";
        $stmt = mysqli_prepare($conn, $removeQuery);
        mysqli_stmt_bind_param($stmt, "ii", $userId, $gameId);
        mysqli_stmt_execute($stmt);

        header("Location: " . $_SERVER['PHP_SELF'] . "?sort=" . $sortBy);
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <title>Wishlist</title>
        <link rel="stylesheet" href="/PenaconyExchange/common_style.css"/>
        <link rel="stylesheet" href="/PenaconyExchange/wishlist/styles.css"/>
        <link rel="stylesheet" href="/PenaconyExchange/includes/popup.css"/>
        <link rel="icon" href="/PenaconyExchange/assets/images/harmony.png">
    </head>

    <body>
        <?php include("../includes/header.php"); ?>

        <div class="pageWrapper">
            <div class="pageContent" style = "margin: 10px 20px 0 20px">
                <?php include '../includes/popUpMessage.php'; ?>

                <div class="textWithBtn">
                    <h1><?php echo htmlspecialchars($username); ?>'S WISHLIST</h1>
                    <a href="/PenaconyExchange/cart/">
                        <button>Cart</button>
                    </a>
                </div>

                <div class="wishlist-header">
                    <div class="search-container">
                        <input type="text" class="search-bar" placeholder="Search by name" id="searchInput">
                    </div>

                    <div class="sort-options">
                        <span>Sort by:</span>
                        <select class="sort-select" id="sortSelect" onchange="window.location.href='?sort='+this.value">
                            <option value="title" <?php echo $sortBy === 'title' ? 'selected' : ''; ?>>Alphabetical</option>
                            <option value="date" <?php echo $sortBy === 'date' ? 'selected' : ''; ?>>Released Date</option>
                        </select>
                    </div>
                </div>

                <?php if (count($wishlistItems) > 0): ?>
                <form method="post">
                    <div class="select-all-container">
                        <input type="checkbox" id="selectAll">
                        <label for="selectAll">Select All</label>
                    </div>

                    <div class="wishlist-container">
                    <?php foreach ($wishlistItems as $game): ?>
                        <div class="wishlist-item">
                            <input type="checkbox"
                                class="game-checkbox"
                                name="selected_games[]"
                                value="<?php echo $game['gameId']; ?>"
                                form="addCartForm">

                            <div class="game-image">
                                <img class="wishlist-item-image"
                                    src="<?php echo htmlspecialchars($game['mainPicture']); ?>"
                                    alt="<?php echo htmlspecialchars($game['gameTitle']); ?> thumbnail">
                            </div>

                            <div class="game-details">
                                <h2 class="game-title"><?php echo htmlspecialchars($game['gameTitle']); ?></h2>
                                <div class="game-info">
                                    <div class="info-item">
                                        <span class="info-label">RELEASE DATE:</span>
                                        <span class="info-value"><?php echo isset($game['releaseDate']) ? htmlspecialchars($game['releaseDate']) : 'N/A'; ?></span>
                                    </div>
                                </div>
                                <div class="price-section">
                                    <span class="game-price">RM<?php echo isset($game['price']) ? number_format((float)$game['price'], 2) : '0.00'; ?></span>
                                </div>

                                <div class="wishlist-actions">
                                    <span class="added-date">Added on <?php echo date('d/m/Y'); ?></span>
                                    <form method="post" action="" style="display:inline;">
                                        <input type="hidden" name="game_id" value="<?php echo $game['gameId']; ?>">
                                        <input type="hidden" name="remove_from_wishlist" value="1">
                                        <button type="submit" class="remove-btn">remove</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    </div>
                </form>

                <form id="addCartForm" method="post" action="">
                    <div class="selection-actions">
                        <button type="submit" name="add_to_cart" class="add-to-cart-btn">Add Selected to Cart</button>
                    </div>
                </form>

                <?php else: ?>
                    <div class="empty darkContainer">
                        <h2>Your wishlist is empty</h2>
                        <p>Add some games to your wishlist to see them here</p>
                        <a href="/PenaconyExchange/">
                            <button>Browse games now</button>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php include("../includes/footer.php"); ?>

        <script src="/PenaconyExchange/includes/popup.js"></script>
        <script src="/PenaconyExchange/wishlist/wishlist.js"></script>

        <?php if (!empty($addedGames)): ?>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const addedGames = <?php echo json_encode($addedGames); ?>;
                showPopupMessage(addedGames, {
                title: "Added to your cart!",
                label: "View My Cart",
                url: "/PenaconyExchange/cart/"
                });
            });
        </script>
        <?php endif; ?>
    </body>
</html>