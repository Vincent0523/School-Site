

<?php $__env->startSection('title', 'Overview'); ?>

<?php $__env->startSection('content'); ?>
    <?php if(session('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-green-500">
            <h3 class="text-gray-500 text-sm font-medium">Total Students</h3>
            <p class="text-3xl font-bold text-gray-800"><?php echo e($totalStudents); ?></p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-blue-500">
            <h3 class="text-gray-500 text-sm font-medium">Total Teachers</h3>
            <p class="text-3xl font-bold text-gray-800"><?php echo e($totalTeachers); ?></p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-purple-500">
            <h3 class="text-gray-500 text-sm font-medium">Active Classes</h3>
            <p class="text-3xl font-bold text-gray-800"><?php echo e($totalClasses); ?></p>
        </div>
    </div>

    <!-- Pending Results Section -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200 flex justify-between items-center bg-gray-50">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Pending Results</h2>
                <p class="text-sm text-gray-500">These results have been entered by teachers but are not yet visible to parents.</p>
            </div>
            <?php if($pendingResults->count() > 0): ?>
                <form method="POST" action="<?php echo e(route('admin.publish.results')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded font-semibold transition shadow-sm">
                        Publish All to Portal
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white text-gray-600 border-b">
                        <th class="py-3 px-6 font-semibold">Student</th>
                        <th class="py-3 px-6 font-semibold">Subject</th>
                        <th class="py-3 px-6 font-semibold text-center">Total Score</th>
                        <th class="py-3 px-6 font-semibold text-center">Grade</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $pendingResults; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $result): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3 px-6 text-gray-800"><?php echo e($result->student->full_name); ?></td>
                            <td class="py-3 px-6 text-gray-600"><?php echo e($result->subject->name); ?></td>
                            <td class="py-3 px-6 text-center font-bold text-gray-800"><?php echo e($result->total_score); ?></td>
                            <td class="py-3 px-6 text-center">
                                <span class="bg-gray-100 text-gray-700 font-bold px-2 py-1 rounded"><?php echo e($result->grade); ?></span>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="py-8 text-center text-gray-500">
                                No pending results. Everything is up to date!
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>