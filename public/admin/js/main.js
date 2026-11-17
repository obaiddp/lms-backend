document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('#sidebar-menu .has-arrow').forEach(function (toggle) {
        toggle.addEventListener('click', function (event) {
            event.preventDefault();
            var item = toggle.closest('li');
            if (item) item.classList.toggle('mm-active');
        });
    });

    document.querySelectorAll('.sidebar-toggler').forEach(function (toggle) {
        toggle.addEventListener('click', function () {
            document.body.classList.toggle('sidebar-open');
        });
    });

    document.querySelectorAll('.sidebar__close .close-btn').forEach(function (close) {
        close.addEventListener('click', function () {
            document.body.classList.remove('sidebar-open');
        });
    });
});
