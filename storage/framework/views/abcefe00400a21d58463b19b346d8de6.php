

<?php $__env->startSection('title', 'Manage Teachers'); ?>

<?php $__env->startSection('content'); ?>
    <?php if(session('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 border-b flex justify-between items-center bg-gray-50">
            <h2 class="text-xl font-bold text-gray-800">All Teachers</h2>
            <a href="<?php echo e(route('admin.teachers.create')); ?>" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded font-semibold transition shadow-sm">
                + Add Teacher
            </a>
        </div>
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white text-gray-600 border-b">
                    <th class="py-3 px-6 font-semibold">Name</th>
                    <th class="py-3 px-6 font-semibold">Email</th>
                    <th class="py-3 px-6 font-semibold">Phone</th>
                    <th class="py-3 px-6 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-6 font-semibold text-gray-800"><?php echo e($teacher->name); ?></td>
                        <td class="py-3 px-6 text-gray-600"><?php echo e($teacher->email); ?></td>
                        <td class="py-3 px-6 text-gray-600"><?php echo e($teacher->phone ?? '-'); ?></td>
                        <td class="py-3 px-6 text-right">
                            <form action="<?php echo e(route('admin.teachers.destroy', $teacher->id)); ?>" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this teacher?');">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-red-500 hover:text-red-700 font-semibold transition">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="4" class="py-8 text-center text-gray-500">No teachers found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/admin/teachers/index.blade.php ENDPATH**/ ?>