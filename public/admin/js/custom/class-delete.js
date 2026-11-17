/* CEF LMS - shared delete confirmation. */
(function ($) {
    'use strict';
    if (!$) { return; }
    $(document).on('click', '.deleteItem', function (event) {
        event.preventDefault();
        var formId = $(this).attr('data-formid') || $(this).data('formid');
        var $form = $('#' + formId);
        if (!$form.length) { return; }
        var confirmText = window.deleteConfirmButton || 'Yes, Delete It!';
        if (window.Swal) {
            Swal.fire({
                title: window.deleteConfirmTitle || 'Are you sure?',
                text: window.deleteConfirmText || 'You will not be able to revert this!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: confirmText,
                cancelButtonText: window.deleteCancelButton || 'No, cancel!',
                reverseButtons: true
            }).then(function (result) {
                if (result.isConfirmed || result.value) { $form.trigger('submit'); }
            });
        } else if (window.confirm(confirmText)) {
            $form.trigger('submit');
        }
    });
})(window.jQuery);
