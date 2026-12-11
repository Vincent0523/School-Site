
<?php $__env->startSection('content'); ?>
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900">Full Academic Results</h1>
        <p class="text-gray-500 mt-1">All published results for <?php echo e($student->full_name); ?>.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-brand-light text-brand-dark border-b border-brand/20">
                    <th class="py-4 px-6 font-bold uppercase tracking-wider text-sm">Subject</th>
                    <th class="py-4 px-6 font-bold uppercase tracking-wider text-sm text-center">Class (30%)</th>
                    <th class="py-4 px-6 font-bold uppercase tracking-wider text-sm text-center">Exam (70%)</th>
                    <th class="py-4 px-6 font-bold uppercase tracking-wider text-sm text-center">Total</th>
                    <th class="py-4 px-6 font-bold uppercase tracking-wider text-sm text-center">Grade</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $result): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                        <td class="py-4 px-6 font-semibold text-gray-800"><?php echo e($result->subject->name); ?></td>
                        <td class="py-4 px-6 text-center text-gray-600"><?php echo e($result->class_score); ?></td>
                        <td class="py-4 px-6 text-center text-gray-600"><?php echo e($result->exam_score); ?></td>
                        <td class="py-4 px-6 text-center font-bold text-gray-900 text-lg"><?php echo e($result->total_score); ?></td>
                        <td class="py-4 px-6 text-center">
                            <span class="bg-brand text-white font-bold px-3 py-1 rounded-md text-sm shadow-sm"><?php echo e($result->grade); ?></span>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="py-12 text-center text-gray-400">No published results found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.portal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/portal/results.blade.php ENDPATH**/ ?>