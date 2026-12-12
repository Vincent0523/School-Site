

<?php $__env->startSection('title', 'Admission Applications'); ?>

<?php $__env->startSection('content'); ?>
    <?php if(session('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 border-b flex justify-between items-center bg-gray-50">
            <h2 class="text-xl font-bold text-gray-800">Pending Applications</h2>
        </div>
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white text-gray-600 border-b">
                    <th class="py-3 px-6 font-semibold">Parent's Name</th>
                    <th class="py-3 px-6 font-semibold">Child's Name</th>
                    <th class="py-3 px-6 font-semibold">Date of Birth</th>
                    <th class="py-3 px-6 font-semibold">Parent Phone</th>
                    <th class="py-3 px-6 font-semibold">Class</th>
                    <th class="py-3 px-6 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $admissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $admission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-6 font-semibold text-gray-800"><?php echo e($admission->parent_name); ?></td>
                        <td class="py-3 px-6 text-gray-600"><?php echo e($admission->child_name); ?></td>
                        <td class="py-3 px-6 text-gray-600"><?php echo e(\Carbon\Carbon::parse($admission->date_of_birth)->format('M j, Y')); ?></td>
                        <td class="py-3 px-6 text-gray-600"><?php echo e($admission->parent_phone); ?></td>
                        <td class="py-3 px-6 text-gray-600"><?php echo e($admission->class_applying); ?></td>
                        <td class="py-3 px-6 text-right">
                            <form action="<?php echo e(route('admin.admissions.destroy', $admission->id)); ?>" method="POST" class="inline-block" onsubmit="return confirm('Delete this application?');">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-red-500 hover:text-red-700 font-semibold transition">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="py-8 text-center text-gray-500">No admission applications yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/admin/admissions/index.blade.php ENDPATH**/ ?>