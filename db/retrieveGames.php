<?php
    include "db.php";

    $query = "SELECT gameId, gameTitle, mainPicture FROM Game";
    $result = mysqli_query($conn, $query);

    if ($result) {
        if (mysqli_num_rows($result) > 0) {
            while ($game = mysqli_fetch_assoc($result)) {
                echo "
                    <div class='game-card'>
                        <a href='/PenaconyExchange/game_detail/index.php?gameId={$game["gameId"]}'>
                            <img class='game-img' src='{$game["mainPicture"]}' alt='" . htmlspecialchars($game["gameTitle"]) . "'>
                            <div class='game-card-title'>" . htmlspecialchars($game["gameTitle"]) . "</div>
                        </a>
                    </div>
                ";
            }
        } else {
            echo "<p>No games available</p>";
        }
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);
?>
