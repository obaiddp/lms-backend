/* CEF LMS - shared admin initialisation.
 *
 * Page specific scripts live in public/admin/js/custom/*.  This file only
 * performs the safe, generic initialisation that every admin screen expects.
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
        if (window.jQuery) {
            var $ = window.jQuery;

            /* Select2 is opt-in through the .select2 class; page scripts that
             * target an id (e.g. $('#course')) keep working as before. */
            if ($.fn.select2) {
                $('.select2').each(function () {
                    if (!$(this).data('select2')) {
                        $(this).select2({ width: '100%' });
                    }
                });
            }

            /* Data tables marked with .data-table / .datatable */
            if ($.fn.DataTable) {
                $('table.data-table, table.datatable').each(function () {
                    if (!$.fn.DataTable.isDataTable(this)) {
                        $(this).DataTable({
                            responsive: true,
                            pageLength: 10,
                            order: []
                        });
                    }
                });
            }

            if ($.fn.tooltip) {
                try {
                    $('[data-bs-toggle="tooltip"]').tooltip();
                } catch (error) {
                    /* elements without a title are ignored */
                }
            }

            /* Bootstrap 4 style dismissible alerts */
            $('[data-dismiss="alert"]').on('click', function () {
                $(this).closest('.alert').remove();
            });
        }

        /* Auto dismiss flash messages after a few seconds. */
        document.querySelectorAll('.alert.auto-dismiss').forEach(function (alert) {
            window.setTimeout(function () {
                alert.classList.add('fade');
                window.setTimeout(function () {
                    alert.remove();
                }, 300);
            }, 5000);
        });
    });
})();
