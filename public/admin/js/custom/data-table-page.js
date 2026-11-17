/* CEF LMS - shared admin table helpers. */
(function ($) {
    'use strict';

    if (!$) {
        return;
    }

    function initTables() {
        if (!$.fn.DataTable) {
            return;
        }

        $('table.data-table-filter').each(function () {
            if ($.fn.DataTable.isDataTable(this)) {
                return;
            }

            $(this).DataTable({
                order: [],
                pageLength: 25,
                columnDefs: [
                    { orderable: false, targets: 'no-sort' }
                ],
                language: {
                    search: '',
                    searchPlaceholder: 'Search...',
                    lengthMenu: '_MENU_',
                    info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                    infoEmpty: 'No entries found',
                    zeroRecords: 'No matching records found'
                }
            });
        });
    }

    function deleteForm(formId) {
        var $form = $('#' + formId);
        if (!$form.length) {
            return;
        }

        var confirmText = window.deleteConfirmButton || 'Yes, Delete It!';
        var cancelText = window.deleteCancelButton || 'No, cancel!';

        if (window.Swal) {
            Swal.fire({
                title: window.deleteConfirmTitle || 'Are you sure?',
                text: window.deleteConfirmText || 'You will not be able to revert this!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: confirmText,
                cancelButtonText: cancelText,
                reverseButtons: true
            }).then(function (result) {
                if (result.isConfirmed || result.value) {
                    $form.trigger('submit');
                }
            });
            return;
        }

        if (window.confirm(confirmText)) {
            $form.trigger('submit');
        }
    }

    $(function () {
        initTables();

        /* Tables replaced through AJAX need to be initialised again. */
        if (window.MutationObserver) {
            var container = document.getElementById('resources-table-container');
            if (container) {
                new MutationObserver(initTables).observe(container, { childList: true, subtree: true });
            }
        }
    });

    $(document).on('click', '.deleteItem', function (event) {
        event.preventDefault();
        deleteForm($(this).attr('data-formid') || $(this).data('formid'));
    });
})(window.jQuery);
