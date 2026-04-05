const menuToggle = document.getElementById('mobile-menu');
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');
const searchBtn = document.getElementById('search-btn');
const searchContainer = document.getElementById('search-container');
const searchInput = document.getElementById('search-input');
const navTitle = document.getElementById('nav-title');
const contentArea = document.getElementById('content-area');
const archiveToggle = document.getElementById('archive-toggle');
const archiveList = document.getElementById('archive-list');

const originalHTML = contentArea.innerHTML;

function closeAll() {
    sidebar.classList.remove('active');
    searchContainer.classList.remove('active');
    navTitle.classList.remove('hidden');
    searchInput.value = ""; 
    contentArea.innerHTML = originalHTML;
    overlay.classList.remove('active');
    menuToggle.classList.remove('open');
}

function performSearch() {
    const searchTerm = searchInput.value.trim();
    
    contentArea.innerHTML = originalHTML;

    if (searchTerm.length === 0) return;

    const walker = document.createTreeWalker(contentArea, NodeFilter.SHOW_TEXT, null, false);
    const nodes = [];

    while (walker.nextNode()) {
        nodes.push(walker.currentNode);
    }

    const regex = new RegExp(`(${searchTerm})`, 'gi');

    nodes.forEach(node => {
        const text = node.nodeValue;
        if (regex.test(text)) {
            const parent = node.parentNode;
            const span = document.createElement('span');
            
            span.innerHTML = text.replace(regex, '<span class="highlight">$1</span>');
            parent.replaceChild(span, node);
        }
    });
}

menuToggle.addEventListener('click', () => {
    sidebar.classList.toggle('active');
    overlay.classList.toggle('active');
    menuToggle.classList.toggle('open');
});

searchBtn.addEventListener('click', () => {
    if (!searchContainer.classList.contains('active')) {
        searchContainer.classList.add('active');
        navTitle.classList.add('hidden');
        overlay.classList.add('active'); 
        searchInput.focus();
    } else {
        if (searchInput.value.trim() === "") {
            closeAll();
        } else {
            performSearch();
        }
    }
});

overlay.addEventListener('click', closeAll);


searchInput.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') performSearch();
});

archiveToggle.addEventListener('click', () => {
    archiveList.classList.toggle('open');
    archiveToggle.classList.toggle('active');
});