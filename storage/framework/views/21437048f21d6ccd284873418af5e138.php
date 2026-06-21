<?php $__env->startSection('title', 'Students - Federal Polytechnic Bauchi'); ?>
<?php $__env->startSection('page-title', 'Students Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="animate-fade-in">
    <div class="page-header">
        <div>
            <h5>All Students</h5>
            <p>Manage student records and profiles</p>
        </div>
        <a href="<?php echo e(route('students.create')); ?>" class="btn-fpb btn-fpb-success">
            <i class="bi bi-plus-lg"></i> Add New Student
        </a>
    </div>
    <div class="data-table">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>Photo</th><th>Student ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Gender</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <?php if($student->photo): ?>
                                <img src="<?php echo e(asset($student->photo)); ?>" alt="<?php echo e($student->full_name); ?>" class="rounded-circle" style="width: 42px; height: 42px; object-fit: cover;">
                            <?php else: ?>
                                <div class="avatar-circle" style="width: 42px; height: 42px;"><?php echo e(strtoupper(substr($student->first_name, 0, 1))); ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="fw-bold"><?php echo e($student->student_id); ?></td>
                        <td><?php echo e($student->full_name); ?></td>
                        <td><?php echo e($student->email); ?></td>
                        <td><?php echo e($student->phone ?? 'N/A'); ?></td>
                        <td>
                            <span class="badge-fpb badge-active">
                                <i class="bi bi-<?php echo e($student->gender == 'male' ? 'gender-male' : ($student->gender == 'female' ? 'gender-female' : 'circle')); ?>"></i>
                                <?php echo e(ucfirst($student->gender)); ?>

                            </span>
                        </td>
                        <td><span class="badge-fpb badge-<?php echo e($student->status); ?>"><?php echo e(ucfirst($student->status)); ?></span></td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="<?php echo e(route('students.show', $student)); ?>" class="btn-fpb btn-fpb-primary btn-fpb-sm" title="View"><i class="bi bi-eye"></i></a>
                                <a href="<?php echo e(route('students.edit', $student)); ?>" class="btn-fpb btn-fpb-warning btn-fpb-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="<?php echo e(route('students.destroy', $student)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete this student?');">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-fpb btn-fpb-danger btn-fpb-sm" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="8" class="text-center py-5">
                        <i class="bi bi-inbox fs-1 text-muted"></i>
                        <p class="text-muted mt-2">No students found. <a href="<?php echo e(route('students.create')); ?>">Add your first student</a>.</p>
                    </td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="pagination-fpb"><?php echo e($students->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\StudentManagementSystem\resources\views/students/index.blade.php ENDPATH**/ ?>