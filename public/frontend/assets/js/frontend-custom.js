/* CEF LMS - frontend plugin initialisation.
 *
 * The original theme bundle is not part of this repository, so this file
 * initialises the plugins that the Blade pages actually use.  Every call is
 * guarded so a page that does not contain a plugin or its markup still loads
 * without throwing.
 */
(function () {
    'use strict';

    /* Bootstrap 5 ships its API without the jQuery plugin bridge that the
     * existing Blade pages still call (e.g. $('#modal').modal()).  Install the
     * bridge immediately, before page scripts run, so legacy calls work.
     */
    function installBootstrapBridge($) {
        if (!$ || !window.bootstrap) {
            return;
        }

        var bridge = {
            modal: 'Modal', offcanvas: 'Offcanvas', dropdown: 'Dropdown',
            tab: 'Tab', collapse: 'Collapse', carousel: 'Carousel',
            toast: 'Toast', tooltip: 'Tooltip', popover: 'Popover', alert: 'Alert'
        };

        Object.keys(bridge).forEach(function (name) {
            var ctor = window.bootstrap[bridge[name]];
            if (!ctor || $.fn[name]) {
                return;
            }

            $.fn[name] = function (option) {
                return this.each(function () {
                    var instance = ctor.getInstance ? ctor.getInstance(this) : null;
                    if (!instance) {
                        instance = new ctor(this, typeof option === 'object' ? option : undefined);
                    }

                    if (typeof option === 'string' && typeof instance[option] === 'function') {
                        instance[option]();
                    }
                });
            };
        });
    }

    function ready(callback) {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', callback);
        } else {
            callback();
        }
    }

    installBootstrapBridge(window.jQuery);

    ready(function () {
        /* Feather icons */
        if (window.feather && typeof window.feather.replace === 'function') {
            try {
                window.feather.replace();
            } catch (error) {
                /* ignore malformed icon names */
            }
        }

        if (window.jQuery) {
            var $ = window.jQuery;

            /* Animated counters */
            if ($.fn.counterUp) {
                $('.counter').counterUp({ delay: 10, time: 1200 });
            }

            /* Carousels */
            if ($.fn.owlCarousel) {
                $('.owl-carousel').each(function () {
                    if (!$(this).hasClass('owl-loaded')) {
                        $(this).owlCarousel({
                            loop: true,
                            margin: 20,
                            nav: false,
                            dots: true,
                            autoplay: true,
                            autoplayTimeout: 5000,
                            responsive: {
                                0: { items: 1 },
                                576: { items: 2 },
                                992: { items: 3 }
                            }
                        });
                    }
                });
            }

            /* Lightbox */
            if ($.fn.venobox) {
                $('.venobox').venobox({ numeratio: true });
            }

            /* Bootstrap tooltips */
            if ($.fn.tooltip) {
                try {
                    $('[data-bs-toggle="tooltip"]').tooltip();
                } catch (error) {
                    /* elements without a title are ignored */
                }
            }
        }

        /* Back-to-top button */
        var backToTop = document.querySelector('.back-to-top, #back-to-top');
        if (backToTop) {
            var toggleBackToTop = function () {
                backToTop.classList.toggle('show', window.scrollY > 400);
            };
            window.addEventListener('scroll', toggleBackToTop, { passive: true });
            toggleBackToTop();
            backToTop.addEventListener('click', function (event) {
                event.preventDefault();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }
    });
})();
