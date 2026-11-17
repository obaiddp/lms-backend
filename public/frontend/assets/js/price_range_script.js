/* CEF LMS - price range filter helpers.
 *
 * The current filters use two numeric inputs (.min_price / .max_price).  The
 * original theme also shipped a jQuery UI slider; initialise it when the
 * markup is present, otherwise just keep the two values consistent.
 */
(function ($) {
    'use strict';

    if (!$) {
        return;
    }

    function syncRange($min, $max) {
        var min = parseFloat($min.val()) || 0;
        var max = parseFloat($max.val()) || 0;

        if (max && min > max) {
            $min.val(max);
        }
    }

    $(function () {
        if ($.fn.slider) {
            $('.price-range-slider').each(function () {
                var $slider = $(this);
                var $min = $($slider.data('min-target'));
                var $max = $($slider.data('max-target'));

                if (!$min.length || !$max.length || $slider.hasClass('ui-slider')) {
                    return;
                }

                $slider.slider({
                    range: true,
                    min: parseFloat($slider.data('min')) || 0,
                    max: parseFloat($slider.data('max')) || 10000,
                    values: [parseFloat($min.val()) || 0, parseFloat($max.val()) || 10000],
                    slide: function (event, ui) {
                        $min.val(ui.values[0]);
                        $max.val(ui.values[1]);
                    }
                });
            });
        }

        $('.min_price').on('change', function () {
            syncRange($(this), $('.max_price'));
        });

        $('.max_price').on('change', function () {
            syncRange($('.min_price'), $(this));
        });
    });
})(window.jQuery);
