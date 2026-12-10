

<?php $__env->startSection('title', 'My Children'); ?>

<?php $__env->startSection('content'); ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php $__empty_1 = true; $__currentLoopData = $children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-white rounded-lg shadow-md border-t-4 border-blue-500 p-6">
                <h3 class="text-2xl font-bold text-gray-800 mb-1"><?php echo e($child->first_name); ?> <?php echo e($child->last_name); ?></h3>
                <p class="text-gray-500 mb-4">Admission No: <?php echo e($child->admission_no); ?></p>
                
                <div class="bg-blue-50 p-4 rounded-lg mb-4">
                    <p class="text-sm text-gray-600">Class</p>
                    <p class="text-lg font-semibold text-blue-800"><?php echo e($child->classRoom ? $child->classRoom->name : 'No Class Assigned'); ?></p>
                </div>

                <div class="flex space-x-3 mt-4">
                    <a href="#" class="flex-1 bg-blue-600 text-white text-center py-2 rounded font-semibold">View Results</a>
                    <a href="#" class="flex-1 bg-green-600 text-white text-center py-2 rounded font-semibold">Attendance</a>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-span-3 text-center py-12">
                <p class="text-gray-500 text-xl">No children linked to your account.</p>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.portal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/portal/index.blade.php ENDPATH**/ ?>