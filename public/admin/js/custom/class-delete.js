/* CEF LMS - shared delete confirmation. */
// (function ($) {
//     'use strict';
//     if (!$) { return; }
//     $(document).on('click', '.deleteItem', function (event) {
//         event.preventDefault();
//         var formId = $(this).attr('data-formid') || $(this).data('formid');
//         var $form = $('#' + formId);
//         if (!$form.length) { return; }
//         var confirmText = window.deleteConfirmButton || 'Yes, Delete It!';
//         if (window.Swal) {
//             Swal.fire({
//                 title: window.deleteConfirmTitle || 'Are you sure?',
//                 text: window.deleteConfirmText || 'You will not be able to revert this!',
//                 icon: 'warning',
//                 showCancelButton: true,
//                 confirmButtonText: confirmText,
//                 cancelButtonText: window.deleteCancelButton || 'No, cancel!',
//                 reverseButtons: true
//             }).then(function (result) {
//                 if (result.isConfirmed || result.value) { $form.trigger('submit'); }
//             });
//         } else if (window.confirm(confirmText)) {
//             $form.trigger('submit');
//         }
//     });
// })(window.jQuery);

// fix9
/* CEF LMS - class delete confirmation. */
(function ($) {
    'use strict';
    if (!$) { return; }

    $(document).on('click', '.deleteBtn', function (event) {
        event.preventDefault();
        var $btn = $(this);
        var url = $btn.data('url');
        if (!url) { return; }

        function doDelete() {
            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                success: function (res) {
                    if (window.toastr) { toastr.success(res.message || 'Deleted'); }
                        var $row = $btn.closest('tr');
                        var $table = $row.closest('table');
                        if ($.fn.DataTable && $.fn.DataTable.isDataTable($table)) {
                            $table.DataTable().row($row).remove().draw(false);
                        } else {
                            location.reload();
                        }
                },
                error: function (xhr) {
                    console.log(xhr.status, xhr.responseText);
                    if (window.toastr) { toastr.error('Delete failed (' + xhr.status + ')'); }
                    else { alert('Delete failed (' + xhr.status + ')'); }
                }
            });
        }

        if (window.Swal) {
            Swal.fire({
                title: window.deleteConfirmTitle || 'Are you sure?',
                text: window.deleteConfirmText || 'You will not be able to revert this!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: window.deleteConfirmButton || 'Yes, Delete It!',
                cancelButtonText: window.deleteCancelButton || 'No, cancel!',
                reverseButtons: true
            }).then(function (result) {
                if (result.isConfirmed || result.value) { doDelete(); }
            });
        } else if (window.confirm('Delete this class?')) {
            doDelete();
        }
    });
})(window.jQuery);