const NEWS = [
    { id:1, title:"Patch 1.2 brings controller fixes", excerpt:"Improved input latency and remapped options for better play.", img:"/PenaconyExchange/assets/images/penacony1.jpg", category:"Updates", date:"2025-09-01", url:"#"},
    { id:2, title:"Summer Sale is live", excerpt:"Big discounts on indies and AAA hits—limited time only.", img:"/PenaconyExchange/assets/images/penacony2.jpg", category:"Sales", date:"2025-08-28", url:"#"},
    { id:3, title:"Three new releases land this week", excerpt:"Fresh adventures across RPG, strategy, and puzzle genres.", img:"/PenaconyExchange/assets/images/penacony1.jpg", category:"Releases", date:"2025-08-25", url:"#"},
    { id:4, title:"Community spotlight: speedrun charity", excerpt:"Players raised funds and set records—here are the highlights.", img:"/PenaconyExchange/assets/images/penacony2.jpg", category:"Community", date:"2025-08-20", url:"#"},
    { id:5, title:"Creator tools: better analytics", excerpt:"Deeper insights for studios to understand engagement.", img:"/PenaconyExchange/assets/images/penacony1.jpg", category:"Updates", date:"2025-08-17", url:"#"},
    { id:6, title:"Weekend flash deals", excerpt:"Short window, huge savings—don’t miss these picks.", img:"/PenaconyExchange/assets/images/penacony2.jpg", category:"Sales", date:"2025-08-10", url:"#"},
    { id:7, title:"Launch roundup", excerpt:"A quick look at what’s new in store this month.", img:"/PenaconyExchange/assets/images/penacony1.jpg", category:"Releases", date:"2025-08-05", url:"#"},
    { id:8, title:"Community art contest winners", excerpt:"Feast your eyes on the top entries from thousands submitted.", img:"/PenaconyExchange/assets/images/penacony2.jpg", category:"Community", date:"2025-07-30", url:"#"},
];

const CATEGORIES = ["All","Updates","Sales","Releases","Community"];

// --- State ---
let activeCategory = "All";
let q = "";
let page = 1;
const PAGE_SIZE = 6;

// --- Elements ---
const chips = document.getElementById('chips');
const grid = document.getElementById('newsGrid');
const featured = document.getElementById('featured');
const qInput = document.getElementById('q');
const loadMoreBtn = document.getElementById('loadMoreBtn');

// Build chips
CATEGORIES.forEach(cat=>{
    const el = document.createElement('button');
    el.className = 'chip' + (cat===activeCategory?' active':'');
    el.textContent = cat;
    el.type = 'button';
    el.onclick = () => { activeCategory = cat; page = 1; applyFilters(true); };
    chips.appendChild(el);
});

// Render featured
function renderFeatured(item){
    if(!item){ 
        featured.style.display='none'; 
        return; 
    }
    featured.style.display='';
    featured.querySelector('img').src = item.img || '/PenaconyExchange/assets/images/raccoon.jpg';
    document.getElementById('featuredKicker').textContent = 'Featured';
    document.getElementById('featuredTitle').textContent = item.title;
    document.getElementById('featuredExcerpt').textContent = item.excerpt;
    document.getElementById('featuredCat').textContent = item.category;
    document.getElementById('featuredDate').textContent = item.date;
}

// Render grid
function renderGrid(items, append=false){
    if(!append) 
        grid.innerHTML = '';
    items.forEach(a=>{
        const card = document.createElement('article');
        card.className = 'card';
        card.innerHTML = `
        <img src="${a.img || '/PenaconyExchange/assets/images/raccoon.jpg'}" alt="${escapeHtml(a.title)}">
        <div class="body">
            <div class="title">${escapeHtml(a.title)}</div>
            <div class="muted">${escapeHtml(a.excerpt)}</div>
            <div class="metaRow"><span>${escapeHtml(a.category)}</span> • <span>${escapeHtml(a.date)}</span></div>
        </div>`;
        grid.appendChild(card);
    });
}

function escapeHtml(s){ 
    return (s||'').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); 
}

// Filter + paginate
function applyFilters(reset=false){
    // chip active class
    [...chips.children].forEach(ch => {
        ch.classList.toggle('active', ch.textContent === activeCategory);
    });

    const base = NEWS
        .filter(n => activeCategory==='All' ? true : n.category===activeCategory)
        .filter(n => q ? (n.title.toLowerCase().includes(q) || n.excerpt.toLowerCase().includes(q)) : true)
        .sort((a,b)=> new Date(b.date) - new Date(a.date));

    // Featured: first item of filtered list
    renderFeatured(base[0]);

    // Remaining for grid
    const rest = base.slice(1);
    const end = page * PAGE_SIZE;
    const pageItems = rest.slice(0, end);

    renderGrid(pageItems, false);

    // Load more control
    if (end >= rest.length) {
        loadMoreBtn.style.display = 'none';
    } else {
        loadMoreBtn.style.display = '';
    }
}

// Load more
loadMoreBtn.addEventListener('click', ()=>{
    page++;
    applyFilters();
});

// Init
applyFilters(true);