
<?php $__env->startSection('content'); ?>
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900">School Announcements</h1>
        <p class="text-gray-500 mt-1">Stay updated with the latest news.</p>
    </div>

    <div class="space-y-4">
        <?php $__empty_1 = true; $__currentLoopData = $announcements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $announcement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 border-l-4 border-brand">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="text-xl font-bold text-gray-900"><?php echo e($announcement->title); ?></h3>
                    <span class="bg-gray-100 text-gray-600 text-xs font-semibold px-3 py-1 rounded-full">
                        <?php echo e($announcement->published_at ? $announcement->published_at->format('M j, Y') : 'Recent'); ?>

                    </span>
                </div>
                <p class="text-gray-600 leading-relaxed"><?php echo e($announcement->body); ?></p>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="bg-white p-12 rounded-xl shadow-sm border border-gray-100 text-center text-gray-400">
                No announcements at this time.
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.portal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/portal/announcements.blade.php ENDPATH**/ ?>