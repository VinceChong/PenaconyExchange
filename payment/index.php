<?php
  if (session_status() === PHP_SESSION_NONE) 
      session_start();

  if (!isset($_SESSION['user'])) {
      header("Location: /PenaconyExchange/authentication/");
      exit;
  }

  require "../db/db.php"; 
  $userId = $_SESSION['user']['userId'] ?? null;
  if (!$userId) { 
    header("Location: /PenaconyExchange/authentication/"); 
    exit; 
  }

  // Use the selected games saved from Cart
  $checkoutGames = $_SESSION['checkout_games'] ?? [];

  // If nothing is in checkout, redirect back
  if (empty($checkoutGames)) {
      header("Location: /PenaconyExchange/cart/");
      exit;
  }

  $items = [];
  $grandTotal = 0.00;
  foreach ($checkoutGames as $g) {
      $gid    = (int)$g['gameId'];
      $title  = $g['gameTitle'] ?? ('Game #'.$gid);
      $img    = $g['mainPicture'] ?? '/PenaconyExchange/assets/image/bg.png';
      $price  = isset($g['price']) ? (float)$g['price'] : 0.00;
      $items[$gid] = [
          'title' => $title,
          'img'   => $img,
          'price' => $price,
      ];
      $grandTotal += $price;
  }
  $gameIds = array_column($checkoutGames, 'gameId');

  // --- CSRF token ---
  if (empty($_SESSION['csrf'])) {
      $_SESSION['csrf'] = bin2hex(random_bytes(16));
  }

  // --- AJAX payment endpoint (same file) ---
  if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax']) && $_POST['ajax'] === '1') {
      header('Content-Type: application/json');

      // CSRF check
      if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
          echo json_encode(['success'=>false, 'message'=>'Invalid request token.']); exit;
      }

      // Validate incoming fields
      $paymentType = $_POST['paymentType'] ?? '';
      $payerName   = trim($_POST['payerName'] ?? '');

      if (!$gameIds) {
          echo json_encode(['success'=>false, 'message'=>'Your cart is empty.']); exit;
      }
      if ($paymentType === '') {
          echo json_encode(['success'=>false, 'message'=>'Please choose a payment method.']); exit;
      }
      if ($payerName === '') {
          echo json_encode(['success'=>false, 'message'=>'Please enter your name.']); exit;
      }

      // If card: validate basic fields
      if ($paymentType === 'card') {
          $cardNumber = preg_replace('/\s+/', '', $_POST['cardNumber'] ?? '');
          $exp = $_POST['cardExpiry'] ?? '';
          $cvc = $_POST['cardCvc'] ?? '';

          if (!preg_match('/^\d{13,19}$/', $cardNumber)) {
              echo json_encode(['success'=>false, 'message'=>'Invalid card number.']); exit;
          }
          if (!preg_match('/^(0[1-9]|1[0-2])\/\d{2}$/', $exp)) {
              echo json_encode(['success'=>false, 'message'=>'Invalid expiry (MM/YY).']); exit;
          }
          if (!preg_match('/^\d{3,4}$/', $cvc)) {
              echo json_encode(['success'=>false, 'message'=>'Invalid CVC.']); exit;
          }
      }

      // --- Begin atomic transaction ---
      mysqli_begin_transaction($conn);

      $insLib = mysqli_prepare($conn, "INSERT IGNORE INTO Library (userId, gameId) VALUES (?, ?)");
      $delCart = mysqli_prepare($conn, "DELETE FROM Cart WHERE userId = ? AND gameId = ?");
      $insTxn = mysqli_prepare($conn, "INSERT INTO UserTransaction (userId, gameId, totalAmount, paymentMethod, transactionDate) VALUES (?, ?, ?, ?, NOW())");

      if (!$insLib || !$delCart || !$insTxn) {
          mysqli_rollback($conn);
          echo json_encode(['success'=>false, 'message'=>'Payment error (prep). Try again.']);
          exit;
      }

      mysqli_stmt_bind_param($insLib, "ii", $userId, $gid);
      mysqli_stmt_bind_param($delCart, "ii", $userId, $gid);
      mysqli_stmt_bind_param($insTxn, "iids", $userId, $gid, $amount, $paymentType);

      foreach ($checkoutGames as $g) {
          $gid    = (int)$g['gameId'];
          $amount = isset($g['price']) ? (float)$g['price'] : 0.00;

          if (!mysqli_stmt_execute($insLib)) { mysqli_rollback($conn); echo json_encode(['success'=>false, 'message'=>'Failed to add to library.']); exit; }
          if (!mysqli_stmt_execute($delCart)) { mysqli_rollback($conn); echo json_encode(['success'=>false, 'message'=>'Failed to clear cart.']); exit; }
          if (!mysqli_stmt_execute($insTxn)) { mysqli_rollback($conn); echo json_encode(['success'=>false, 'message'=>'Failed to log transaction.']); exit; }
      }

      mysqli_stmt_close($insLib);
      mysqli_stmt_close($delCart);
      mysqli_stmt_close($insTxn);

      mysqli_commit($conn);

      unset($_SESSION['checkout_games']);

      echo json_encode(['success'=>true, 'message'=>'Payment successful! Your games were added to your library and the transaction has been recorded.']);
      exit;
  }
?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Payment</title>
    <link rel = "stylesheet" href = "/PenaconyExchange/payment/styles.css">
    <link rel="icon" href="/PenaconyExchange/assets/images/harmony.png">
  </head>
  <body>
    <div class="wrap">
      <h1>Checkout</h1>
      <div class="layout">
        <!-- Payment form -->
        <div class="card">
          <?php if (!$gameIds): ?>
            <p class="muted">No items to pay for. <a href="/PenaconyExchange/wishlist/">Go back</a>.</p>
          <?php else: ?>
            <form id="payForm" novalidate>
              <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
              <input type="hidden" name="ajax" value="1">

              <div class="field">
                <label>Payment Method:</label>
                <div class="payType">
                  <label><input type="radio" name="paymentType" value="card" checked> Card</label>
                  <label><input type="radio" name="paymentType" value="bank"> Online Banking</label>
                  <label><input type="radio" name="paymentType" value="ewallet"> E-Wallet</label>
                </div>
                <div id="paymentTypeErr" class="err"></div>
              </div>

              <div class="field">
                <label for="payerName">Buyer's Name:</label>
                <input id="payerName" name="payerName" type="text" placeholder="Full name on payment">
                <div id="payerNameErr" class="err"></div>
              </div>

              <div class="field">
              <div id="bankEwalletPassword" class="field hidden">
                <label for="paymentPassword">Payment Password:</label>
                <input id="paymentPassword" name="paymentPassword" type="password" placeholder="Up to 12 characters" required maxlength= "12">
                <div id="paymentPasswordErr" class="err"></div>
              </div>
          </div>

              <!-- Card-only fields -->
              <div id="cardFields">
                <div class="field">
                  <label for="cardNumber">Card Number:</label>
                  <input id="cardNumber" name="cardNumber" inputmode="numeric" autocomplete="cc-number"
                        placeholder="1234 5678 9012 3456" maxlength="19">
                  <div id="cardType" class="card-type-indicator"></div>
                  <div id="cardNumberErr" class="err"></div>
                </div>
                
                <div class="row">
                  <div class="field">
                    <label for="cardExpiry">Expiry (MM/YY):</label>
                    <input id="cardExpiry" name="cardExpiry" inputmode="numeric" placeholder="MM/YY" maxlength="5">
                    <div id="cardExpiryErr" class="err"></div> <!-- Fixed ID here -->
                  </div>
                  <div class="field">
                    <label for="cardCvc">CVC/4DBC:</label>
                    <input id="cardCvc" name="cardCvc" inputmode="numeric" placeholder="3 or 4 digits" maxlength="4">
                    <div id="cardCvcErr" class="err"></div>
                  </div>
                </div>
              </div>

              <div class="actions">
                <button type="button" class="btn" id="payBtn">Make Payment</button>
                <button type="button" class="btn outline" onclick="window.location.href='/PenaconyExchange/cart/'"> Back to Cart </button>
              </div>
            </form>
          <?php endif; ?>
        </div>

        <!-- Order summary -->
        <div class="card cartSummary">
          <h3>Review Item(s) (<?= count($gameIds) ?>)</h3>
          <?php if ($gameIds): ?>
            <div class="games">
              <?php foreach ($gameIds as $gid):
                $info  = $items[$gid] ?? null;
                $title = htmlspecialchars($info['title'] ?? ('Game #'.$gid));
                $img   = htmlspecialchars($info['img']   ?? '/PenaconyExchange/assets/images/bg.png');
                $price = isset($info['price']) ? number_format((float)$info['price'], 2) : '0.00';
              ?>
                <div class="game">
                  <img src="<?= $img ?>" alt="<?= $title ?>">
                  <div class="game-meta">
                    <div class="item-row">
                      <span class="game-title"><?= $title ?></span>
                    </div>
                    <span class="game-price">RM<?= $price ?></span>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>

            <div class="summary-total">
              <span>Total</span>
              <span class="total-amount">RM<?= number_format($grandTotal, 2) ?></span>
            </div>

            <div class="totals muted note">* Prices & tax (if any) shown at cart.</div>
          <?php else: ?>
            <p class="muted">No items.</p>
          <?php endif; ?>
        </div>


      <!-- Success view -->
      <div id="successView" class="card success hidden">
        <h2>Purchase Completed!</h2>
        <p>Your games have been added to your library.</p>
        <button type="button" class="btn outline" onclick="window.location.href='/PenaconyExchange/library/'"> Go to Library </button>
        <button type="button" class="btn outline" onclick="window.location.href='/PenaconyExchange/'"> Continue browsing </button>
      </div>
    </div>

    <!-- Spinner overlay -->
    <div id="overlay" class="overlay hidden">
      <div class="spinner"></div>
    </div>

    <script src = "/PenaconyExchange/payment/payment.js"></script>
  </body>
</html>
