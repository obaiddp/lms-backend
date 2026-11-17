/* CEF LMS - image upload preview used by admin and profile forms. */
(function () {
    'use strict';

    function previewFile(input) {
        if (!input || !input.files || !input.files.length) {
            return;
        }

        var file = input.files[0];
        if (file.type && file.type.indexOf('image/') !== 0) {
            return;
        }

        var box = input.closest ? input.closest('.upload-img-box') : null;
        var image = box ? box.querySelector('img') : input.parentElement.querySelector('img');

        if (!image) {
            return;
        }

        var reader = new FileReader();
        reader.onload = function (event) {
            image.src = event.target.result;
            image.style.display = 'block';
            if (box) {
                box.classList.add('has-image');
            }
        };
        reader.readAsDataURL(file);
    }

    window.previewFile = previewFile;

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.upload-img-box input[type="file"]').forEach(function (input) {
            if (input.getAttribute('onchange')) {
                return;
            }
            input.addEventListener('change', function () {
                previewFile(input);
            });
        });
    });
})();
