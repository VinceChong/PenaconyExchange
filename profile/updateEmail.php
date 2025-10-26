<?php
    session_start();
    require "../db/db.php";

    if (!isset($_SESSION["user"])) {
        header("Location: /PenaconyExchange/authentication/");
        exit;
    }

    $userId   = (int)$_SESSION["user"]["userId"];
    $oldEmail = $_SESSION["user"]["email"] ?? '';
    $newEmail = trim($_POST["email"] ?? '');

    if ($newEmail === '') {
        $_SESSION['errMsg'] = "Email cannot be empty.";
        header("Location: /PenaconyExchange/profile/");
        exit;
    }

    if (!preg_match('/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[A-Za-z]{2,}$/', $newEmail)) {
        $_SESSION['errMsg'] = "Invalid email format.";
        header("Location: /PenaconyExchange/profile/");
        exit;
    }

    /* Optional: nothing to change */
    if (strcasecmp($newEmail, $oldEmail) === 0) {
        $_SESSION['msg'] = "Email unchanged.";
        header("Location: /PenaconyExchange/profile/");
        exit;
    }

    /* Uniqueness check (exclude current user) */
    $check = mysqli_prepare($conn, "SELECT 1 FROM User WHERE email = ? AND userId <> ?");
    if (!$check) {
        $_SESSION['errMsg'] = "Server error. Please try again.";
        header("Location: /PenaconyExchange/profile/");
        exit;
    }
    mysqli_stmt_bind_param($check, "si", $newEmail, $userId);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);

    if (mysqli_stmt_num_rows($check) > 0) {
        mysqli_stmt_close($check);
        $_SESSION['errMsg'] = "Email already registered.";
        header("Location: /PenaconyExchange/profile/");
        exit;
    }
    mysqli_stmt_close($check);

    /* Update */
    $sql  = "UPDATE User SET email = ? WHERE userId = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        $_SESSION['errMsg'] = "Server error. Please try again.";
        header("Location: /PenaconyExchange/profile/");
        exit;
    }
    mysqli_stmt_bind_param($stmt, "si", $newEmail, $userId);
    if (!mysqli_stmt_execute($stmt)) {
        $_SESSION['errMsg'] = "Failed to update email. " . mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        header("Location: /PenaconyExchange/profile/");
        exit;
    }
    mysqli_stmt_close($stmt);

    $_SESSION["user"]["email"] = $newEmail;
    $_SESSION['msg'] = "Email updated successfully.";
    header("Location: /PenaconyExchange/profile/");
    exit;
?>