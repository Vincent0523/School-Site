

<?php $__env->startSection('title', 'Board of Governors'); ?>

<?php $__env->startSection('content'); ?>
    
    <section class="w-full px-10 py-20 bg-white">
        <div class="border-l-4 border-green pl-5 mb-12">
            <p class="text-green text-sm font-bold tracking-[0.3em] uppercase mb-2">Governance</p>
            <h1 class="font-serif text-5xl font-bold text-navy leading-tight">Board of Governors</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            <div class="lg:col-span-2">
                <p class="text-gray-700 text-lg leading-relaxed mb-6">
                    The Board of Governors of <?php echo e(config('app.school.name')); ?> provides strategic oversight and direction for the school. The Board works closely with the Headmaster, staff, students, parents and the Ghana Education Service to ensure the school fulfils its mission.
                </p>
                <p class="text-gray-700 text-lg leading-relaxed mb-8">
                    The Board is responsible for setting school policy, approving budgets, overseeing infrastructure development, and ensuring accountability in the management of school resources.
                </p>

                <h2 class="font-serif text-2xl font-bold text-navy mb-4">Functions of the Board</h2>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-start space-x-3"><span class="text-green font-bold mt-0.5">✓</span><span>Provide strategic direction and policy guidance for the school</span></li>
                    <li class="flex items-start space-x-3"><span class="text-green font-bold mt-0.5">✓</span><span>Approve annual budgets and monitor financial performance</span></li>
                    <li class="flex items-start space-x-3"><span class="text-green font-bold mt-0.5">✓</span><span>Oversee infrastructure development and maintenance</span></li>
                    <li class="flex items-start space-x-3"><span class="text-green font-bold mt-0.5">✓</span><span>Ensure compliance with Ghana Education Service regulations</span></li>
                    <li class="flex items-start space-x-3"><span class="text-green font-bold mt-0.5">✓</span><span>Promote the welfare of students, staff and the school community</span></li>
                </ul>
            </div>

            
            <div class="bg-gray-50 rounded-2xl border-t-4 border-green p-8 text-center shadow-sm h-fit">
                <div class="w-28 h-28 bg-navy text-white rounded-full mx-auto mb-4 flex items-center justify-center text-4xl font-serif font-bold shadow-lg">
                    C
                </div>
                <h3 class="font-serif text-2xl font-bold text-navy">Board Chair</h3>
                <p class="text-green text-sm font-semibold uppercase tracking-wider mt-1 mb-4">Chairperson</p>
                <p class="text-gray-600 text-sm leading-relaxed">Leads the Board of Governors in providing strategic oversight for <?php echo e(config('app.school.short_name')); ?>.</p>
            </div>
        </div>
    </section>

    
    <section class="w-full px-10 py-20 bg-gray-50">
        <div class="text-center mb-14">
            <p class="text-gray-500 text-sm font-bold tracking-[0.3em] mb-2">MEMBERS</p>
            <h2 class="font-serif text-5xl font-bold text-navy mb-4">Board Members</h2>
            <div class="w-12 h-1 bg-green mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center">
                <div class="w-20 h-20 bg-navy text-white rounded-full mx-auto mb-4 flex items-center justify-center text-2xl font-serif font-bold">C</div>
                <h3 class="font-serif text-xl font-bold text-navy">Chairperson</h3>
                <p class="text-green text-sm font-semibold uppercase tracking-wider mt-1">Board Chair</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center">
                <div class="w-20 h-20 bg-navy text-white rounded-full mx-auto mb-4 flex items-center justify-center text-2xl font-serif font-bold"><?php echo e(substr(config('app.school.headmaster'), 0, 1)); ?></div>
                <h3 class="font-serif text-xl font-bold text-navy"><?php echo e(config('app.school.headmaster')); ?></h3>
                <p class="text-green text-sm font-semibold uppercase tracking-wider mt-1">Secretary / Headmaster</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center">
                <div class="w-20 h-20 bg-navy text-white rounded-full mx-auto mb-4 flex items-center justify-center text-2xl font-serif font-bold">G</div>
                <h3 class="font-serif text-xl font-bold text-navy">GES Representative</h3>
                <p class="text-green text-sm font-semibold uppercase tracking-wider mt-1">Ghana Education Service</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center">
                <div class="w-20 h-20 bg-navy text-white rounded-full mx-auto mb-4 flex items-center justify-center text-2xl font-serif font-bold">T</div>
                <h3 class="font-serif text-xl font-bold text-navy">Staff Representative</h3>
                <p class="text-green text-sm font-semibold uppercase tracking-wider mt-1">Teaching Staff</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center">
                <div class="w-20 h-20 bg-navy text-white rounded-full mx-auto mb-4 flex items-center justify-center text-2xl font-serif font-bold">P</div>
                <h3 class="font-serif text-xl font-bold text-navy">PTA Representative</h3>
                <p class="text-green text-sm font-semibold uppercase tracking-wider mt-1">Parent-Teacher Association</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center">
                <div class="w-20 h-20 bg-navy text-white rounded-full mx-auto mb-4 flex items-center justify-center text-2xl font-serif font-bold">A</div>
                <h3 class="font-serif text-xl font-bold text-navy">Alumni Representative</h3>
                <p class="text-green text-sm font-semibold uppercase tracking-wider mt-1">Old Students</p>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/public/governors.blade.php ENDPATH**/ ?>