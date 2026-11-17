/* CEF LMS - navbar course search.
 *
 * The search form in the current navbar partial is commented out.  This file
 * keeps the behaviour for the pages where the form is enabled, without
 * intercepting a normal form submit when the AJAX endpoint is unavailable.
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var input = document.getElementById('searchCourse');
        var route = document.querySelector('.search_route');
        var box = document.querySelector('.searchBox');
        var list = document.querySelector('.appendCourseSearchList');

        if (!input || !route || !box || !list || !window.jQuery) {
            return;
        }

        var $ = window.jQuery;
        var timer = null;

        input.addEventListener('input', function () {
            var keyword = input.value.trim();

            window.clearTimeout(timer);

            if (keyword.length < 2) {
                box.classList.add('d-none');
                list.innerHTML = '';
                return;
            }

            timer = window.setTimeout(function () {
                $.ajax({
                    url: route.value,
                    type: 'GET',
                    data: { keyword: keyword },
                    success: function (response) {
                        var html = typeof response === 'string' ? response : (response.view || '');
                        list.innerHTML = html;
                        box.classList.toggle('d-none', html.trim() === '');
                    },
                    error: function () {
                        box.classList.add('d-none');
                    }
                });
            }, 250);
        });

        document.addEventListener('click', function (event) {
            if (!box.contains(event.target) && event.target !== input) {
                box.classList.add('d-none');
            }
        });
    });
})();
