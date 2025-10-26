<?php
    session_start();
    require "../db/db.php";

    if (!isset($_SESSION["user"])) {
        header("Location: /PenaconyExchange/authentication/");
        exit;
    }

    $userId = (int)$_SESSION["user"]["userId"];
    $newUsername = trim($_POST["username"] ?? '');

    if ($newUsername === '') {
        $_SESSION['errMsg'] = "Username cannot be empty.";
        header("Location: /PenaconyExchange/profile/");
        exit;
    }

    $sql  = "UPDATE User SET username = ? WHERE userId = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        $_SESSION['errMsg'] = "Server error. Please try again.";
        header("Location: /PenaconyExchange/profile/");
        exit;
    }
    mysqli_stmt_bind_param($stmt, "si", $newUsername, $userId);
    if (!mysqli_stmt_execute($stmt)) {
        $_SESSION['errMsg'] = "Failed to update username. " . mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        header("Location: /PenaconyExchange/profile/");
        exit;
    }
    mysqli_stmt_close($stmt);

    // update session copy
    $_SESSION["user"]["username"] = $newUsername;
    $_SESSION['msg'] = "Username updated successfully.";
    header("Location: /PenaconyExchange/profile/");
    exit;
?>
