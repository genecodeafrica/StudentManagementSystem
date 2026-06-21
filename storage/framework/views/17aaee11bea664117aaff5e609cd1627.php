<?php $__env->startSection('title', 'Register - Federal Polytechnic Bauchi'); ?>
<?php $__env->startSection('page-title', 'Register'); ?>

<?php $__env->startSection('content'); ?>
<div class="animate-fade-in">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="form-card text-center">
                <div class="mb-4">
                    <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo" style="width: 80px; height: 80px; object-fit: contain;">
                </div>
                <h4 class="fw-bold mb-1" style="color: var(--primary-green);">Create Account</h4>
                <p class="text-muted mb-4">Register as Student, Teacher, or Admin</p>

                <?php if($errors->any()): ?>
                    <div class="alert-fpb alert-fpb-danger mb-3">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <?php echo e($errors->first()); ?>

                    </div>
                <?php endif; ?>

                <form action="<?php echo e(route('register')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3 text-start">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control-fpb w-100" value="<?php echo e(old('name')); ?>" placeholder="Enter your full name" required>
                    </div>
                    <div class="mb-3 text-start">
                        <label class="form-label">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control-fpb w-100" value="<?php echo e(old('email')); ?>" placeholder="Enter your email" required>
                    </div>
                    <div class="mb-3 text-start">
                        <label class="form-label">Account Type <span class="text-danger">*</span></label>
                        <select name="role" class="form-control-fpb w-100" required>
                            <option value="">Select Account Type</option>
                            <option value="student" <?php echo e(old('role') == 'student' ? 'selected' : ''); ?>>Student</option>
                            <option value="teacher" <?php echo e(old('role') == 'teacher' ? 'selected' : ''); ?>>Teacher</option>
                            <option value="admin" <?php echo e(old('role') == 'admin' ? 'selected' : ''); ?>>Administrator</option>
                        </select>
                    </div>
                    <div class="mb-3 text-start">
                        <label class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control-fpb w-100" placeholder="Minimum 6 characters" required>
                    </div>
                    <div class="mb-3 text-start">
                        <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control-fpb w-100" placeholder="Confirm your password" required>
                    </div>
                    <button type="submit" class="btn-fpb btn-fpb-success w-100 mb-3">
                        <i class="bi bi-person-plus"></i> Create Account
                    </button>
                    <p class="text-muted mb-0" style="font-size: 0.85rem;">
                        Already have an account? <a href="<?php echo e(route('login')); ?>" style="color: var(--primary-green); font-weight: 600;">Sign in here</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\StudentManagementSystem\resources\views/auth/register.blade.php ENDPATH**/ ?>