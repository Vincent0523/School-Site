

<?php $__env->startSection('title', 'Campus Life'); ?>

<?php $__env->startSection('content'); ?>
    <section class="w-full px-10 py-20 bg-white">
        <div class="border-l-4 border-green pl-5 mb-10">
            <p class="text-green text-sm font-bold tracking-[0.3em] uppercase mb-2">Campus Life</p>
            <h1 class="font-serif text-5xl font-bold text-navy leading-tight">Life at <?php echo e(config('app.school.name')); ?></h1>
        </div>

        <p class="text-gray-700 text-lg leading-relaxed max-w-3xl mb-12">
            A vibrant boarding and day school community with modern facilities, dormitories, labs, and a rich student life.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <a href="<?php echo e(url('/campus/boarding')); ?>" class="bg-gray-50 rounded-2xl border border-gray-100 border-t-4 border-green p-8 hover:shadow-md transition">
                <div class="text-4xl mb-4">🏠</div>
                <h3 class="font-serif text-2xl font-bold text-navy mb-2">Boarding Houses</h3>
                <p class="text-gray-600 leading-relaxed">Safe, well-managed dormitory facilities for boarding students.</p>
            </a>
            <a href="<?php echo e(url('/campus/clubs')); ?>" class="bg-gray-50 rounded-2xl border border-gray-100 border-t-4 border-green p-8 hover:shadow-md transition">
                <div class="text-4xl mb-4">🎭</div>
                <h3 class="font-serif text-2xl font-bold text-navy mb-2">Clubs &amp; Societies</h3>
                <p class="text-gray-600 leading-relaxed">Academic, cultural, religious and service clubs that enrich student life.</p>
            </a>
            <a href="<?php echo e(url('/campus/gallery')); ?>" class="bg-gray-50 rounded-2xl border border-gray-100 border-t-4 border-green p-8 hover:shadow-md transition">
                <div class="text-4xl mb-4">📸</div>
                <h3 class="font-serif text-2xl font-bold text-navy mb-2">Photo Gallery</h3>
                <p class="text-gray-600 leading-relaxed">A visual journey through our campus, students and school moments.</p>
            </a>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/public/campus.blade.php ENDPATH**/ ?>