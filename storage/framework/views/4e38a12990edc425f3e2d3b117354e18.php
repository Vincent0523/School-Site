

<?php $__env->startSection('title', 'Select Class for Attendance'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Mark Attendance</h2>
        <p class="text-gray-500">Select a class to take attendance for today.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php $__empty_1 = true; $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-white rounded-lg shadow-md border-t-4 border-green-600 p-6">
                <h3 class="text-2xl font-bold text-gray-800 mb-1"><?php echo e($class->name); ?></h3>
                <p class="text-gray-500 mb-4">Level: <?php echo e($class->level); ?></p>
                
                <div class="bg-green-50 p-4 rounded-lg mb-4">
                    <p class="text-sm text-gray-600">Total Students</p>
                    <p class="text-lg font-semibold text-green-800"><?php echo e($class->students_count); ?></p>
                </div>

                <a href="<?php echo e(route('teacher.attendance.mark', $class->id)); ?>" class="block w-full bg-green-600 hover:bg-green-700 text-white text-center py-2 rounded font-semibold transition">
                    Take Attendance &rarr;
                </a>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-span-3 text-center py-12">
                <p class="text-gray-500 text-xl">You have not been assigned to any classes yet.</p>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.teacher', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/teacher/attendance/index.blade.php ENDPATH**/ ?>