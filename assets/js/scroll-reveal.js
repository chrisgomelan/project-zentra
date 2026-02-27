/**
 * Zentra Scroll Reveal Engine
 * Uses Intersection Observer to trigger animations
 */
const initZentraReveal = () => {
    const revealElements = document.querySelectorAll('.z-reveal');

    if (revealElements.length === 0) return;

    const observerOptions = {
        root: null, // use viewport
        rootMargin: '0px',
        threshold: 0.15 // trigger when 15% is visible
    };

    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Add active class
                entry.target.classList.add('z-active');

                // Once animated, we can stop observing this element
                // unless we want it to re-animate on scroll
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    revealElements.forEach(el => {
        revealObserver.observe(el);
    });
};

// Initialize on DOM load
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initZentraReveal);
} else {
    initZentraReveal();
}
