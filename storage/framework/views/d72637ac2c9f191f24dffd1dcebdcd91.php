
<?php $__env->startSection('content'); ?>
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900">Attendance Record</h1>
        <p class="text-gray-500 mt-1">Daily attendance for <?php echo e($student->full_name); ?>.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 border-b border-gray-200">
                    <th class="py-4 px-6 font-bold uppercase tracking-wider text-sm">Date</th>
                    <th class="py-4 px-6 font-bold uppercase tracking-wider text-sm text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $attendance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                        <td class="py-4 px-6 font-semibold text-gray-800"><?php echo e(\Carbon\Carbon::parse($record->date)->format('l, F j, Y')); ?></td>
                        <td class="py-4 px-6 text-center">
                            <?php if($record->status == 'present'): ?>
                                <span class="bg-green-100 text-green-800 font-bold px-3 py-1 rounded-md text-sm">Present</span>
                            <?php elseif($record->status == 'absent'): ?>
                                <span class="bg-red-100 text-red-800 font-bold px-3 py-1 rounded-md text-sm">Absent</span>
                            <?php else: ?>
                                <span class="bg-yellow-100 text-yellow-800 font-bold px-3 py-1 rounded-md text-sm"><?php echo e(ucfirst($record->status)); ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="2" class="py-12 text-center text-gray-400">No attendance records found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.portal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/portal/attendance.blade.php ENDPATH**/ ?>