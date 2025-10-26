<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <title>News • Penacony Exchange</title>
        <link rel="icon" href="/PenaconyExchange/assets/images/harmony.png">
        <link rel="stylesheet" href="/PenaconyExchange/common_style.css">
        <link rel="stylesheet" href="/PenaconyExchange/news/styles.css">
    </head>
    <body>

        <?php include("../includes/header.php"); ?>
        
        <div class = "pageWrapper" style = "margin: 10px 20px 0 20px">
            <div class="newsHeader">
                <h1>Penacony Exchange News</h1>
            </div>

            <!-- Category chips -->
            <div class="chips" id="chips"></div>

            <!-- Featured story -->
            <section class="featured" id="featured">
            <img src="/PenaconyExchange/assets/images/raccoon.jpg" alt="Featured">
            <div class="meta">
                <span class="kicker" id="featuredKicker">Featured</span>
                <h2 id="featuredTitle">A big headline lives here</h2>
                <p class="excerpt" id="featuredExcerpt">Short summary of the top story—what changed, why it matters, and a reason to click through.</p>
                <div class="metaRow">
                <span id="featuredCat">Updates</span> •
                <span id="featuredDate">Today</span>
                </div>
            </div>
            </section>

            <!-- Grid of articles -->
            <section class="grid" id="newsGrid"></section>

            <div class="loadMoreWrap">
                <button class="btn" id="loadMoreBtn">Load more</button>
            </div>
        </div>

        <?php include("../includes/footer.php"); ?>

        <script src = "scripts.js"></script>
    </body>
</html>
