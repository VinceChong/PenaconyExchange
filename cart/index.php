<?php
  if (session_status() === PHP_SESSION_NONE) {
      session_start();
  }

  if (!isset($_SESSION["user"])) {
      header("Location: /PenaconyExchange/authentication/");
      exit;
  }

  require "../db/db.php";

  $user   = $_SESSION["user"];
  $userId = $user["userId"];
  $username = $user["username"];
  $profilePicture = $user["profilePicture"];

  if ($profilePicture === "N/A" || empty($profilePicture)) {
      $profilePicture = "/PenaconyExchange/db/assets/profile/default.jpg";
  }

  /** Fetch cart games */
  function retrieveCartGames(mysqli $conn, int $userId): array {
      $sql = "
          SELECT DISTINCT g.gameId, g.gameTitle, g.gameDesc, g.mainPicture, g.price, g.releaseDate
          FROM Cart c
          INNER JOIN Game g ON c.gameId = g.gameId
          WHERE c.userId = ?
          ORDER BY g.gameTitle ASC
      ";
      $stmt = mysqli_prepare($conn, $sql);
      mysqli_stmt_bind_param($stmt, "i", $userId);
      mysqli_stmt_execute($stmt);
      $res = mysqli_stmt_get_result($stmt);

      $games = [];
      while ($row = mysqli_fetch_assoc($res)) {
          $row['price'] = isset($row['price']) && is_numeric($row['price'])
              ? number_format((float)$row['price'], 2)
              : "0.00";
          $games[] = $row;
      }
      mysqli_stmt_close($stmt);
      return $games;
  }

  /** Remove one item */
  if (isset($_POST['remove_game'])) {
      $gameId = (int)$_POST['remove_game'];
      $stmt = mysqli_prepare($conn, "DELETE FROM Cart WHERE userId = ? AND gameId = ?");
      mysqli_stmt_bind_param($stmt, "ii", $userId, $gameId);
      mysqli_stmt_execute($stmt);
      mysqli_stmt_close($stmt);
      header("Location: " . $_SERVER['PHP_SELF']);
      exit;
  }

  $cartGames = retrieveCartGames($conn, $userId);

  /** Capture selected games when user clicks Continue to payment */
  $selectedGames = [];
  if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selected_games'])) {
      $ids = array_map("intval", $_POST['selected_games']);
      if (!empty($ids)) {
          $in  = str_repeat('?,', count($ids) - 1) . '?';
          $sql = "SELECT gameId, gameTitle, mainPicture, price, releaseDate 
                  FROM Game WHERE gameId IN ($in)";
          $stmt = mysqli_prepare($conn, $sql);
          $types = str_repeat('i', count($ids));
          mysqli_stmt_bind_param($stmt, $types, ...$ids);
          mysqli_stmt_execute($stmt);
          $res = mysqli_stmt_get_result($stmt);

          while ($row = mysqli_fetch_assoc($res)) {
              $row['price'] = isset($row['price']) && is_numeric($row['price'])
                  ? number_format((float)$row['price'], 2)
                  : "0.00";
              $selectedGames[] = $row;
          }
          mysqli_stmt_close($stmt);

          $_SESSION['checkout_games'] = $selectedGames;
      }
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Cart</title>
    <link rel="stylesheet" href="/PenaconyExchange/common_style.css"/>
    <link rel="stylesheet" href="/PenaconyExchange/cart/styles.css"/>
    <link rel="stylesheet" href="/PenaconyExchange/includes/popup.css"/>
    <link rel="icon" href="/PenaconyExchange/assets/images/harmony.png">
  </head>

  <body>
    <?php include("../includes/header.php"); ?>
    <?php include("../includes/popUpMessage.php"); ?>

    <div class="pageWrapper">
      <div class="pageContent" style = "margin: 10px 20px 0 20px">

        <div class="textWithBtn">
          <h1><?= htmlspecialchars($username) ?>'S CART</h1>
          <a href="/PenaconyExchange/wishlist/"><button>Wishlist</button></a>
        </div>

        <div class="darkContainer">
          <?php if (count($cartGames) > 0): ?>
            <div class="cart-header">
              <div class="select-all-container">
                <input type="checkbox" id="selectAll">
                <label for="selectAll">Select All</label>
              </div>
            </div>

            <form id="cartForm" method="POST" action="">
              <?php foreach ($cartGames as $game): ?>
                <div class="cart-item">
                  <input type="checkbox" class="game-checkbox" 
                        name="selected_games[]" 
                        value="<?= (int)$game['gameId'] ?>" checked>
                  <img class="cart-item-image" 
                      src="<?= htmlspecialchars($game['mainPicture']) ?>" 
                      alt="<?= htmlspecialchars($game['gameTitle']) ?> thumbnail">
                  <div class="cart-item-details">
                    <div class="cart-item-title"><?= htmlspecialchars($game['gameTitle']) ?></div>
                    <div class="cart-item-price">RM<?= $game['price'] ?></div>
                  </div>
                  <button type="submit" class="remove-btn"
                    name="remove_game"
                    value="<?= (int)$game['gameId'] ?>"
                    formaction="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>"
                    formmethod="POST">Remove</button>
                </div>
              <?php endforeach; ?>
            </form>

          <?php else: ?>
            <div class="empty">
              <h2>Your cart is empty</h2>
              <p>Add some games to your cart to see them here</p>
              <a href="/PenaconyExchange/"><button>Browse games now</button></a>
            </div>
          <?php endif; ?>
        </div>

        <?php if (count($cartGames) > 0): ?>
          <div class="estimated-total">
            <h3>Estimated Total:</h3>
            <div class="total-amount" id="total-amount">RM0.00</div>
            <p>*Sales tax will be calculated during checkout where applicable</p>
            <button type="submit" form="cartForm">Continue to payment</button>
          </div>
        <?php endif; ?>

      </div>
    </div>

    <?php include("../includes/footer.php"); ?>
    <script src="cart.js"></script>
    <script src="/PenaconyExchange/includes/popup.js"></script>

    <?php if (!empty($selectedGames)): ?>
    <script>
      document.addEventListener("DOMContentLoaded", function() {
        const checkoutGames = <?php echo json_encode($selectedGames); ?>;
        showPopupMessage(checkoutGames, {
          title: "Added to your checkout!",
          label: "View My Checkout(s)",
          url: "/PenaconyExchange/payment/",
          showContinue: true
        });
      });
    </script>
    <?php endif; ?>
  </body>
</html>
