<?php if(session('success')): ?>
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div class="toast show bg-success" data-bs-delay="5000" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto text-white">Success</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"
                    aria-label="Close"></button>
            </div>
            <div class="toast-body">
                <?php echo e(session('success')); ?>

            </div>
        </div>
    </div>
<?php endif; ?>

<?php if(session('error')): ?>
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div class="toast show bg-danger" data-bs-delay="5000" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto text-white">Error</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"
                    aria-label="Close"></button>
            </div>
            <div class="toast-body">
                <?php echo e(session('error')); ?>

            </div>
        </div>
    </div>
<?php endif; ?>

<?php if(session('warning')): ?>
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div class="toast show bg-warning" data-bs-delay="5000" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto text-dark">Warning</strong>
                <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="toast"
                    aria-label="Close"></button>
            </div>
            <div class="toast-body">
                <?php echo e(session('warning')); ?>

            </div>
        </div>
    </div>
<?php endif; ?>

<?php if(session('info')): ?>
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div class="toast show bg-info" data-bs-delay="5000" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto text-white">Info</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"
                    aria-label="Close"></button>
            </div>
            <div class="toast-body">
                <?php echo e(session('info')); ?>

            </div>
        </div>
    </div>
<?php endif; ?>


<script>
    window.addEventListener('toast', event => {
        const {
            type = 'info', message = ''
        } = event.detail || {};
        if (typeof toastr !== 'undefined') {
            toastr[type](message);
        }
    });
</script>
<?php /**PATH C:\laragon\www\surveyCXM\resources\views/layouts/toasts.blade.php ENDPATH**/ ?>