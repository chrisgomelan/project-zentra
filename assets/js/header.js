const initZentraHeader = () => {
    const menuToggle = document.getElementById('menu-toggle');
    const navContainer = document.getElementById('zentra-nav-container');

    if (!menuToggle || !navContainer) {
        console.warn('Zentra Header: Mobile menu elements not found');
        return;
    }

    // Toggle menu
    menuToggle.onclick = (e) => {
        e.preventDefault();
        menuToggle.classList.toggle('active');
        navContainer.classList.toggle('active');

        if (navContainer.classList.contains('active')) {
            document.body.style.overflow = 'hidden';
            document.body.style.paddingRight = '15px'; // Prevent layout shift if scrollbar disappears
        } else {
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
        }
    };

    // Close menu when clicking outside
    document.addEventListener('click', (e) => {
        if (!navContainer.contains(e.target) && !menuToggle.contains(e.target) && navContainer.classList.contains('active')) {
            menuToggle.classList.remove('active');
            navContainer.classList.remove('active');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
        }
    });

    // Close menu on link click
    const navLinks = navContainer.querySelectorAll('a');
    navLinks.forEach(link => {
        link.onclick = () => {
            menuToggle.classList.remove('active');
            navContainer.classList.remove('active');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
        };
    });
};

// Initialize on DOM load
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initZentraHeader);
} else {
    initZentraHeader();
}

