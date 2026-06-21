<?php $__env->startSection('title', 'Course Details - Federal Polytechnic Bauchi'); ?>
<?php $__env->startSection('page-title', 'Course Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="animate-fade-in">
    <div class="row">
        <div class="col-lg-4">
            <div class="form-card">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 60px; height: 60px; font-size: 1.5rem; background: linear-gradient(135deg, var(--primary-green), var(--accent-green));">
                        <i class="bi bi-book-fill"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0"><?php echo e($course->course_name); ?></h4>
                        <p class="text-muted mb-0"><?php echo e($course->course_code); ?></p>
                    </div>
                </div>
                <span class="badge-fpb badge-<?php echo e($course->status); ?> mb-3 d-inline-block"><?php echo e(ucfirst($course->status)); ?></span>
                <div class="mt-3">
                    <div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-person-workspace text-success"></i><span><strong>Teacher:</strong> <?php echo e($course->teacher ? $course->teacher->full_name : 'Not assigned'); ?></span></div>
                    <div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-award text-success"></i><span><strong>Credits:</strong> <?php echo e($course->credits); ?></span></div>
                    <div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-clock text-success"></i><span><strong>Duration:</strong> <?php echo e($course->duration_weeks); ?> weeks</span></div>
                    <div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-currency-dollar text-success"></i><span><strong>Fee:</strong> ₦<?php echo e(number_format($course->fee, 2)); ?></span></div>
                </div>
                <?php if($course->description): ?>
                <div class="mt-3 pt-3 border-top">
                    <h6 class="fw-bold">Description</h6>
                    <p class="text-muted mb-0"><?php echo e($course->description); ?></p>
                </div>
                <?php endif; ?>
                <div class="d-flex gap-2 mt-4 pt-3 border-top">
                    <a href="<?php echo e(route('courses.edit', $course)); ?>" class="btn-fpb btn-fpb-warning w-100"><i class="bi bi-pencil"></i> Edit</a>
                    <a href="<?php echo e(route('courses.index')); ?>" class="btn-fpb btn-fpb-primary w-100"><i class="bi bi-arrow-left"></i> Back</a>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="data-table">
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold" style="color: var(--primary-green);"><i class="bi bi-people-fill me-2"></i>Enrolled Students</h5>
                    <span class="badge-fpb badge-active"><?php echo e($course->enrollments->count()); ?> Total</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Student ID</th><th>Name</th><th>Enrollment Date</th><th>Status</th><th>Grade</th></tr></thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $course->enrollments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $enrollment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="fw-bold"><?php echo e($enrollment->student->student_id); ?></td>
                                <td><?php echo e($enrollment->student->full_name); ?></td>
                                <td><?php echo e($enrollment->enrollment_date->format('M d, Y')); ?></td>
                                <td><span class="badge-fpb badge-<?php echo e($enrollment->status); ?>"><?php echo e(ucfirst($enrollment->status)); ?></span></td>
                                <td>
                                    <?php if($enrollment->grade): ?>
                                        <span class="fw-bold <?php echo e($enrollment->grade >= 70 ? 'text-success' : ($enrollment->grade >= 50 ? 'text-warning' : 'text-danger')); ?>"><?php echo e($enrollment->grade); ?>%</span>
                                    <?php else: ?>
                                        <span class="text-muted">Not graded</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted">No students enrolled yet</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\StudentManagementSystem\resources\views/courses/show.blade.php ENDPATH**/ ?>