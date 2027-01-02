

<?php $__env->startSection('title', 'Vision & Mission'); ?>

<?php $__env->startSection('content'); ?>
    
    <section class="w-full px-10 py-20 bg-white">
        <div class="border-l-4 border-green pl-5 mb-12">
            <p class="text-green text-sm font-bold tracking-[0.3em] uppercase mb-2">Our Direction</p>
            <h1 class="font-serif text-5xl font-bold text-navy leading-tight">Vision &amp; Mission</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-6xl">
            
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 border-t-4 border-green p-8">
                <div class="w-14 h-14 bg-navy text-white rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                </div>
                <h2 class="font-serif text-3xl font-bold text-navy mb-4">Our Vision</h2>
                <p class="text-gray-600 text-lg leading-relaxed">
                    <?php echo e(config('app.school.vision')); ?>

                </p>
            </div>

            
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 border-t-4 border-green p-8">
                <div class="w-14 h-14 bg-green text-white rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h2 class="font-serif text-3xl font-bold text-navy mb-4">Our Mission</h2>
                <p class="text-gray-600 text-lg leading-relaxed">
                    <?php echo e(config('app.school.mission')); ?>

                </p>
            </div>
        </div>
    </section>

    
    <section class="w-full px-10 py-20 bg-gray-50">
        <div class="text-center mb-14">
            <p class="text-gray-500 text-sm font-bold tracking-[0.3em] mb-2">WHAT GUIDES US</p>
            <h2 class="font-serif text-5xl font-bold text-navy mb-4">Our Core Values</h2>
            <div class="w-12 h-1 bg-green mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
                <div class="text-4xl mb-3">🎯</div>
                <h3 class="font-serif text-xl font-bold text-navy mb-2">Discipline</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Self-control and respect for rules that build strong character.</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
                <div class="text-4xl mb-3">📚</div>
                <h3 class="font-serif text-xl font-bold text-navy mb-2">Academic Excellence</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Commitment to high standards in teaching and learning.</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
                <div class="text-4xl mb-3">💡</div>
                <h3 class="font-serif text-xl font-bold text-navy mb-2">Critical Thinking</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Encouraging learners to question, reason and innovate.</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
                <div class="text-4xl mb-3">🤝</div>
                <h3 class="font-serif text-xl font-bold text-navy mb-2">Integrity</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Honesty and accountability in everything we do.</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
                <div class="text-4xl mb-3">❤️</div>
                <h3 class="font-serif text-xl font-bold text-navy mb-2">Service</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Giving back to community and nation with humility.</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
                <div class="text-4xl mb-3">🌍</div>
                <h3 class="font-serif text-xl font-bold text-navy mb-2">Inclusiveness</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Welcoming every learner regardless of background or ability.</p>
            </div>
        </div>
    </section>

    
    <section class="bg-navy py-20">
        <div class="w-full px-10 text-center">
            <p class="text-green text-sm font-bold tracking-[0.3em] uppercase mb-3">Our Motto</p>
            <h2 class="font-serif text-5xl md:text-6xl font-bold text-white mb-4 italic"><?php echo e(config('app.school.motto')); ?></h2>
            <p class="text-white text-xl"><?php echo e(config('app.school.motto_en')); ?></p>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/public/mission.blade.php ENDPATH**/ ?>