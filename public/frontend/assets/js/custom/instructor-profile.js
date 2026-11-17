/* CEF LMS - instructor profile page helpers. */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        /* Profile images are rendered server side; mark the upload box so the
         * camera placeholder is hidden when an existing image is present. */
        document.querySelectorAll('.upload-img-box').forEach(function (box) {
            var image = box.querySelector('img');
            if (image && image.getAttribute('src')) {
                box.classList.add('has-image');
            }
        });
    });
})();
