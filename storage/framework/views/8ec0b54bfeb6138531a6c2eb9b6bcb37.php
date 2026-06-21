<?php $__env->startSection('title', 'Payments - Federal Polytechnic Bauchi'); ?>
<?php $__env->startSection('page-title', 'Payments Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="animate-fade-in">
    <div class="page-header">
        <div><h5>All Payments</h5><p>Manage student fee payments</p></div>
        <a href="<?php echo e(route('payments.create')); ?>" class="btn-fpb btn-fpb-success"><i class="bi bi-plus-lg"></i> Record Payment</a>
    </div>
    <div class="data-table">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Payment ID</th><th>Student</th><th>Course</th><th>Amount</th><th>Date</th><th>Method</th><th>Type</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="fw-bold"><?php echo e($payment->payment_id); ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle" style="width: 30px; height: 30px; font-size: 0.7rem;"><?php echo e(strtoupper(substr($payment->student->first_name, 0, 1))); ?></div>
                                <span><?php echo e($payment->student->full_name); ?></span>
                            </div>
                        </td>
                        <td><?php echo e($payment->enrollment->course->course_name); ?></td>
                        <td class="fw-bold text-success">₦<?php echo e(number_format($payment->amount, 2)); ?></td>
                        <td><?php echo e($payment->payment_date->format('M d, Y')); ?></td>
                        <td><?php echo e(ucfirst(str_replace('_', ' ', $payment->payment_method))); ?></td>
                        <td><?php echo e(ucfirst($payment->payment_type)); ?></td>
                        <td><span class="badge-fpb badge-<?php echo e($payment->status); ?>"><?php echo e(ucfirst($payment->status)); ?></span></td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="<?php echo e(route('payments.show', $payment)); ?>" class="btn-fpb btn-fpb-primary btn-fpb-sm" title="View"><i class="bi bi-eye"></i></a>
                                <a href="<?php echo e(route('payments.edit', $payment)); ?>" class="btn-fpb btn-fpb-warning btn-fpb-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="<?php echo e(route('payments.destroy', $payment)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete this payment?');">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-fpb btn-fpb-danger btn-fpb-sm" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="9" class="text-center py-5"><i class="bi bi-inbox fs-1 text-muted"></i><p class="text-muted mt-2">No payments found. <a href="<?php echo e(route('payments.create')); ?>">Record your first payment</a>.</p></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="pagination-fpb"><?php echo e($payments->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\StudentManagementSystem\resources\views/payments/index.blade.php ENDPATH**/ ?>