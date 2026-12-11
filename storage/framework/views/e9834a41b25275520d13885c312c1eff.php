
<?php $__env->startSection('title', 'Manage Announcements'); ?>
<?php $__env->startSection('content'); ?>
    <?php if(session('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 border-b flex justify-between items-center bg-gray-50">
            <h2 class="text-xl font-bold text-gray-800">All Announcements</h2>
            <a href="<?php echo e(route('admin.announcements.create')); ?>" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded font-semibold transition shadow-sm">+ New Announcement</a>
        </div>
        <div class="divide-y divide-gray-200">
            <?php $__empty_1 = true; $__currentLoopData = $announcements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $announcement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="p-6 flex justify-between items-start">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800"><?php echo e($announcement->title); ?></h3>
                        <p class="text-sm text-gray-500 mb-2">Audience: <span class="capitalize text-green-600"><?php echo e($announcement->audience); ?></span></p>
                        <p class="text-gray-600"><?php echo e($announcement->body); ?></p>
                    </div>
                    <div class="ml-4">
                        <form action="<?php echo e(route('admin.announcements.destroy', $announcement->id)); ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this announcement?');">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="text-red-500 hover:text-red-700 font-semibold transition">Delete</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="p-6 text-center text-gray-500">No announcements found.</div>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/admin/announcements/index.blade.php ENDPATH**/ ?>