<?php
    function retrieveCategoryDetails(mysqli $connect, int $categoryId): ?array {
        $query = "SELECT * FROM category WHERE categoryId = ?";
        $statement = $connect->prepare($query);
        if (!$statement) return null;

        $statement->bind_param("i", $categoryId);
        $statement->execute();
        $result = $statement->get_result();
        return $result->fetch_assoc() ?: null;
    }

    function retrieveGamesByCategory(mysqli $connect, int $categoryId): array {
        $games = [];

        $query = "
            SELECT g.*
            FROM Game g
            JOIN GameCategory gc ON g.gameId = gc.gameId
            WHERE gc.categoryId = ?
            ORDER BY g.gameTitle ASC
        ";

        $stmt = $connect->prepare($query);
        $stmt->bind_param("i", $categoryId);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $games[] = $row;
        }

        return $games;
    }

    function retrieveGamePreviewsByCategory(mysqli $connect, int $categoryId): array {
        $gamePreviews = [];

        $query = "
            SELECT gp.*, gc.gameId
            FROM GamePreview gp
            JOIN GameCategory gc ON gp.gameId = gc.gameId
            WHERE gc.categoryId = ?
        ";

        $stmt = $connect->prepare($query);
        $stmt->bind_param("i", $categoryId);
        $stmt->execute();
        $res = $stmt->get_result();

        while ($row = $res->fetch_assoc()) {
            $gameId = $row['gameId'];
            $type = strtolower($row['type'] ?? '');
            $url = trim($row['url'] ?? '');

            if (!isset($gamePreviews[$gameId])) {
                $gamePreviews[$gameId] = ['video' => [], 'image' => []];
            }

            if ($type === 'video') {
                $ytId = cat_youtube_id_from_url($url);
                if ($ytId) {
                    $row['isYouTube'] = true;
                    $row['embedUrl'] = "https://www.youtube.com/embed/{$ytId}?rel=0&modestbranding=1&playsinline=1";
                    $row['thumbnail'] = "https://img.youtube.com/vi/{$ytId}/hqdefault.jpg";
                } else {
                    $row['isYouTube'] = false;
                }
                $gamePreviews[$gameId]['video'][] = $row;
            } elseif ($type === 'image') {
                $gamePreviews[$gameId]['image'][] = $row;
            }
        }

        return $gamePreviews;
    }

    function cat_youtube_id_from_url(string $url): ?string {
        if (preg_match('~(?:youtube\.com/watch\?[^#]*v=)([A-Za-z0-9_-]{11})~i', $url, $m)) return $m[1];
        if (preg_match('~youtu\.be/([A-Za-z0-9_-]{11})~i', $url, $m)) return $m[1];
        if (preg_match('~youtube\.com/embed/([A-Za-z0-9_-]{11})~i', $url, $m)) return $m[1];
        return null;
    }
?>
