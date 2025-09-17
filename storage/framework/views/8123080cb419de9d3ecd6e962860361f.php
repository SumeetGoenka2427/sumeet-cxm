<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Survey CXM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
</head>

<body>
    <div class="d-flex justify-content-start align-items-center vh-100"
    style="background-image: url('<?php echo e(asset('dashboard-img/bg-img.jpg')); ?>'); background-size: cover;
    background-position: center right;
    background-repeat: no-repeat;">

        <div class="card p-4 shadow-sm m-5" style="width: 420px;margin-left: 140px !important;">
            <h4 class="text-center mb-4">Login</h4>

            <?php if(session('error')): ?>
                <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
            <?php endif; ?>

            <form action="<?php echo e(route('login.submit')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label class="mb-2 fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control" style="height: 40px;border-radius: 5px;font-size: 14px;" required>
                </div>
                <div class="mb-3">
                    <label class="mb-2 fw-semibold">Password</label>
                    <div class="input-group">
                        <input type="password" id="password" name="password" class="form-control" required style="height: 40px;border-radius: 5px 0 0 5px;font-size: 14px;border-right: 0 ;">
                        <button type="button" class="btn btn-outline-secondary text-secondary rounded-end-0" style="background-color: #e8f0fe;border: 1px solid #dee2e6 !important;border-left: 0 ;

                        ;" onclick="togglePassword()">
                            <i id="eyeIcon" class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="form-check my-4">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember">Remember Me</label>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2">Login</button>
            </form>
        </div>

    </div>
    <script>
        function togglePassword() {
            const passwordField = document.getElementById("password");
            const eyeIcon = document.getElementById("eyeIcon");

            if (passwordField.type === "password") {
                passwordField.type = "text";
                eyeIcon.classList.replace("bi-eye", "bi-eye-slash");
            } else {
                passwordField.type = "password";
                eyeIcon.classList.replace("bi-eye-slash", "bi-eye");
            }
        }
    </script>

</body>

</html>
<?php /**PATH C:\laragon\www\surveyCXM\resources\views/auth/login.blade.php ENDPATH**/ ?>