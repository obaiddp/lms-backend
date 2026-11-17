/* CEF LMS - initialise jQuery Repeater containers. */
(function ($) {
    'use strict';

    if (!$ || !$.fn.repeater) {
        return;
    }

    $(function () {
        $('[data-repeater-list]').each(function () {
            var $list = $(this);
            var $container = $list.parent();

            if (!$container.length || $container.data('cef-repeater-ready')) {
                return;
            }

            $container.data('cef-repeater-ready', true);
            $container.repeater({
                show: function () {
                    $(this).slideDown();
                },
                hide: function (event) {
                    $(this).slideUp(event);
                }
            });
        });
    });
})(window.jQuery);
