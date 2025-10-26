<?php
    session_start();
    require "../db/db.php";

    if (!isset($_SESSION["user"]["userId"])) {
        echo json_encode(["success" => false, "message" => "User not logged in"]);
        exit;
    }

    $userId = $_SESSION["user"]["userId"];

    $docroot    = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\'); 
    $project    = $docroot . '/PenaconyExchange';
    $uploadDir  = $project . '/db/assets/profile/';                    // FS path
    $publicPath = '/PenaconyExchange/db/assets/profile/';              // URL path

    if (isset($_FILES["profilePicture"]) && $_FILES["profilePicture"]["error"] === 0) {

        $orig   = $_FILES["profilePicture"]["name"];
        $clean  = preg_replace('/[^a-zA-Z0-9._-]/', '_', $orig);
        $fileName = time() . "_" . $clean;

        $targetFilePath = $uploadDir  . $fileName;   // disk
        $path           = $publicPath . $fileName;   // url

        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = ["jpg","jpeg","png","gif","webp"];
        if (!in_array($ext, $allowed)) { echo json_encode(["success"=>false,"message"=>"Invalid file type"]); exit; }

        if (!is_dir($uploadDir)) { mkdir($uploadDir, 0777, true); }

        // remove old file
        $oldStmt = $conn->prepare("SELECT profilePicture FROM User WHERE userId = ?");
        $oldStmt->bind_param("i", $userId);
        $oldStmt->execute();
        $oldStmt->bind_result($oldUrl);
        $oldStmt->fetch();
        $oldStmt->close();

        if ($oldUrl && $oldUrl !== "N/A" && basename($oldUrl) !== "default.jpg") {
            $oldFs = $docroot . $oldUrl; // convert URL → FS path
            if (is_file($oldFs)) @unlink($oldFs);
        }

        if (move_uploaded_file($_FILES["profilePicture"]["tmp_name"], $targetFilePath)) {
            $stmt = $conn->prepare("UPDATE User SET profilePicture = ? WHERE userId = ?");
            $stmt->bind_param("si", $path, $userId);
            if ($stmt->execute()) {
                $_SESSION["user"]["profilePicture"] = $path;
                echo json_encode(["success"=>true, "message"=>"Profile picture updated", "path"=>$path]);
            } else {
                echo json_encode(["success"=>false, "message"=>"Database update failed"]);
            }
            $stmt->close();
        } else {
            echo json_encode(["success"=>false, "message"=>"Failed to move uploaded file"]);
        }
    } else {
        $err = $_FILES["profilePicture"]["error"] ?? 'no_file';
        echo json_encode(["success"=>false, "message"=>"No file uploaded or upload error", "debug"=>$err]);
    }
?>
