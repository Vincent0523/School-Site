

<?php $__env->startSection('title', 'About Us'); ?>

<?php $__env->startSection('content'); ?>
    
    <section class="w-full px-10 py-20 bg-white">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 items-start">
            
            <div class="lg:col-span-2">
                <div class="border-l-4 border-green pl-5 mb-8">
                    <p class="text-green text-sm font-bold tracking-[0.3em] uppercase mb-2">Who We Are</p>
                    <h1 class="font-serif text-5xl font-bold text-navy leading-tight">A School Built on Knowledge and Service</h1>
                </div>

                <p class="text-gray-700 text-lg leading-relaxed mb-6">
                    <?php echo e(config('app.school.name')); ?> (<?php echo e(config('app.school.short_name')); ?>) is a co-educational government secondary school located in <?php echo e(config('app.school.district')); ?>, <?php echo e(config('app.school.region')); ?> of Ghana. Established on <?php echo e(config('app.school.founded')); ?>, the school has grown from a small institution into a thriving community of learners.
                </p>
                <p class="text-gray-700 text-lg leading-relaxed mb-10">
                    We are proud to offer a broad, inclusive curriculum under our motto, <em><?php echo e(config('app.school.motto')); ?></em> (<?php echo e(config('app.school.motto_en')); ?>) — a reflection of our belief that quality education belongs to everyone.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="<?php echo e(url('/about/history')); ?>" class="bg-navy hover:bg-navyDark text-white font-bold px-8 py-3 rounded-lg">Our History</a>
                    <a href="<?php echo e(url('/about/mission')); ?>" class="bg-green hover:bg-greenDark text-white font-bold px-8 py-3 rounded-lg">Vision &amp; Mission</a>
                    <a href="<?php echo e(url('/about/leadership')); ?>" class="bg-navy hover:bg-navyDark text-white font-bold px-8 py-3 rounded-lg">Leadership</a>
                </div>
            </div>

            
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-navy text-center rounded-xl py-6 px-4">
                    <p class="font-serif text-3xl font-bold text-green"><?php echo e(number_format(config('app.school.students_total'))); ?></p>
                    <p class="text-white text-xs tracking-widest uppercase mt-1">Total Students</p>
                </div>
                <div class="bg-navy text-center rounded-xl py-6 px-4">
                    <p class="font-serif text-3xl font-bold text-green"><?php echo e(number_format(config('app.school.students_female'))); ?></p>
                    <p class="text-white text-xs tracking-widest uppercase mt-1">Female Students</p>
                </div>
                <div class="bg-navy text-center rounded-xl py-6 px-4">
                    <p class="font-serif text-3xl font-bold text-green"><?php echo e(number_format(config('app.school.students_male'))); ?></p>
                    <p class="text-white text-xs tracking-widest uppercase mt-1">Male Students</p>
                </div>
                <div class="bg-navy text-center rounded-xl py-6 px-4">
                    <p class="font-serif text-3xl font-bold text-green"><?php echo e(config('app.school.staff_teaching')); ?></p>
                    <p class="text-white text-xs tracking-widest uppercase mt-1">Teaching Staff</p>
                </div>
                <div class="bg-navy text-center rounded-xl py-6 px-4">
                    <p class="font-serif text-3xl font-bold text-green"><?php echo e(config('app.school.staff_non_teaching')); ?></p>
                    <p class="text-white text-xs tracking-widest uppercase mt-1">Non-Teaching Staff</p>
                </div>
                <div class="bg-navy text-center rounded-xl py-6 px-4">
                    <p class="font-serif text-3xl font-bold text-green">6</p>
                    <p class="text-white text-xs tracking-widest uppercase mt-1">Programmes Offered</p>
                </div>
            </div>
        </div>
    </section>

    
    <section class="w-full px-10 py-16 bg-gray-50">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="<?php echo e(url('/about/history')); ?>" class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-green p-8 hover:shadow-md transition">
                <div class="text-4xl mb-4">📜</div>
                <h3 class="font-serif text-2xl font-bold text-navy mb-2">Our History</h3>
                <p class="text-gray-600 leading-relaxed">From a small pioneer group in <?php echo e(config('app.school.founded')); ?> to a thriving school of <?php echo e(number_format(config('app.school.students_total'))); ?>+. Discover the story of <?php echo e(config('app.school.short_name')); ?>.</p>
            </a>

            <a href="<?php echo e(url('/about/mission')); ?>" class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-green p-8 hover:shadow-md transition">
                <div class="text-4xl mb-4">🎯</div>
                <h3 class="font-serif text-2xl font-bold text-navy mb-2">Vision &amp; Mission</h3>
                <p class="text-gray-600 leading-relaxed">Our vision, mission and the six core values that guide everything we do.</p>
            </a>

            <a href="<?php echo e(url('/about/leadership')); ?>" class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-green p-8 hover:shadow-md transition">
                <div class="text-4xl mb-4">👥</div>
                <h3 class="font-serif text-2xl font-bold text-navy mb-2">Leadership</h3>
                <p class="text-gray-600 leading-relaxed">Meet the Headmaster and Assistant Heads who lead <?php echo e(config('app.school.short_name')); ?> every day.</p>
            </a>

            <a href="<?php echo e(url('/about/governors')); ?>" class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-green p-8 hover:shadow-md transition">
                <div class="text-4xl mb-4">🏛️</div>
                <h3 class="font-serif text-2xl font-bold text-navy mb-2">Board of Governors</h3>
                <p class="text-gray-600 leading-relaxed">The governing body providing strategic oversight and direction.</p>
            </a>

            <a href="<?php echo e(url('/about/pta')); ?>" class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-green p-8 hover:shadow-md transition">
                <div class="text-4xl mb-4">🤝</div>
                <h3 class="font-serif text-2xl font-bold text-navy mb-2">PTA</h3>
                <p class="text-gray-600 leading-relaxed">The Parent-Teacher Association bridging home and school for our students.</p>
            </a>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/public/about.blade.php ENDPATH**/ ?>