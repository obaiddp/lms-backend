/* CEF LMS - admin shell: sidebar, mobile drawer and menu accordions. */
(function () {
    'use strict';

    var DESKTOP_QUERY = '(min-width: 992px)';

    function isDesktop() {
        return window.matchMedia(DESKTOP_QUERY).matches;
    }

    document.addEventListener('DOMContentLoaded', function () {
        var body = document.body;
        var sidebar = document.querySelector('.sidebar__area');
        var togglers = document.querySelectorAll('.sidebar-toggler');
        var closeButtons = document.querySelectorAll('.sidebar__close .close-btn');

        if (!sidebar || !togglers.length) {
            return;
        }

        var backdrop = document.querySelector('.sidebar__backdrop');
        if (!backdrop) {
            backdrop = document.createElement('div');
            backdrop.className = 'sidebar__backdrop';
            backdrop.setAttribute('aria-hidden', 'true');
            body.appendChild(backdrop);
        }

        function setExpandedState() {
            var expanded = isDesktop()
                ? !body.classList.contains('sidebar-collapsed')
                : body.classList.contains('sidebar-open');

            togglers.forEach(function (toggler) {
                toggler.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            });
        }

        function closeMobileMenu() {
            body.classList.remove('sidebar-open');
            setExpandedState();
        }

        function toggleMenu() {
            if (isDesktop()) {
                body.classList.remove('sidebar-open');
                body.classList.toggle('sidebar-collapsed');
            } else {
                body.classList.toggle('sidebar-open');
            }
            setExpandedState();
        }

        togglers.forEach(function (toggler) {
            toggler.addEventListener('click', function (event) {
                event.preventDefault();
                toggleMenu();
            });
        });

        closeButtons.forEach(function (button) {
            button.addEventListener('click', closeMobileMenu);
        });

        backdrop.addEventListener('click', closeMobileMenu);

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && body.classList.contains('sidebar-open')) {
                closeMobileMenu();
                var firstToggler = togglers[0];
                if (firstToggler) {
                    firstToggler.focus();
                }
            }
        });

        document.querySelectorAll('#sidebar-menu .has-arrow').forEach(function (toggle) {
            var initialItem = toggle.closest('li');
            if (initialItem) {
                toggle.setAttribute('aria-expanded', initialItem.classList.contains('mm-active') || initialItem.classList.contains('active') ? 'true' : 'false');
            }

            toggle.addEventListener('click', function (event) {
                event.preventDefault();
                var item = toggle.closest('li');
                if (!item) {
                    return;
                }

                item.classList.toggle('mm-active');
                toggle.setAttribute('aria-expanded', item.classList.contains('mm-active') ? 'true' : 'false');
            });
        });

        /* A real navigation link should close the drawer, but the dropdown
           toggles above must leave it open. */
        document.querySelectorAll('#sidebar-menu a:not(.has-arrow)').forEach(function (link) {
            link.addEventListener('click', function () {
                if (!isDesktop()) {
                    closeMobileMenu();
                }
            });
        });

        window.addEventListener('resize', function () {
            if (isDesktop()) {
                body.classList.remove('sidebar-open');
            }
            setExpandedState();
        });

        setExpandedState();
    });
})();
