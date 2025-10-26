<?php
    include "../db/db.php";

    $query = "SELECT categoryId, categoryName FROM Category ORDER BY categoryName ASC";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($category = mysqli_fetch_assoc($result)) {
            $categoryId = $category['categoryId'];
            $categoryName = htmlspecialchars($category['categoryName']);
            echo "<div class='category-item' onclick=\"location.href='/PenaconyExchange/category/index.php?categoryId={$categoryId}'\">{$categoryName}</div>";
        }
    } else {
        echo "<p>No categories available</p>";
    }

    mysqli_close($conn);
?>
