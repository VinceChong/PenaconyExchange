<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION["user"])) {
        header("Location: /PenaconyExchange/authentication/");
        exit;
    }

    require "../db/db.php";

    $userId = $_SESSION["user"]["userId"];

    $query = "
        SELECT g.gameId, g.gameTitle, g.mainPicture, gc.categoryId, c.categoryName
        FROM Library l
        INNER JOIN Game g          ON l.gameId = g.gameId
        INNER JOIN GameCategory gc ON gc.gameId = g.gameId 
        INNER JOIN Category c      ON c.categoryId = gc.categoryId 
        WHERE l.userId = ?
    ";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $gamesMap = [];          
    $gameCats = [];         
    $gameFirstCatName = [];  

    while ($row = mysqli_fetch_assoc($result)) {
        $gid = (int)$row['gameId'];
        if (!isset($gamesMap[$gid])) {
            $gamesMap[$gid] = [
                'gameId'      => $gid,
                'gameTitle'   => $row['gameTitle'],
                'mainPicture' => $row['mainPicture'],
            ];
        }
        $cid = (string)$row['categoryId'];
        if ($cid !== '' && $cid !== null) {
            $gameCats[$gid][$cid] = true; // set for uniqueness
            if (!isset($gameFirstCatName[$gid])) {
                $gameFirstCatName[$gid] = $row['categoryName'];
            }
        }
    }
    $games = array_values($gamesMap); // keep your existing loops working

    $gameCatsCsv = [];
    foreach ($gameCats as $gid => $set) {
        $gameCatsCsv[$gid] = implode(',', array_keys($set));
    }
    mysqli_stmt_close($stmt);

    $catSql = "SELECT categoryId, categoryName FROM Category ORDER BY categoryName ASC";
    $catRes = mysqli_query($conn, $catSql);
    $categories = [];
    while ($r = mysqli_fetch_assoc($catRes)) { $categories[] = $r; }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <title>Library</title>
        <link rel="stylesheet" href="/PenaconyExchange/common_style.css"/>
        <link rel="stylesheet" href="/PenaconyExchange/library/styles.css"/>
        <link rel="icon" href="/PenaconyExchange/assets/images/harmony.png">
    </head>
    <body>
    <?php include("../includes/header.php"); ?>

    <div class="pageWrapper">
        <div class="page-Content">
            <div class="library-shell">
                <aside class="sidebar">
                    <h2>Home</h2>
                    <section class="allGames">
                        <div class="sidebar_header">
                        <h5 id="listHeading">
                        <span id="headingName">ALL</span>
                        (<span id="headingCount"><?= count($games) ?></span>)
                        </h5>
                        <div class="filter-bar">
                        <!-- Filter Button & Category Dropdown -->
                        <button id="filterBtn" 
                                class="filter-btn filter-btn--icon"
                                type="button"
                                aria-haspopup="true"
                                aria-expanded="false">
                            <img src="/PenaconyExchange/assets/images/filter.png" alt="" aria-hidden="true">
                        </button>
                        <div id="categoryDropdown" class="category-dropdown" >
                            <div class="dropdown-item" data-id="all">All</div>
                            <?php foreach ($categories as $cat): ?>
                            <div class="dropdown-item"
                                data-id="<?= htmlspecialchars($cat['categoryId']) ?>">
                                <?= htmlspecialchars($cat['categoryName']) ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        </div>
                        </div>
                    <?php if (empty($games)): ?>
                        <p class="muted" style="margin-top:10px;">No games in your library yet.</p>
                    <?php else: ?>
                        <?php foreach ($games as $g): 
                        $cats = htmlspecialchars($gameCatsCsv[$g['gameId']] ?? ''); // e.g. "3" or "2,5"
                        ?>
                        <a class="sidebar_item"
                            data-category="<?= $cats ?>"
                            href="/PenaconyExchange/purchased_game/index.php?gameId=<?= urlencode($g['gameId']) ?>">
                            <img class="games_image" src="<?= htmlspecialchars($g['mainPicture']) ?>" alt="">
                            <div class="sidebar_details"><h3><?= htmlspecialchars($g['gameTitle']) ?></h3></div>
                        </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </section>
                </aside>

                <main class="main">
                    <?php if (empty($games)): ?>
                    <!-- Empty state -->
                    <div class="empty" style="padding: 60px 20px;">
                        <h2>Your library is empty</h2>
                        <p>Looks like you haven’t purchased any games yet.</p>
                        <a href="/PenaconyExchange/">
                        <button>Browse games</button>
                        </a>
                    </div>
                    <?php else: ?>
                    <!-- Recent Games -->
                    <section class="section">
                        <h2>Recent Games</h2>
                        <div class="strip" data-strip>
                        <button class="navBtn left" data-left aria-label="Prev">‹</button>
                        <div class="strip-inner" data-track>
                            <?php foreach ($games as $g): ?>
                            <a class="gameCard" href="/PenaconyExchange/purchased_game/index.php?gameId=<?= urlencode($g['gameId']) ?>">
                                <img src="<?= htmlspecialchars($g['mainPicture']) ?>" alt="">
                                <div class="caption"><?= htmlspecialchars($g['gameTitle']) ?></div>
                            </a>
                            <?php endforeach; ?>
                        </div>
                        <button class="navBtn right" data-right aria-label="Next">›</button>
                        </div>
                    </section>

                    <!-- All Games -->
                    <section class="section">
                        <h2>All Games (<?= count($games) ?>)</h2>
                        <div class="strip" data-strip>
                        <button class="navBtn left" data-left aria-label="Prev">‹</button>
                        <div class="strip-inner" data-track>
                            <?php foreach ($games as $g): ?>
                            <a class="gameCard" href="/PenaconyExchange/purchased_game/index.php?gameId=<?= urlencode($g['gameId']) ?>">
                                <img src="<?= htmlspecialchars($g['mainPicture']) ?>" alt="">
                                <div class="caption"><?= htmlspecialchars($g['gameTitle']) ?></div>
                            </a>
                            <?php endforeach; ?>
                        </div>
                        <button class="navBtn right" data-right aria-label="Next">›</button>
                        </div>
                    </section>
                    <?php endif; ?>
                </main>
            </div>
        </div>
    </div>

    <?php include("../includes/footer.php"); ?>
    <script src="library.js"></script>
    </body>
</html>
