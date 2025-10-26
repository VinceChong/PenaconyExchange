<?php
    function retrieveGameDetails($connect, $gameId) {
        $query = "
            SELECT *
            FROM Game g
            JOIN Publisher p ON g.publisherId = p.publisherId
            WHERE g.gameId = ?
        ";

        $statement = $connect->prepare($query);
        $statement->bind_param("i", $gameId);
        $statement->execute();
        $result = $statement->get_result();
        return $result->fetch_assoc();
    }

    function retrieveSystemRequirements($connect, $gameId) {
        $systemReqs = [
            'Minimum' => null,
            'Recommended' => null
        ];

        $query = "
            SELECT sr.*
            FROM SystemRequirement sr
            WHERE sr.gameId = ?
        ";
        $statement = $connect->prepare($query);
        $statement->bind_param("i", $gameId);
        $statement->execute();
        $result = $statement->get_result();

        while ($row = $result->fetch_assoc()) {
            if (strtolower($row['type']) === 'minimum') {
                $systemReqs['Minimum'] = $row;
            } elseif (strtolower($row['type']) === 'recommended') {
                $systemReqs['Recommended'] = $row;
            }
        }

        return $systemReqs;
    }

    function retrieveGamePreviews(mysqli $connect, int $gameId): array {
            $gamePreviews = ['video' => [], 'image' => []];

            $q = "SELECT gp.* FROM GamePreview gp WHERE gp.gameId = ?";
            $st = $connect->prepare($q);
            $st->bind_param("i", $gameId);
            $st->execute();
            $res = $st->get_result();

            while ($row = $res->fetch_assoc()) {
                $t = strtolower($row['type'] ?? '');
                $url = trim($row['url'] ?? '');

                if ($t === 'video') {
                    // Try to extract a YouTube ID and build embed + thumb
                    $ytId = youtube_id_from_url($url);
                    if ($ytId) {
                        $row['isYouTube'] = true;
                        $row['embedUrl']  = "https://www.youtube.com/embed/{$ytId}?rel=0&modestbranding=1&playsinline=1";
                        // hqdefault.jpg is a safe, widely available thumbnail
                        $row['thumbnail'] = "https://img.youtube.com/vi/{$ytId}/hqdefault.jpg";
                    } else {
                        $row['isYouTube'] = false; // could be an mp4 or other source
                        // keep $row['url'] as-is for <video> src
                    }
                    $gamePreviews['video'][] = $row;

                } elseif ($t === 'image') {
                    $gamePreviews['image'][] = $row;
                }
            }
            return $gamePreviews;
        }
        
    function youtube_id_from_url(string $url): ?string {
        // Watch URL
        if (preg_match('~(?:youtube\.com/watch\?[^#]*v=)([A-Za-z0-9_-]{11})~i', $url, $m)) {
            return $m[1];
        }
        // Short youtu.be/ID
        if (preg_match('~youtu\.be/([A-Za-z0-9_-]{11})~i', $url, $m)) {
            return $m[1];
        }
        // /embed/ID
        if (preg_match('~youtube\.com/embed/([A-Za-z0-9_-]{11})~i', $url, $m)) {
            return $m[1];
        }
        return null;
    }

    function retrieveGameCategories($connect, $gameId) {
        $gameCategories = [
            'categories' => []
        ];

        $query = "
            SELECT c.categoryId, c.categoryName
            FROM GameCategory gc
            JOIN Category c ON gc.categoryId = c.categoryId
            WHERE gc.gameId = ?
        ";

        $statement = $connect->prepare($query);
        $statement->bind_param("i", $gameId);
        $statement->execute();
        $result = $statement->get_result();

        while ($row = $result->fetch_assoc()) {
            $gameCategories['categories'][] = $row;
        }

        return $gameCategories;
    }
?>
