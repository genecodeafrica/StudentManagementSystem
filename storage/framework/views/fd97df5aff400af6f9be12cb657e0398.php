

<?php $__env->startSection('title', 'Academic Transcript - Federal Polytechnic Bauchi'); ?>
<?php $__env->startSection('page-title', 'Academic Transcript'); ?>

<?php $__env->startSection('content'); ?>
<div class="animate-fade-in">
    <div class="form-card mb-4">
        <div class="text-center mb-4">
            <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo" style="width:60px;height:60px;object-fit:contain;">
            <h4 class="fw-bold mt-2" style="color:var(--primary-green);">The Federal Polytechnic, Bauchi</h4>
            <p class="text-muted mb-0">Technology for Self Reliance</p>
            <h5 class="fw-bold mt-3">Academic Transcript</h5>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-md-6"><label class="form-label text-muted">Student Name</label><p class="fw-bold mb-0"><?php echo e(Auth::user()->name); ?></p></div>
            <div class="col-md-6"><label class="form-label text-muted">Email</label><p class="fw-bold mb-0"><?php echo e(Auth::user()->email); ?></p></div>
            <div class="col-md-6"><label class="form-label text-muted">CGPA</label><p class="fw-bold text-success fs-4 mb-0"><?php echo e(number_format($cgpa, 2)); ?></p></div>
            <div class="col-md-6"><label class="form-label text-muted">Total Courses</label><p class="fw-bold mb-0"><?php echo e($results->count()); ?></p></div>
        </div>
    </div>
    <div class="data-table">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Course</th><th>CA</th><th>Exam</th><th>Total</th><th>Grade</th><th>Remark</th><th>Session</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $result): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><div class="fw-bold"><?php echo e($result->course->course_name); ?></div><small class="text-muted"><?php echo e($result->course->course_code); ?></small></td>
                        <td><?php echo e($result->ca_score); ?></td>
                        <td><?php echo e($result->exam_score); ?></td>
                        <td class="fw-bold <?php echo e($result->total_score >= 50 ? 'text-success' : 'text-danger'); ?>"><?php echo e($result->total_score); ?></td>
                        <td><span class="badge-fpb <?php echo e($result->grade=='A' ? 'badge-success' : ($result->grade=='F' ? 'badge-danger' : 'badge-active')); ?>"><?php echo e($result->grade); ?></span></td>
                        <td><?php echo e($result->remark); ?></td>
                        <td><?php echo e($result->session); ?> <?php echo e($result->semester); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7" class="text-center py-5 text-muted">No published results found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\student-management-system\resources\views/results/transcript.blade.php ENDPATH**/ ?>