

<?php $__env->startSection('title', 'Photo Gallery'); ?>

<?php $__env->startSection('content'); ?>
    <section class="w-full px-10 py-20 bg-white">
        <div class="border-l-4 border-green pl-5 mb-8">
            <p class="text-green text-sm font-bold tracking-[0.3em] uppercase mb-2">Campus Life</p>
            <h1 class="font-serif text-5xl font-bold text-navy leading-tight">Photo Gallery</h1>
        </div>

        <p class="text-gray-700 text-lg leading-relaxed max-w-3xl mb-10">
            A visual journey through life at <?php echo e(config('app.school.name')); ?> — our campus, our students, our proud moments.
        </p>

        
        <div class="flex flex-wrap gap-3 mb-12">
            <button class="px-5 py-2 rounded-full text-sm font-semibold bg-navy text-white">All Photos</button>
            <button class="px-5 py-2 rounded-full text-sm font-semibold bg-gray-100 text-navy hover:bg-gray-200">Campus &amp; Facilities</button>
            <button class="px-5 py-2 rounded-full text-sm font-semibold bg-gray-100 text-navy hover:bg-gray-200">Boarding Houses</button>
            <button class="px-5 py-2 rounded-full text-sm font-semibold bg-gray-100 text-navy hover:bg-gray-200">Student Life</button>
            <button class="px-5 py-2 rounded-full text-sm font-semibold bg-gray-100 text-navy hover:bg-gray-200">Events &amp; Ceremonies</button>
            <button class="px-5 py-2 rounded-full text-sm font-semibold bg-gray-100 text-navy hover:bg-gray-200">Sports</button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            <?php $__empty_1 = true; $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden group">
                    <img src="<?php echo e(asset($image->image_path)); ?>" alt="<?php echo e($image->title); ?>" class="w-full h-64 object-cover group-hover:scale-105 transition duration-500">
                    <?php if($image->title): ?>
                        <div class="p-4 text-center">
                            <h3 class="font-bold text-navy"><?php echo e($image->title); ?></h3>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-span-3 text-center py-12 text-gray-500">No photos in the gallery yet.</div>
            <?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/public/gallery.blade.php ENDPATH**/ ?>