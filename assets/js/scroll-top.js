document.addEventListener('DOMContentLoaded', function () {
    const scrollBtn = document.getElementById('zentra-scroll-top');

    if (!scrollBtn) return;

    // Show/hide button based on scroll position
    function toggleScrollBtn() {
        const scrollPos = window.scrollY || window.pageYOffset || document.documentElement.scrollTop;
        if (scrollPos > 300) {
            scrollBtn.classList.add('visible');
        } else {
            scrollBtn.classList.remove('visible');
        }
    }

    window.addEventListener('scroll', toggleScrollBtn);

    // Check initial position
    toggleScrollBtn();

    // Smooth scroll to top when clicked
    scrollBtn.addEventListener('click', function () {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
});
