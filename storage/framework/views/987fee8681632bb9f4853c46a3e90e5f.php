

<?php $__env->startSection('title', 'Clubs & Societies'); ?>

<?php $__env->startSection('content'); ?>
    <section class="w-full px-10 py-20 bg-white">
        <div class="border-l-4 border-green pl-5 mb-10">
            <p class="text-green text-sm font-bold tracking-[0.3em] uppercase mb-2">Campus Life</p>
            <h1 class="font-serif text-5xl font-bold text-navy leading-tight">Clubs &amp; Societies</h1>
        </div>

        <p class="text-gray-700 text-lg leading-relaxed max-w-3xl mb-12">
            Student clubs and societies at <?php echo e(config('app.school.name')); ?> give learners the opportunity to develop leadership skills, explore interests and serve the school community.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php
                $clubs = [
                    ['📚', 'Debate & Literary Society', 'Builds public speaking, critical thinking and writing skills.'],
                    ['🔬', 'Science & Technology Club', 'Encourages practical science, innovation and ICT skills.'],
                    ['🎭', 'Drama & Cultural Troupe', 'Celebrates Ghanaian culture through drama, dance and music.'],
                    ['🌍', 'Environmental Club', 'Promotes tree planting, sanitation and environmental awareness.'],
                    ['✝️', 'Religious Societies', 'Scripture Union, Muslim Students Association and other faith groups.'],
                    ['⚽', 'Sports & Athletics', 'Football, volleyball, athletics and other sporting activities.'],
                ];
            ?>
            <?php $__currentLoopData = $clubs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $club): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-gray-50 rounded-xl border border-gray-100 border-t-4 border-green p-6">
                    <div class="text-3xl mb-3"><?php echo e($club[0]); ?></div>
                    <h3 class="font-serif text-xl font-bold text-navy mb-2"><?php echo e($club[1]); ?></h3>
                    <p class="text-gray-600 text-sm leading-relaxed"><?php echo e($club[2]); ?></p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/public/clubs.blade.php ENDPATH**/ ?>