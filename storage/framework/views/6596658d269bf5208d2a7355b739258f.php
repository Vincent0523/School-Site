

<?php $__env->startSection('title', 'Manage Classes'); ?>

<?php $__env->startSection('content'); ?>
    <?php if(session('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 border-b flex justify-between items-center bg-gray-50">
            <h2 class="text-xl font-bold text-gray-800">All Classes</h2>
            <a href="<?php echo e(route('admin.classes.create')); ?>" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded font-semibold transition shadow-sm">
                + Add Class
            </a>
        </div>
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white text-gray-600 border-b">
                    <th class="py-3 px-6 font-semibold">Class Name</th>
                    <th class="py-3 px-6 font-semibold">Level</th>
                    <th class="py-3 px-6 font-semibold">Class Teacher</th>
                    <th class="py-3 px-6 font-semibold text-center">Students</th>
                    <th class="py-3 px-6 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-6 font-semibold text-gray-800"><?php echo e($class->name); ?></td>
                        <td class="py-3 px-6 text-gray-600"><?php echo e($class->level); ?></td>
                        <td class="py-3 px-6 text-gray-600"><?php echo e($class->teacher->name ?? 'Not Assigned'); ?></td>
                        <td class="py-3 px-6 text-center text-gray-600"><?php echo e($class->students_count); ?></td>
                        <td class="py-3 px-6 text-right">
                            <form action="<?php echo e(route('admin.classes.destroy', $class->id)); ?>" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this class? Students in this class will also be deleted.');">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-red-500 hover:text-red-700 font-semibold transition">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="py-8 text-center text-gray-500">No classes found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/admin/classes/index.blade.php ENDPATH**/ ?>