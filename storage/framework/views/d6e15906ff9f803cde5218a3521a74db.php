

<?php $__env->startSection('title', 'Gallery'); ?>

<?php $__env->startSection('content'); ?>
    <div class="bg-brand-light py-16">
        <div class="max-w-6xl mx-auto px-6">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">School Gallery</h1>
            <p class="text-lg text-gray-600">Take a look at life at Unity JHS.</p>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-6 py-16">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            <?php $__empty_1 = true; $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden group">
                    <img src="<?php echo e(asset($image->image_path)); ?>" alt="<?php echo e($image->title); ?>" class="w-full h-64 object-cover group-hover:scale-105 transition duration-500">
                    <?php if($image->title): ?>
                        <div class="p-4 text-center">
                            <h3 class="font-bold text-gray-800"><?php echo e($image->title); ?></h3>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-span-3 text-center py-12 text-gray-500">
                    No photos available in the gallery yet.
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/public/gallery.blade.php ENDPATH**/ ?>