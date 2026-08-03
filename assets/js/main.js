function toggleMenu() {
    const drawer = document.getElementById('sideDrawer');
    const overlay = document.getElementById('drawerOverlay');
    drawer.classList.toggle('open');
    overlay.classList.toggle('open');
}

function scrollToCategories() {
    const cat = document.getElementById('categories');
    if (cat) window.scrollTo({ top: cat.offsetTop - 70, behavior: 'smooth' });
}