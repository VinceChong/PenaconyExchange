(function(){
  const popup = document.getElementById('popupMessage');
  const popupList = document.getElementById('popupGameList');
  const popupTitle = document.getElementById('popupTitle');
  const btnContinue = document.getElementById('popupContinueBtn');
  const btnView = document.getElementById('popupViewCartBtn');

  window.showPopupMessage = function(games, options = {}){
    if (!popup || !popupList) return;
    if (!Array.isArray(games)) games = [games];

    // Title
    popupTitle.textContent = options.title || "Added to your cart!";

    // Populate list
    popupList.innerHTML = games.map(game => `
      <div class="popup-game">
        <img src="${game.mainPicture || '/PenaconyExchange/assets/image/bg.png'}" alt="">
        <div>
          <div class="popup-game-title">${game.gameTitle || 'Unknown Game'}</div>
          <div class="popup-release">Release Date: ${game.releaseDate || 'N/A'}</div>
          <div class="popup-price">RM${game.price || '0.00'}</div>
        </div>
      </div>
    `).join('');

    // Button
    btnView.textContent = options.label || "View My Cart";
    btnView.onclick = () => window.location.href = options.url || "/PenaconyExchange/cart/";
    
    // Show or hide continue button based on options
    if (btnContinue) {
      if (options.showContinue === false) {
        btnContinue.style.display = 'none';
      } else {
        btnContinue.style.display = 'block';
      }
    }

    popup.classList.remove('hidden');
  };

  if (btnContinue){
    btnContinue.addEventListener('click', ()=> {
      popup.classList.add('hidden')
      window.location.href = "/PenaconyExchange/";
    });
  }
})();