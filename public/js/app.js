/* Small, framework-free behaviour wired by data-attributes. */
(function () {
    var header = document.querySelector('[data-header]');
    if (!header) return;

    // solid header once the page scrolls past the top
    var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 40); };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    // mobile menu
    var toggle = header.querySelector('[data-menu-toggle]');
    if (toggle) {
        toggle.addEventListener('click', function () {
            var open = header.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        header.querySelectorAll('[data-menu] a').forEach(function (a) {
            a.addEventListener('click', function () {
                header.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
            });
        });
    }
})();
