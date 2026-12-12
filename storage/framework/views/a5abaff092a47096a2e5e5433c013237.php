

<?php $__env->startSection('title', 'Account Settings'); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-2xl mx-auto">
        <?php if(session('success')): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <ul class="list-disc list-inside">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <h2 class="text-xl font-bold text-gray-900 mb-6 border-b pb-4">Change Password</h2>
            
            <form method="POST" action="<?php echo e(route('teacher.settings.password')); ?>">
                <?php echo csrf_field(); ?>
                
                <div class="mb-5">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Current Password</label>
                    <div class="relative">
                        <input type="password" name="current_password" id="current_password" class="w-full border rounded-lg pl-4 pr-12 py-2 focus:ring-2 focus:ring-gray-800 outline-none" required>
                    </div>
                </div>

                <div class="mb-5">
                    <label class="block text-gray-700 text-sm font-bold mb-2">New Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="new_password" class="w-full border rounded-lg pl-4 pr-12 py-2 focus:ring-2 focus:ring-gray-800 outline-none" required>
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Confirm New Password</label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="confirm_password" class="w-full border rounded-lg pl-4 pr-12 py-2 focus:ring-2 focus:ring-gray-800 outline-none" required>
                    </div>
                </div>

                <button type="submit" class="w-full bg-gray-900 hover:bg-black text-white font-bold py-3 rounded-lg transition shadow-md">
                    Update Password
                </button>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.teacher', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/teacher/settings.blade.php ENDPATH**/ ?>