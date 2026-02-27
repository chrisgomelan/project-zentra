document.addEventListener('DOMContentLoaded', function() {
    const preloader = document.getElementById('zentra-preloader');
    const body = document.body;

    // Add loading class to body
    body.classList.add('loading');

    // Function to hide preloader
    function hidePreloader() {
        preloader.classList.add('loaded');
        body.classList.remove('loading');
    }

    // Hide preloader when window is fully loaded
    window.addEventListener('load', function() {
        // Minimum wait time for better "wow" effect (800ms)
        setTimeout(hidePreloader, 800);
    });

    // Fallback: hide preloader if it takes too long (e.g. 5s)
    setTimeout(function() {
        if (!preloader.classList.contains('loaded')) {
            hidePreloader();
        }
    }, 5000);
});
