

<?php $__env->startSection('title', 'Results - Federal Polytechnic Bauchi'); ?>
<?php $__env->startSection('page-title', 'Results Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="animate-fade-in">
    <div class="page-header">
        <div><h5>All Results</h5><p>Manage student academic results</p></div>
        <?php if(Auth::check() && Auth::user()->role == 'admin'): ?>
        <a href="<?php echo e(route('results.create')); ?>" class="btn-fpb btn-fpb-success"><i class="bi bi-plus-lg"></i> Record Result</a>
        <?php endif; ?>
    </div>
    <div class="data-table">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Student</th><th>Course</th><th>CA</th><th>Exam</th><th>Total</th><th>Grade</th><th>Remark</th><th>Session</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $result): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><div class="d-flex align-items-center gap-2"><div class="avatar-circle" style="width:30px;height:30px;font-size:0.7rem;"><?php echo e(strtoupper(substr($result->student->first_name,0,1))); ?></div><span><?php echo e($result->student->full_name); ?></span></div></td>
                        <td><?php echo e($result->course->course_name); ?></td>
                        <td><?php echo e($result->ca_score); ?></td>
                        <td><?php echo e($result->exam_score); ?></td>
                        <td class="fw-bold <?php echo e($result->total_score >= 50 ? 'text-success' : 'text-danger'); ?>"><?php echo e($result->total_score); ?></td>
                        <td><span class="badge-fpb <?php echo e($result->grade=='A' ? 'badge-success' : ($result->grade=='F' ? 'badge-danger' : 'badge-active')); ?>"><?php echo e($result->grade); ?></span></td>
                        <td><?php echo e($result->remark); ?></td>
                        <td><?php echo e($result->session); ?> <?php echo e($result->semester); ?></td>
                        <td><span class="badge-fpb badge-<?php echo e($result->status); ?>"><?php echo e(ucfirst($result->status)); ?></span></td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="<?php echo e(route('results.show', $result)); ?>" class="btn-fpb btn-fpb-primary btn-fpb-sm" title="View"><i class="bi bi-eye"></i></a>
                                <?php if(Auth::check() && Auth::user()->role == 'admin'): ?>
                                <a href="<?php echo e(route('results.edit', $result)); ?>" class="btn-fpb btn-fpb-warning btn-fpb-sm"><i class="bi bi-pencil"></i></a>
                                <form action="<?php echo e(route('results.destroy', $result)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete?');"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><<button type="submit" class="btn-fpb btn-fpb-danger btn-fpb-sm"><i class="bi bi-trash"></i></button></form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="10" class="text-center py-5"><i class="bi bi-inbox fs-1 text-muted"></i><p class="text-muted mt-2">No results found.</p></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="pagination-fpb"><?php echo e($results->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\student-management-system\resources\views/results/index.blade.php ENDPATH**/ ?>