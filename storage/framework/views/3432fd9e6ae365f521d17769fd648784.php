

<?php $__env->startSection('title', 'Admissions'); ?>

<?php $__env->startSection('content'); ?>
    <div class="bg-brand-light py-16">
        <div class="max-w-4xl mx-auto px-6">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Admissions</h1>
            <p class="text-lg text-gray-600">Admissions are open for the 2027 academic year. Applying takes about 10 minutes.</p>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-6 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 mb-6">How to Apply</h2>
                <div class="space-y-6">
                    <div class="flex items-start space-x-4">
                        <div class="w-8 h-8 bg-brand text-white rounded-full flex items-center justify-center font-bold flex-shrink-0">1</div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Apply online</h3>
                            <p class="text-gray-600">Fill in the form with your child's details.</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4">
                        <div class="w-8 h-8 bg-brand text-white rounded-full flex items-center justify-center font-bold flex-shrink-0">2</div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Submit documents</h3>
                            <p class="text-gray-600">BECE result slip, placement form and photos.</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4">
                        <div class="w-8 h-8 bg-brand text-white rounded-full flex items-center justify-center font-bold flex-shrink-0">3</div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Placement & registration</h3>
                            <p class="text-gray-600">Confirm your placement and complete registration.</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4">
                        <div class="w-8 h-8 bg-brand text-white rounded-full flex items-center justify-center font-bold flex-shrink-0">4</div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Admission & portal login</h3>
                            <p class="text-gray-600">Receive your Student Portal details by SMS.</p>
                        </div>
                    </div>
                </div>

                <h3 class="text-lg font-bold text-gray-900 mt-10 mb-3">Requirements</h3>
                <ul class="list-disc list-inside text-gray-600 space-y-1">
                    <?php $__currentLoopData = config('app.school.admission_requirements'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($req); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Apply Now</h2>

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

                <form action="<?php echo e(route('admissions.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Parent's Full Name</label>
                        <input type="text" name="parent_name" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand outline-none" placeholder="Mr. Kofi Annan" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Child's Full Name</label>
                        <input type="text" name="child_name" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand outline-none" placeholder="Kwame Asante" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Date of Birth</label>
                        <input type="date" name="date_of_birth" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand outline-none text-gray-700" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Parent Phone Number</label>
                        <input type="text" name="parent_phone" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand outline-none" placeholder="0244 123 456" required>
                    </div>
                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Class Applying For</label>
                        <select name="class_applying" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand outline-none text-gray-700" required>
                            <option value="">-- Select Form --</option>
                            <option value="Form 1">Form 1</option>
                            <option value="Form 2">Form 2</option>
                            <option value="Form 3">Form 3</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full bg-brand hover:bg-brand-dark text-white font-bold py-3 rounded-lg transition shadow-md">Submit Application</button>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/public/admissions.blade.php ENDPATH**/ ?>