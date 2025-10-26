<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION["user"])) {
        header("Location: /PenaconyExchange/authentication/");
        exit;
    }

    require "../db/db.php";

    $msg = '';
    $errMsg = '';

    $userId = $_SESSION["user"]["userId"];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $enquiryStr = trim($_POST['enquiry'] ?? '');

        $message = trim($_POST['subject'] ?? '');

        if ($enquiryStr === '' || $message === '') {
            $errMsg = "Please choose at least one enquiry type and write a message.";
        } else {
            $sql = "INSERT INTO ContactUs (userId, message, enquiry) VALUES (?, ?, ?)";
            if ($stmt = mysqli_prepare($conn, $sql)) {
                mysqli_stmt_bind_param($stmt, "iss", $userId, $message, $enquiryStr);
                if (mysqli_stmt_execute($stmt)) {
                    $msg = "Thanks! Your message has been sent.";
                } else {
                    $errMsg = "Failed to send your message. Please try again.";
                }
                mysqli_stmt_close($stmt);
            } else {
                $errMsg = "Temporary error. Please try again later.";
            }
        }
    }
?>

<!DOCTYPE html>

<html lang = "en">
    <head>
        <meta charset="UTF-8"/>
        <meta name = "viewport" content = "width=device-width, initial-scale=1.0"/>
        <title> Contact Us </title>
        <link rel = "stylesheet" href = "/PenaconyExchange/common_style.css"/>
        <link rel = "stylesheet" href = "/PenaconyExchange/contact_us/styles.css"/>
        <link rel = "icon" href = "/PenaconyExchange/assets/images/harmony.png">
    </head>

    <body class = "contact">
        <?php include("../includes/header.php"); ?>

        <div class = "pageWrapperForm">
            <?php if ($errMsg): ?>
                <div class="error msg"><?= htmlspecialchars($errMsg) ?></div>
            <?php endif; ?>

            <?php if ($msg): ?>
                <div class="success msg"><?= htmlspecialchars($msg) ?></div>
            <?php endif; ?>

            <div id="whiteContainer">
                <form id="contactForm" class="form" method="post">
                    <h2>Contact us</h2>

                    <div class="formGroup">
                        <label>Type of Enquiry</label>
                            <div class="enquiry enquiry-chips">
                                <label class="chip">
                                    <input type="radio" name="enquiry" value="General">
                                    <span>General</span>
                                </label>

                                <label class="chip">
                                    <input type="radio" name="enquiry" value="Complaints">
                                    <span>Complaints</span>
                                </label>

                                <label class="chip">
                                    <input type="radio" name="enquiry" value="Suggestions">
                                    <span>Suggestions</span>
                                </label>
                            </div>
                        <div id="enquiryErr" class="err"></div>
                    </div>

                    <div class="formGroup">
                        <label for="subject" class="fullRowLabel">Message</label>
                        <div class="fullRow">
                            <textarea id="subject" name="subject" rows="8" required></textarea>
                        <div id="subjectErr" class="err"></div>
                        </div>
                    </div>

                    <input type = "button" value = "Send message" onclick = "validateForm()">
                </form>
            </div>
        </div>
        
        <?php include("../includes/footer.php"); ?>
        <script src = "/PenaconyExchange/contact_us/contact_us.js"></script>
    </body>
</html>