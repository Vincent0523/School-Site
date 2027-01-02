

<?php $__env->startSection('title', 'Pen News'); ?>

<?php $__env->startSection('content'); ?>
    <section class="w-full px-10 py-20 bg-white">
        <div class="border-l-4 border-green pl-5 mb-8">
            <p class="text-green text-sm font-bold tracking-[0.3em] uppercase mb-2">Student Voice</p>
            <h1 class="font-serif text-5xl font-bold text-navy leading-tight">Pen News</h1>
        </div>

        <p class="text-gray-700 text-lg leading-relaxed max-w-3xl mb-12">
            Written by students, read at Monday assembly — this is the authentic voice of <?php echo e(config('app.school.short_name')); ?>.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <article class="bg-gray-50 rounded-2xl border border-gray-100 p-8">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-10 h-10 bg-navy text-white rounded-full flex items-center justify-center font-bold">S</div>
                    <div>
                        <p class="font-bold text-navy">Student Writer</p>
                        <p class="text-gray-500 text-xs">Pen News Contributor</p>
                    </div>
                </div>
                <h3 class="font-serif text-2xl font-bold text-navy mb-3">The Bell That Never Lies — A Monday Morning at <?php echo e(config('app.school.short_name')); ?></h3>
                <p class="text-gray-600 leading-relaxed">
                    A lighthearted look at what happens when the Monday assembly bell rings across campus. Spoiler: nobody is ready.
                </p>
            </article>

            <article class="bg-gray-50 rounded-2xl border border-gray-100 p-8">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-10 h-10 bg-navy text-white rounded-full flex items-center justify-center font-bold">S</div>
                    <div>
                        <p class="font-bold text-navy">Student Writer</p>
                        <p class="text-gray-500 text-xs">Pen News Contributor</p>
                    </div>
                </div>
                <h3 class="font-serif text-2xl font-bold text-navy mb-3">Why Reading Matters More Than Ever</h3>
                <p class="text-gray-600 leading-relaxed">
                    In a world full of screens, books remain our quietest, most powerful teachers. A reflection from our student writers.
                </p>
            </article>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/public/pen-news.blade.php ENDPATH**/ ?>