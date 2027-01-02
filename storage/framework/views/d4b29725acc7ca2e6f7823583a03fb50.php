

<?php $__env->startSection('title', 'Boarding Houses'); ?>

<?php $__env->startSection('content'); ?>
    <section class="w-full px-10 py-20 bg-white">
        <div class="border-l-4 border-green pl-5 mb-10">
            <p class="text-green text-sm font-bold tracking-[0.3em] uppercase mb-2">Campus Life</p>
            <h1 class="font-serif text-5xl font-bold text-navy leading-tight">Boarding Houses</h1>
        </div>

        <p class="text-gray-700 text-lg leading-relaxed max-w-3xl mb-12">
            <?php echo e(config('app.school.name')); ?> provides a welcoming boarding environment where students live, learn and grow together under the supervision of house masters and mistresses.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-gray-50 rounded-xl border border-gray-100 border-t-4 border-green p-6">
                <h3 class="font-serif text-xl font-bold text-navy mb-2">Boys' Boarding Houses</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Well-managed dormitory facilities for male students, with dedicated house masters and study areas.</p>
            </div>
            <div class="bg-gray-50 rounded-xl border border-gray-100 border-t-4 border-green p-6">
                <h3 class="font-serif text-xl font-bold text-navy mb-2">Girls' Boarding Houses</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Safe and supervised dormitory facilities for female students, with house mistresses and study areas.</p>
            </div>
            <div class="bg-gray-50 rounded-xl border border-gray-100 border-t-4 border-green p-6">
                <h3 class="font-serif text-xl font-bold text-navy mb-2">Dining Hall</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Nutritious meals served daily in a clean, communal dining environment for all boarding students.</p>
            </div>
            <div class="bg-gray-50 rounded-xl border border-gray-100 border-t-4 border-green p-6">
                <h3 class="font-serif text-xl font-bold text-navy mb-2">Prep &amp; Study Time</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Structured evening prep sessions supervised by teachers to support academic progress.</p>
            </div>
            <div class="bg-gray-50 rounded-xl border border-gray-100 border-t-4 border-green p-6">
                <h3 class="font-serif text-xl font-bold text-navy mb-2">Health &amp; Welfare</h3>
                <p class="text-gray-600 text-sm leading-relaxed">First-aid support, sick bay access and close monitoring of student welfare.</p>
            </div>
            <div class="bg-gray-50 rounded-xl border border-gray-100 border-t-4 border-green p-6">
                <h3 class="font-serif text-xl font-bold text-navy mb-2">Boarding Rules &amp; Discipline</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Clear rules and routines that promote discipline, respect and responsibility.</p>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/public/boarding.blade.php ENDPATH**/ ?>