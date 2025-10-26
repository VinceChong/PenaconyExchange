<?php
    function retrievePublisherDetails($connect, $publisherId) {
        $query = "SELECT * FROM Publisher WHERE publisherId = ?";
        $statement = $connect->prepare($query);
        $statement->bind_param("i", $publisherId);
        $statement->execute();
        $result = $statement->get_result();
        return $result->fetch_assoc();
    }

    function retrieveGamesByPublisher($connect, $publisherId) {
        $games = [];

        $query = "
            SELECT g.*, p.publisherName
            FROM Game g
            JOIN Publisher p ON g.publisherId = p.publisherId
            WHERE g.publisherId = ?
        ";
        $statement = $connect->prepare($query);
        $statement->bind_param("i", $publisherId);
        $statement->execute();
        $result = $statement->get_result();

        while ($row = $result->fetch_assoc()) {
            $games[] = $row;
        }

        return $games;
    }

    function getGamePreviewsByPublisher($connect, $publisherId) {
        $query = "
            SELECT gp.*, g.gameId
            FROM GamePreview gp
            JOIN Game g ON gp.gameId = g.gameId
            WHERE g.publisherId = ?
        ";
        $stmt = $connect->prepare($query);
        $stmt->bind_param("i", $publisherId);
        $stmt->execute();
        $result = $stmt->get_result();

        $previews = [];
        while ($row = $result->fetch_assoc()) {
            $gameId = $row['gameId'];
            $type = strtolower($row['type']);

            if (!isset($previews[$gameId])) {
                $previews[$gameId] = ['video' => [], 'image' => []];
            }

            if ($type === 'video') {
                $previews[$gameId]['video'][] = $row;
            } elseif ($type === 'image') {
                $previews[$gameId]['image'][] = $row;
            }
        }

        $stmt->close();
        return $previews;
    }
?>

