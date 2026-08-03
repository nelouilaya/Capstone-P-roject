<!-- SweetAlert CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- SweetAlert CDN -->

<!-- SweetAlert -->
<?php if (isset($_SESSION["alert-status"]) && $_SESSION["alert-status"] !== ""): ?>
    <script>
        const notification = <?php echo $_SESSION["alert-status"]; ?>;
        Swal.fire({
            icon: notification.icon || 'info',
            title: notification.title || '',
            text: notification.message || '',
            showConfirmButton: false,
            timer: 3000
        });
    </script>

    <?php unset($_SESSION["alert-status"]); ?>
<?php endif; ?>
<!-- SweetAlert -->

<!-- Confirm Action 1 -->
<script>
    function confirmAction(event, formElement, formId, title, icon, message, confirmButtonTitle, confirmButtonBgColor) {

        const form = document.getElementById(formId);

        if (!formElement.checkValidity()) {
            formElement.reportValidity();
            return;
        }

        event.preventDefault();

        Swal.fire({
            title: title,
            text: message,
            icon: icon,
            showCancelButton: true,
            confirmButtonText: confirmButtonTitle,
            cancelButtonText: 'Cancel',
            confirmButtonColor: confirmButtonBgColor,
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.isConfirmed) {
                formElement.submit();
            }
        });

        return false;
    }
</script>

<!-- Confirm Action 2 -->
<script>
function confirmAction2(event, element, title, icon, message, confirmButtonText, confirmButtonColor) {
    event.preventDefault(); // stop the link from navigating immediately

    const href = element.getAttribute('href'); // get the URL from the <a>

    Swal.fire({
        title: title,
        text: message,
        icon: icon,
        showCancelButton: true,
        confirmButtonText: confirmButtonText,
        cancelButtonText: 'Cancel',
        confirmButtonColor: confirmButtonColor,
        cancelButtonColor: '#6c757d'
    }).then((result) => {
        if (result.isConfirmed) {
            // redirect to the URL (GET request)
            window.location.href = href;
        }
    });
}
</script>

