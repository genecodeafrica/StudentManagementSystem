<?php $__env->startSection('title', 'Teacher Dashboard - Federal Polytechnic Bauchi'); ?>
<?php $__env->startSection('page-title', 'Teacher Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="animate-fade-in">
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card primary">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">My Courses</div>
                        <div class="stat-value"><?php echo e($courses_count ?? 0); ?></div>
                    </div>
                    <i class="bi bi-book-fill stat-icon text-success"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card success">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Students</div>
                        <div class="stat-value"><?php echo e($students_count ?? 0); ?></div>
                    </div>
                    <i class="bi bi-people-fill stat-icon text-success"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card info">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Active Enrollments</div>
                        <div class="stat-value"><?php echo e($enrollments_count ?? 0); ?></div>
                    </div>
                    <i class="bi bi-journal-check stat-icon text-primary"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="data-table">
        <div class="p-3 border-bottom">
            <h5 class="mb-0 fw-bold" style="color: var(--primary-green);"><i class="bi bi-book-fill me-2"></i>My Assigned Courses</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Course Code</th><th>Course Name</th><th>Credits</th><th>Duration</th><th>Students</th><th>Status</th></tr></thead>
                <tbody>
                    <tr><td colspan="6" class="text-center py-4 text-muted">No courses assigned yet. Contact admin.</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\StudentManagementSystem\resources\views/teacher/dashboard.blade.php ENDPATH**/ ?>