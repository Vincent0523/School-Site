
<?php $__env->startSection('title', 'Add New Subject'); ?>
<?php $__env->startSection('content'); ?>
    <div class="mb-6">
        <a href="<?php echo e(route('admin.subjects.index')); ?>" class="text-green-600 hover:underline">&larr; Back to Subjects</a>
        <h2 class="text-2xl font-bold text-gray-800 mt-2">Create Subject</h2>
    </div>
    <div class="bg-white rounded-lg shadow-md p-6 max-w-2xl">
        <form method="POST" action="<?php echo e(route('admin.subjects.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Subject Name</label>
                <input type="text" name="name" class="w-full border rounded px-3 py-2" placeholder="e.g. Mathematics" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Subject Code</label>
                <input type="text" name="code" class="w-full border rounded px-3 py-2" placeholder="e.g. MATH" required>
            </div>
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded font-semibold transition">Save Subject</button>
        </form>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/admin/subjects/create.blade.php ENDPATH**/ ?>