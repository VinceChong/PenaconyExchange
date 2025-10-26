function game_search() {
    let game = document.getElementById("game").value;
    if (game.trim() === "") {
        document.getElementById("game-search").innerHTML = "";
        return;
    }

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "/PenaconyExchange/db/searchGames.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.send("game_name=" + encodeURIComponent(game));

    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            document.getElementById("game-search").innerHTML = xhr.responseText;
        }
    };
}

function showCategories() {
    const container = document.getElementById("category-container");

    if(container.style.display === 'block') {
        container.style.display = 'none';
        return;
    }

    let xhr = new XMLHttpRequest();
    xhr.open("GET", "/PenaconyExchange/db/retrieveCategory.php", true);
    xhr.onload = function() {
        if(xhr.status === 200) {
            container.innerHTML = xhr.responseText;
            container.style.display = 'block';
        }
    };
    xhr.send();
}

document.addEventListener('click', function(e){
    const container = document.getElementById("category-container");
    const button = document.querySelector('.subheader-actions a');
    if(!container.contains(e.target) && !button.contains(e.target)){
        container.style.display = 'none';
    }
});

