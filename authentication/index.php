<?php
    session_start();

    if (isset($_SESSION["user"])) {
        header("Location: /PenaconyExchange/");
        exit;
    }

    require "../db/db.php";

    $errMsg = '';
    $msg    = '';

    function login(mysqli $conn, string $email, string $password): array {
        $sql = "SELECT * FROM User WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $res  = mysqli_stmt_get_result($stmt);
        $user = $res ? mysqli_fetch_assoc($res) : null;
        mysqli_stmt_close($stmt);

        if (!$user) 
            return [false, "Account not found."];
        if (!password_verify($password, $user['password'])) 
            return [false, "Invalid password. Please try again."];

        // success
        unset($user['password']); //for safety
        $_SESSION['user'] = $user;
        return [true, "Login successful."];
    }

    function signup(mysqli $conn, string $username, string $email, string $password): array {
        $check = mysqli_prepare($conn, "SELECT 1 FROM User WHERE email = ?");
        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);
        $exists = mysqli_stmt_get_result($check);
        mysqli_stmt_close($check);
        if ($exists && mysqli_fetch_row($exists)) 
            return [false, "Email already registered."];

        $hash  = password_hash($password, PASSWORD_DEFAULT);
        $sql   = "INSERT INTO User (username, email, password) VALUES (?, ?, ?)";
        $stmt  = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sss", $username, $email, $hash);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            return [true, "Sign up successful! You can now log in."];
        } else {
            $e = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            return [false, "Error: $e"];
        }
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $action   = $_POST['submitType'] ?? ''; // "Login" or "SignUp"
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($action === 'Login') {
            [$ok, $m] = login($conn, $email, $password);
             if ($ok) {
                header("Location: /PenaconyExchange/index.php");
                exit;
            } else {
                $errMsg = $m; //render page with error
            }
        } elseif ($action === 'SignUp') {
            $username = trim($_POST['username'] ?? '');
            [$ok, $m] = signup($conn, $username, $email, $password);
            $ok ? $msg = $m : $errMsg = $m;
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <title>Authentication</title>
        <link rel="stylesheet" href="/PenaconyExchange/common_style.css"/>
        <link rel="stylesheet" href="/PenaconyExchange/authentication/styles.css"/>
        <link rel = "icon" href = "/PenaconyExchange/assets/images/harmony.png">
    </head>
    <body class="auth">
        
        <?php include("../includes/header.php"); ?>

        <div class="auth-wrap">

            <?php if($errMsg): ;?>
                <div class="error msg"> <?= htmlspecialchars($errMsg) ?> </div>
            <?php endif; ?>

            <?php if($msg): ;?>
                <div class="success msg"> <?= htmlspecialchars($msg) ?> </div>
            <?php endif; ?>

            <div class="auth-card">
                <div class="formCol">

                    <div class="tabs">
                        <button id="loginTab"  class="active" type="button">Login</button>
                        <button id="signUpTab" type="button">Sign Up</button>
                    </div>

                    <!-- Login -->
                    <form id="loginForm" class="form active" method="post" novalidate>
                        <input type="hidden" name="submitType" value="Login">

                        <div class="formGroup">
                            <label for="login-email">Email</label>
                            <input type="email" name="email" id="login-email" placeholder="Songshu@gmail.com">
                            <div class="err" data-err-for="email"></div>
                        </div>

                        <div class="formGroup">
                            <label for="login-password">Password</label>
                            <input type="password" name="password" id="login-password" placeholder="Password">
                            <div class="err" data-err-for="password"></div>
                        </div>

                        <input type = "button" value = "Login" onclick = "validateLoginForm()">
                    </form>

                    <!-- Sign Up -->
                    <form id="signUpForm" class="form" method="post" novalidate>
                        <input type="hidden" name="submitType" value="SignUp">

                        <div class="formGroup">
                            <label for="signup-username">Username</label>
                            <input type="text" name="username" id="signup-username" placeholder="Songshu">
                            <div class="err" data-err-for="username"></div>
                        </div>

                        <div class="formGroup">
                            <label for="signup-email">Email</label>
                            <input type="email" name="email" id="signup-email" placeholder="Songshu@gmail.com">
                            <div class="err" data-err-for="email"></div>
                        </div>

                        <div class="formGroup">
                            <label for="signup-password">Password</label>
                            <input type="password" name="password" id="signup-password" placeholder="Password">
                            <div class="err" data-err-for="password"></div>
                        </div>

                        <div class="formGroup">
                            <label for="signup-confirm">Confirm Password</label>
                            <input type="password" name="confirmPassword" id="signup-confirm" placeholder="Confirm Password">
                            <div class="err" data-err-for="confirmPassword"></div>
                        </div>

                        <input type = "button" value = "Sign Up" onclick = "validateSignUpForm()">
                    </form>

                </div>

                <div class="mediaCol">
                    <img class="img" src="/PenaconyExchange/assets/images/poster.png" alt="Poster">
                </div>

            </div>
        </div>

        <?php include("../includes/footer.php"); ?>
        <script src="/PenaconyExchange/authentication/validation.js"></script>
    </body>
</html>
