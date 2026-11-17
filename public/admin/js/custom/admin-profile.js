/* CEF LMS - small helpers shared by admin profile style forms. */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        /* Mark upload boxes that already contain a server side image so the
         * camera placeholder is hidden.  File selection previews are handled
         * by image-preview.js. */
        document.querySelectorAll('.upload-img-box').forEach(function (box) {
            var image = box.querySelector('img');
            if (image && image.getAttribute('src')) {
                box.classList.add('has-image');
            }
        });
    });
})();
