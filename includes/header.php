<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION["user"]);

?>

<link rel="stylesheet" href="/PenaconyExchange/includes/styles.css"/>

<header>
    <div class="container">
        <div class="header-top">
            <a href="/PenaconyExchange/">
                <img src="/PenaconyExchange/assets/images/logo.png" alt="Penacony EXCHANGE Logo" class="header-logo">
            </a>
            
            <nav class="main-nav">
                <a href="/PenaconyExchange/">HOME</a>

                <?php if ($isLoggedIn): ?>
                    <!-- User logged in -->
                    <a href="/PenaconyExchange/library/">LIBRARY</a>
                    <a href="/PenaconyExchange/contact_us/">CONTACT</a>
                    <a href="/PenaconyExchange/profile/">PROFILE</a>
                
                    <?php else: ?>
                    <!-- Guest user -->
                    <a href="/PenaconyExchange/about_us/">ABOUT US</a>
                    <a href="/PenaconyExchange/contact_us/">CONTACT</a>
                    <a href="/PenaconyExchange/authentication/">LOGIN</a>
                <?php endif; ?>
            </nav>
        </div>
    </div>
</header>
