<?php
    session_start();
    require "../db/db.php";

    if (!isset($_SESSION["user"])) {
        header("Location: /PenaconyExchange/authentication/");
        exit;
    }

    $userId             = (int)$_SESSION["user"]["userId"];
    $currentPassword    = trim($_POST["currentPassword"] ?? '');
    $newPassword        = trim($_POST["newPassword"] ?? '');
    $confirmNewPassword = trim($_POST["confirmNewPassword"] ?? '');

    function back($key,$msg){
        $_SESSION[$key] = $msg;
        header("Location: /PenaconyExchange/profile/");
        exit;
    }

    if ($currentPassword === '' || $newPassword === '' || $confirmNewPassword === '') {
        back('errMsg', 'All password fields are required.');
    }
    if (strlen($newPassword) < 8) {
        back('errMsg', 'New password must be at least 8 characters.');
    }
    if ($newPassword !== $confirmNewPassword) {
        back('errMsg', 'New password and confirmation do not match.');
    }

    // fetch current hash
    $sql  = "SELECT password FROM User WHERE userId = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) 
        back('errMsg','Server error. Please try again.');
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $storedHash);
    $ok = mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    if (!$ok || !$storedHash) {
        back('errMsg','User not found.');
    }
    if (!password_verify($currentPassword, $storedHash)) {
        back('errMsg', 'Current password is incorrect.');
    }

    // update
    $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
    $upd = mysqli_prepare($conn, "UPDATE User SET password = ? WHERE userId = ?");
    if (!$upd) 
        back('errMsg','Server error. Please try again.');
    mysqli_stmt_bind_param($upd, "si", $newHash, $userId);
    if (!mysqli_stmt_execute($upd)) {
        $e = mysqli_stmt_error($upd);
        mysqli_stmt_close($upd);
        back('errMsg', 'Failed to update password. '.$e);
    }
    mysqli_stmt_close($upd);

    back('msg','Password updated successfully!');

?>