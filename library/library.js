document.querySelectorAll('[data-strip]').forEach(strip=>{
  const track = strip.querySelector('[data-track]');
  const left  = strip.querySelector('[data-left]');
  const right = strip.querySelector('[data-right]');

  const card = track.querySelector('.gameCard');
  const step = card ? card.getBoundingClientRect().width + 18 : 240; // one card + gap

  left.addEventListener('click', ()=> track.scrollBy({left:-step*5, behavior:'smooth'}));
  right.addEventListener('click',()=> track.scrollBy({left: step*5, behavior:'smooth'}));
});

document.addEventListener('DOMContentLoaded', function () {
  const filterBtn   = document.getElementById('filterBtn');
  const dropdown    = document.getElementById('categoryDropdown');

  // Left sidebar items to filter (must have data-category="...").
  const rows        = Array.from(document.querySelectorAll('.sidebar .sidebar_item'));

  // Header pieces to update ("ALL" or category name (number))
  const headingName = document.getElementById('headingName');  
  const headingCnt  = document.getElementById('headingCount'); 

  if (!filterBtn || !dropdown) return;

  const closeDropdown = () => {
    dropdown.classList.remove('is-open');
    filterBtn.setAttribute('aria-expanded', 'false');
  };

  // Open/close the dropdown
  filterBtn.addEventListener('click', function (e) {
    e.stopPropagation();
    const isOpen = dropdown.classList.toggle('is-open');
    filterBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
  });

  // Close when clicking outside
  document.addEventListener('click', function (e) {
    if (!filterBtn.contains(e.target) && !dropdown.contains(e.target)) {
      closeDropdown();
    }
  });

  // close on Escape
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeDropdown();
  });

  // Click a category to filter will update heading count
  dropdown.addEventListener('click', function (e) {
    const item = e.target.closest('.dropdown-item');
    if (!item) return;

    const selectedId   = item.getAttribute('data-id');
    const selectedText = item.textContent.trim();

    let shown = 0;
    rows.forEach(r => {
      const csv = (r.getAttribute('data-category') || '')
                    .split(',')
                    .map(s => s.trim())
                    .filter(Boolean);
      const show = (selectedId === 'all' || csv.includes(selectedId));
      r.style.display = show ? '' : 'none';
      if (show) shown++;
    });

    if (headingName && headingCnt) {
      headingName.textContent = (selectedId === 'all') ? 'ALL' : selectedText;
      headingCnt.textContent  = String(shown);
    }

    closeDropdown();
  });
});
