// Alpine.js comes bundled with Livewire (loaded by @livewireScripts in the layout).
// Site-wide JavaScript goes here.

// Fade elements in when they scroll into view (see [data-reveal] in app.css).
document.addEventListener('DOMContentLoaded', () => {
    const items = document.querySelectorAll('[data-reveal]');

    if (! ('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    items.forEach((el) => observer.observe(el));
});
