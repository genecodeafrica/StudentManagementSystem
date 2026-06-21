<?php $__env->startSection('title', 'Enrollments - Federal Polytechnic Bauchi'); ?>
<?php $__env->startSection('page-title', 'Enrollments Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="animate-fade-in">
    <div class="page-header">
        <div><h5>All Enrollments</h5><p>Manage student course enrollments</p></div>
        <a href="<?php echo e(route('enrollments.create')); ?>" class="btn-fpb btn-fpb-success"><i class="bi bi-plus-lg"></i> New Enrollment</a>
    </div>
    <div class="data-table">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Student</th><th>Course</th><th>Teacher</th><th>Enrollment Date</th><th>Status</th><th>Grade</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $enrollments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $enrollment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle" style="width: 35px; height: 35px; font-size: 0.75rem;"><?php echo e(strtoupper(substr($enrollment->student->first_name, 0, 1))); ?></div>
                                <div><div class="fw-bold"><?php echo e($enrollment->student->full_name); ?></div><small class="text-muted"><?php echo e($enrollment->student->student_id); ?></small></div>
                            </div>
                        </td>
                        <td><div class="fw-bold"><?php echo e($enrollment->course->course_name); ?></div><small class="text-muted"><?php echo e($enrollment->course->course_code); ?></small></td>
                        <td><?php echo e($enrollment->course->teacher ? $enrollment->course->teacher->full_name : 'N/A'); ?></td>
                        <td><?php echo e($enrollment->enrollment_date->format('M d, Y')); ?></td>
                        <td><span class="badge-fpb badge-<?php echo e($enrollment->status); ?>"><?php echo e(ucfirst($enrollment->status)); ?></span></td>
                        <td>
                            <?php if($enrollment->grade): ?>
                                <span class="fw-bold <?php echo e($enrollment->grade >= 70 ? 'text-success' : ($enrollment->grade >= 50 ? 'text-warning' : 'text-danger')); ?>"><?php echo e($enrollment->grade); ?>%</span>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="<?php echo e(route('enrollments.show', $enrollment)); ?>" class="btn-fpb btn-fpb-primary btn-fpb-sm" title="View"><i class="bi bi-eye"></i></a>
                                <a href="<?php echo e(route('enrollments.edit', $enrollment)); ?>" class="btn-fpb btn-fpb-warning btn-fpb-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="<?php echo e(route('enrollments.destroy', $enrollment)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete this enrollment?');">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-fpb btn-fpb-danger btn-fpb-sm" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7" class="text-center py-5"><i class="bi bi-inbox fs-1 text-muted"></i><p class="text-muted mt-2">No enrollments found. <a href="<?php echo e(route('enrollments.create')); ?>">Create your first enrollment</a>.</p></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="pagination-fpb"><?php echo e($enrollments->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\StudentManagementSystem\resources\views/enrollments/index.blade.php ENDPATH**/ ?>