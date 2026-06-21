<?php $__env->startSection('title', 'Teachers - Federal Polytechnic Bauchi'); ?>
<?php $__env->startSection('page-title', 'Teachers Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="animate-fade-in">
    <div class="page-header">
        <div><h5>All Teachers</h5><p>Manage teacher profiles and assignments</p></div>
        <a href="<?php echo e(route('teachers.create')); ?>" class="btn-fpb btn-fpb-success"><i class="bi bi-plus-lg"></i> Add New Teacher</a>
    </div>
    <div class="data-table">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Teacher ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Qualification</th><th>Specialization</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="fw-bold"><?php echo e($teacher->teacher_id); ?></td>
                        <td><?php echo e($teacher->full_name); ?></td>
                        <td><?php echo e($teacher->email); ?></td>
                        <td><?php echo e($teacher->phone ?? 'N/A'); ?></td>
                        <td><?php echo e($teacher->qualification); ?></td>
                        <td><?php echo e($teacher->specialization); ?></td>
                        <td><span class="badge-fpb badge-<?php echo e($teacher->status); ?>"><?php echo e(ucfirst(str_replace('_', ' ', $teacher->status))); ?></span></td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="<?php echo e(route('teachers.show', $teacher)); ?>" class="btn-fpb btn-fpb-primary btn-fpb-sm" title="View"><i class="bi bi-eye"></i></a>
                                <a href="<?php echo e(route('teachers.edit', $teacher)); ?>" class="btn-fpb btn-fpb-warning btn-fpb-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="<?php echo e(route('teachers.destroy', $teacher)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete this teacher?');">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-fpb btn-fpb-danger btn-fpb-sm" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="8" class="text-center py-5"><i class="bi bi-inbox fs-1 text-muted"></i><p class="text-muted mt-2">No teachers found. <a href="<?php echo e(route('teachers.create')); ?>">Add your first teacher</a>.</p></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="pagination-fpb"><?php echo e($teachers->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\StudentManagementSystem\resources\views/teachers/index.blade.php ENDPATH**/ ?>