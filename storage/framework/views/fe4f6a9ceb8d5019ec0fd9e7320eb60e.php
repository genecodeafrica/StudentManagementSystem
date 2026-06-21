<?php $__env->startSection('title', 'Courses - Federal Polytechnic Bauchi'); ?>
<?php $__env->startSection('page-title', 'Courses Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="animate-fade-in">
    <div class="page-header">
        <div><h5>All Courses</h5><p>Manage courses and curriculum</p></div>
        <?php if(Auth::check() && Auth::user()->role == 'admin'): ?>
        <a href="<?php echo e(route('courses.create')); ?>" class="btn-fpb btn-fpb-success"><i class="bi bi-plus-lg"></i> Add New Course</a>
        <?php endif; ?>
    </div>
    <div class="data-table">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Course Code</th><th>Course Name</th><th>Teacher</th><th>Credits</th><th>Duration</th><th>Fee</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="fw-bold"><?php echo e($course->course_code); ?></td>
                        <td><?php echo e($course->course_name); ?></td>
                        <td>
                            <?php if($course->teacher): ?>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-circle" style="width: 30px; height: 30px; font-size: 0.7rem;"><?php echo e(strtoupper(substr($course->teacher->first_name, 0, 1))); ?></div>
                                    <span><?php echo e($course->teacher->full_name); ?></span>
                                </div>
                            <?php else: ?>
                                <span class="text-muted">Not assigned</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($course->credits); ?></td>
                        <td><?php echo e($course->duration_weeks); ?> weeks</td>
                        <td class="fw-bold">₦<?php echo e(number_format($course->fee, 2)); ?></td>
                        <td><span class="badge-fpb badge-<?php echo e($course->status); ?>"><?php echo e(ucfirst($course->status)); ?></span></td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="<?php echo e(route('courses.show', $course)); ?>" class="btn-fpb btn-fpb-primary btn-fpb-sm" title="View"><i class="bi bi-eye"></i></a>
                                <?php if(Auth::check() && Auth::user()->role == 'admin'): ?>
                                <a href="<?php echo e(route('courses.edit', $course)); ?>" class="btn-fpb btn-fpb-warning btn-fpb-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="<?php echo e(route('courses.destroy', $course)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete this course?');">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-fpb btn-fpb-danger btn-fpb-sm" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="8" class="text-center py-5"><i class="bi bi-inbox fs-1 text-muted"></i><p class="text-muted mt-2">No courses found. <?php if(Auth::check() && Auth::user()->role == 'admin'): ?><<a href="<?php echo e(route('courses.create')); ?>">Add your first course</a>.<?php endif; ?></p></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="pagination-fpb"><?php echo e($courses->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\StudentManagementSystem\resources\views/courses/index.blade.php ENDPATH**/ ?>