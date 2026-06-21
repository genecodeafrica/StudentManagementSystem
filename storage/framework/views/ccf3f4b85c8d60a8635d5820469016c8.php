<?php $__env->startSection('title', 'Login - Federal Polytechnic Bauchi'); ?>
<?php $__env->startSection('page-title', 'Login'); ?>

<?php $__env->startSection('content'); ?>
<div class="animate-fade-in">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="form-card text-center">
                <div class="mb-4">
                    <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo" style="width: 80px; height: 80px; object-fit: contain;">
                </div>
                <h4 class="fw-bold mb-1" style="color: var(--primary-green);">Welcome Back</h4>
                <p class="text-muted mb-4">Sign in to your account</p>

                <?php if($errors->any()): ?>
                    <div class="alert-fpb alert-fpb-danger mb-3">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <?php echo e($errors->first()); ?>

                    </div>
                <?php endif; ?>

                <form action="<?php echo e(route('login')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3 text-start">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control-fpb w-100" value="<?php echo e(old('email')); ?>" placeholder="Enter your email" required>
                    </div>
                    <div class="mb-3 text-start">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control-fpb w-100" placeholder="Enter your password" required>
                    </div>
                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <div class="form-check">
                            <input type="checkbox" name="remember" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember" style="font-size: 0.85rem;">Remember me</label>
                        </div>
                    </div>
                    <button type="submit" class="btn-fpb btn-fpb-success w-100 mb-3">
                        <i class="bi bi-box-arrow-in-right"></i> Sign In
                    </button>
                    <p class="text-muted mb-0" style="font-size: 0.85rem;">
                        Don't have an account? <a href="<?php echo e(route('register')); ?>" style="color: var(--primary-green); font-weight: 600;">Register here</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\student-management-system\resources\views/auth/login.blade.php ENDPATH**/ ?>