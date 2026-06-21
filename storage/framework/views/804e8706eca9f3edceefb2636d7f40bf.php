

<?php $__env->startSection('title', 'Record Result - Federal Polytechnic Bauchi'); ?>
<?php $__env->startSection('page-title', 'Record New Result'); ?>

<?php $__env->startSection('content'); ?>
<div class="animate-fade-in">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="form-card">
                <div class="d-flex align-items-center gap-2 mb-4">
                    <a href="<?php echo e(route('results.index')); ?>" class="btn-fpb btn-fpb-primary btn-fpb-sm"><i class="bi bi-arrow-left"></i> Back</a>
                    <h5 class="mb-0 fw-bold" style="color: var(--primary-green);">Result Information</h5>
                </div>
                <form action="<?php echo e(route('results.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Student <span class="text-danger">*</span></label>
                            <select name="student_id" class="form-control-fpb w-100" required>
                                <option value="">Select Student</option>
                                <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($student->id); ?>" <?php echo e(old('student_id')==$student->id ? 'selected' : ''); ?>><?php echo e($student->full_name); ?> (<?php echo e($student->student_id); ?>)</option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Course <span class="text-danger">*</span></label>
                            <select name="course_id" class="form-control-fpb w-100" required>
                                <option value="">Select Course</option>
                                <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($course->id); ?>" <?php echo e(old('course_id')==$course->id ? 'selected' : ''); ?>><?php echo e($course->course_name); ?> (<?php echo e($course->course_code); ?>)</option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Enrollment ID <span class="text-danger">*</span></label>
                            <input type="number" name="enrollment_id" class="form-control-fpb w-100" value="<?php echo e(old('enrollment_id')); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">CA Score (Max 40) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="ca_score" class="form-control-fpb w-100" value="<?php echo e(old('ca_score')); ?>" min="0" max="40" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Exam Score (Max 60) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="exam_score" class="form-control-fpb w-100" value="<?php echo e(old('exam_score')); ?>" min="0" max="60" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Semester <span class="text-danger">*</span></label>
                            <select name="semester" class="form-control-fpb w-100" required>
                                <option value="First" <?php echo e(old('semester')=='First' ? 'selected' : ''); ?>>First Semester</option>
                                <option value="Second" <?php echo e(old('semester')=='Second' ? 'selected' : ''); ?>>Second Semester</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Academic Session <span class="text-danger">*</span></label>
                            <input type="text" name="session" class="form-control-fpb w-100" value="<?php echo e(old('session', '2024/2025')); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-control-fpb w-100" required>
                                <option value="draft" <?php echo e(old('status')=='draft' ? 'selected' : ''); ?>>Draft</option>
                                <option value="published" <?php echo e(old('status')=='published' ? 'selected' : ''); ?>>Published</option>
                                <option value="locked" <?php echo e(old('status')=='locked' ? 'selected' : ''); ?>>Locked</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Comments</label>
                            <textarea name="comments" class="form-control-fpb w-100" rows="3"><?php echo e(old('comments')); ?></textarea>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4 pt-3 border-top">
                        <button type="submit" class="btn-fpb btn-fpb-success"><i class="bi bi-check-lg"></i> Save Result</button>
                        <a href="<?php echo e(route('results.index')); ?>" class="btn-fpb btn-fpb-primary"><i class="bi bi-x-lg"></i> Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\student-management-system\resources\views/results/create.blade.php ENDPATH**/ ?>