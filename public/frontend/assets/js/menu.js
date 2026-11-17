/* CEF LMS - responsive menu helpers.
 * The navbar partial already contains the main toggle logic.  This file only
 * adds keyboard/close-on-navigate behaviour so the menu does not stay open
 * after a link is followed on small screens.
 */
(function () {
    'use strict';

    function isMobile() {
        return window.matchMedia('(max-width: 991.98px)').matches;
    }

    function closeMenu() {
        var menu = document.querySelector('.main-menu-collapse');
        if (!menu) {
            return;
        }
        menu.classList.remove('d-block');
        menu.classList.add('d-none');
    }

    document.addEventListener('DOMContentLoaded', function () {
        var menu = document.querySelector('.main-menu-collapse');
        if (!menu) {
            return;
        }

        menu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (!isMobile()) {
                    return;
                }

                // Dropdown toggles open the Courses/category submenus inside the
                // panel; only close the panel when an actual navigation link is
                // followed.
                if (link.matches('[data-bs-toggle="dropdown"], .dropdown-toggle')) {
                    return;
                }

                closeMenu();
            });
        });

        // Nested category submenus have no data-bs-toggle attribute, so open
        // them manually inside the mobile panel (desktop uses hover CSS).
        menu.querySelectorAll('.dropdown-menu .dropdown-toggle').forEach(function (toggle) {
            toggle.addEventListener('click', function (event) {
                if (!isMobile()) {
                    return;
                }

                var parent = toggle.parentElement;
                var submenu = parent ? parent.querySelector(':scope > .submenu') : null;
                if (!submenu) {
                    return;
                }

                // Keep Bootstrap's document-level dropdown handler from
                // closing the parent menu when a nested category is clicked.
                event.preventDefault();
                event.stopPropagation();
                var isOpen = submenu.classList.toggle('show');
                toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeMenu();
            }
        });
    });
})();
