<!-- Error container for student form -->
<div id="student-errors" style="<?php echo e(session('active_form', 'student') === 'student' && $errors->any() ? 'display:block' : 'display:none'); ?>">
    <?php if(session('active_form', 'student') === 'student' && $errors->any()): ?>
        <div class="alert alert-danger">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>
</div>

<!-- Error container for teacher form -->
<div id="teacher-errors" style="<?php echo e(session('active_form') === 'teacher' && $errors->any() ? 'display:block' : 'display:none'); ?>">
    <?php if(session('active_form') === 'teacher' && $errors->any()): ?>
        <div class="alert alert-danger">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>
</div><?php /**PATH /home/obaid/lms2/lms-backend/resources/views/frontend/auth/signup/partials/errors.blade.php ENDPATH**/ ?>