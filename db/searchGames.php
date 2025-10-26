<?php
    include "db.php";

    $gameTitle = mysqli_real_escape_string($conn, $_POST['game_name'] ?? '');

    if (trim($gameTitle) !== "") {
        $sql = "SELECT gameId, gameTitle, mainPicture 
                FROM Game 
                WHERE gameTitle LIKE '$gameTitle%' 
                ORDER BY gameTitle ASC 
                LIMIT 10";

        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
            echo "
            <div class='game-search-item' 
                onclick=\"window.location.href='/PenaconyExchange/game_detail/index.php?gameId={$row["gameId"]}'\">
                <img class='game-img' src='{$row["mainPicture"]}' alt='" . htmlspecialchars($row["gameTitle"]) . "'>
                <span>" . htmlspecialchars($row["gameTitle"]) . "</span>
            </div>";

            }
        } else {
            echo "<p style='padding:3px 0px 0px 8px'>No matches found</p>";
        }
    }
?>
