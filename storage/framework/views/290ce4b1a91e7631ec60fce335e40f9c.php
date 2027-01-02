

<?php $__env->startSection('title', 'School Blog'); ?>

<?php $__env->startSection('content'); ?>
    <section class="w-full px-10 py-20 bg-white">
        <div class="border-l-4 border-green pl-5 mb-8">
            <p class="text-green text-sm font-bold tracking-[0.3em] uppercase mb-2">Our Stories</p>
            <h1 class="font-serif text-5xl font-bold text-navy leading-tight">School Blog</h1>
        </div>

        <p class="text-gray-700 text-lg leading-relaxed max-w-3xl mb-12">
            Stories, updates and reflections from life at <?php echo e(config('app.school.name')); ?>.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <article class="bg-gray-50 rounded-2xl border border-gray-100 p-8">
                <p class="text-green text-xs font-bold tracking-widest uppercase mb-2">Campus News</p>
                <h3 class="font-serif text-2xl font-bold text-navy mb-3">Welcome to <?php echo e(config('app.school.name')); ?>'s New Website</h3>
                <p class="text-gray-600 leading-relaxed mb-4">
                    <?php echo e(config('app.school.name')); ?> is proud to announce the launch of its new website — keeping students, parents and the community connected with school news, results and updates.
                </p>
                <p class="text-gray-500 text-sm">— School Administration</p>
            </article>

            <article class="bg-gray-50 rounded-2xl border border-gray-100 p-8">
                <p class="text-green text-xs font-bold tracking-widest uppercase mb-2">Academics</p>
                <h3 class="font-serif text-2xl font-bold text-navy mb-3">Preparing Our Students for WASSCE</h3>
                <p class="text-gray-600 leading-relaxed mb-4">
                    With mock examinations and revision classes in full swing, our Form 3 students are preparing for the WASSCE with focus and determination.
                </p>
                <p class="text-gray-500 text-sm">— Academic Board</p>
            </article>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/public/blog.blade.php ENDPATH**/ ?>