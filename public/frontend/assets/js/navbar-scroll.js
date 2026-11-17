/* CEF LMS - adds a compact class to the navbar after scrolling. */
(function () {
    'use strict';

    var navbar = document.querySelector('.navbar');
    if (!navbar) {
        return;
    }

    var ticking = false;

    function update() {
        navbar.classList.toggle('navbar-scrolled', window.scrollY > 30);
        ticking = false;
    }

    window.addEventListener('scroll', function () {
        if (!ticking) {
            window.requestAnimationFrame(update);
            ticking = true;
        }
    }, { passive: true });

    update();
})();
