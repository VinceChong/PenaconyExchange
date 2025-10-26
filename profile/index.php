<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION["user"])) {
        header("Location: /PenaconyExchange/authentication/");
        exit;
    }

    // Get user data
    $user = $_SESSION["user"];
    $userId = $user["userId"];
    $username = $user["username"];
    $email = $user["email"];
    $profilePicture = $user["profilePicture"];

    if($profilePicture === "N/A" || empty($profilePicture)){
        $profilePicture = "/PenaconyExchange/db/assets/profile/default.jpg";
    }

    $msg    = $_SESSION['msg']    ?? '';
    $errMsg = $_SESSION['errMsg'] ?? '';
    unset($_SESSION['msg'], $_SESSION['errMsg']);
?>


<!DOCTYPE html>

<html lang = "en">
    <head>
        <meta charset="UTF-8"/>
        <meta name = "viewport" content = "width=device-width, initial-scale=1.0"/>
        <title> Profile </title>
        <link rel = "stylesheet" href = "/PenaconyExchange/common_style.css"/>
        <link rel = "stylesheet" href = "/PenaconyExchange/profile/styles.css"/>
        <link rel = "icon" href = "/PenaconyExchange/assets/images/harmony.png">
    </head>

    <body class = "profile">
        <?php include("../includes/header.php"); ?>

        <div class = "profile-wrap">

            <?php if ($errMsg): ?>
                <div class="error msg"><?= htmlspecialchars($errMsg) ?></div>
            <?php endif; ?>

            <?php if ($msg): ?>
                <div class="success msg"><?= htmlspecialchars($msg) ?></div>
            <?php endif; ?>

            <div id = "whiteContainer">
                <form action="updateProfilePicture.php" method="post" enctype="multipart/form-data">
                    <div class="profileCard">
                        <label for="profilePictureInput">
                            <img src="<?php echo $profilePicture; ?>" alt = "profile picture" class="profilePicture" id="profilePicturePreview">
                        </label>
                        <input type="file" name="profilePicture" id="profilePictureInput" accept="image/*" style="display:none;" onchange="previewImage(event)">
                        
                        <div class = "profileDesc">
                            <p id = "username"> <b>Username : </b> <span id="usernameValue"> <?php echo htmlspecialchars($username); ?> </span> </p>
                            <p id = "email"> <b>Email: </b> <span id="emailValue"> <?php echo htmlspecialchars($email); ?> </span> </p>
                        </div>
                    </div>
                </form>
                
                <div class="buttonGroup">
                    <button type="button" onclick="toggleSection('usernameForm')">Modify Username</button>
                    <button type="button" onclick="toggleSection('emailForm')">Modify Email</button>
                    <button type="button" onclick="toggleSection('passwordForm')">Modify Password</button>
                </div>

                <form action="logout.php" method="post">
                    <button type="submit" id = "logoutBtn">Logout</button>
                </form>
            </div>

            <!-- Username form -->
            <div class="formContainer hidden" id="usernameForm">
                <div class="modal-overlay hidden" id="usernameModalOverlay">
                    <div class="modal-box">
                    <form id="form_username" action="updateUsername.php" method="post">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?? ''; ?>">
                        <h3>Change Username</h3>

                        <label for="usernameInput">New Username</label>
                        <input type="text" id="usernameInput" name="username" placeholder="Enter new username">
                        <div id="usernameErr" class="err"></div>

                        <input type="button" value="Update Username" onclick="validateUsernameForm()">
                    </form>
                    </div>
                </div>
            </div>

            <!-- Email form -->
                <div class="formContainer hidden" id="emailForm">
                <div class="modal-overlay hidden" id="emailModalOverlay">
                    <div class="modal-box">
                    <form id="form_email" action="updateEmail.php" method="post">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?? ''; ?>">
                        <h3>Change Email</h3>

                        <label for="emailInput">New Email</label>
                        <input type="email" id="emailInput" name="email" placeholder="Enter new email">
                        <div id="emailErr" class="err"></div>

                        <input type="button" value="Update Email" onclick="validateEmailForm()">
                    </form>
                    </div>
                </div>
            </div>

            <!-- Password form -->
            <div class="formContainer hidden" id="passwordForm">
                <div class="modal-overlay hidden" id="passwordModalOverlay">
                    <div class="modal-box">
                    <form id="form_password" action="updatePassword.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?? ''; ?>">
                        <h3>Change Password</h3>

                        <label for="currentPassword">Current Password</label>
                        <input type="password" id="currentPassword" name="currentPassword">
                        <div id="currentPasswordErr" class="err"></div>

                        <label for="newPassword">New Password</label>
                        <input type="password" id="newPassword" name="newPassword">
                        <div id="newPasswordErr" class="err"></div>

                        <label for="confirmNewPassword">Confirm New Password</label>
                        <input type="password" id="confirmNewPassword" name="confirmNewPassword">
                        <div id="confirmNewPasswordErr" class="err"></div>

                        <input type="button" value="Update Password" onclick="validatePasswordForm()">
                    </form>
                    </div>
                </div>
            </div>
        </div>
        
        <?php include("../includes/footer.php"); ?>
        <script src = "/PenaconyExchange/profile/profile.js"></script>
    </body>
</html>