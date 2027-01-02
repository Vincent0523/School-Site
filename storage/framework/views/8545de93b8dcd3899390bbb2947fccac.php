

<?php $__env->startSection('title', 'Add New Student'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mb-6">
        <a href="<?php echo e(route('admin.students.index')); ?>" class="text-green-600 hover:underline">&larr; Back to Students</a>
        <h2 class="text-2xl font-bold text-gray-800 mt-2">Add New Student</h2>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 max-w-3xl">
        <form method="POST" action="<?php echo e(route('admin.students.store')); ?>">
            <?php echo csrf_field(); ?>

            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Personal Details</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Admission No</label>
                    <input type="text" name="admission_no" id="admission_no" class="w-full border rounded px-3 py-2" placeholder="e.g. 0001" required>
                    <p class="text-xs text-gray-500 mt-1">Used to build the student's login email</p>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Gender</label>
                    <select name="gender" class="w-full border rounded px-3 py-2" required>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">First Name</label>
                    <input type="text" name="first_name" id="first_name" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Last Name</label>
                    <input type="text" name="last_name" id="last_name" class="w-full border rounded px-3 py-2" placeholder="e.g. Awuah Antepim" required>
                </div>
            </div>

            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Academic &amp; Login Details</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Class</label>
                    <select name="class_id" class="w-full border rounded px-3 py-2" required>
                        <option value="">-- Select Class --</option>
                        <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($class->id); ?>"><?php echo e($class->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Login Password</label>
                    <input type="text" name="password" class="w-full border rounded px-3 py-2" placeholder="Create a password for the student" required>
                </div>
            </div>

            <!-- Live preview of the generated login email -->
            <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 mb-8">
                <p class="text-xs text-gray-600 uppercase tracking-wider font-bold mb-1">Login Email (auto-generated)</p>
                <p id="email_preview" class="font-mono text-sm text-navy">Enter first name, last name and admission number to preview</p>
            </div>

            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded font-semibold transition">
                Save Student &amp; Create Login
            </button>
        </form>
    </div>

    <script>
        const firstName = document.getElementById('first_name');
        const lastName = document.getElementById('last_name');
        const admissionNo = document.getElementById('admission_no');
        const preview = document.getElementById('email_preview');

        function updateEmailPreview() {
            const first = firstName.value.trim().toLowerCase();
            const last = lastName.value.trim();
            const adm = admissionNo.value.trim();

            if (!first || !last || !adm) {
                preview.textContent = 'Enter first name, last name and admission number to preview';
                return;
            }

            // Last name initials
            let initials = '';
            last.split(' ').forEach(part => {
                if (part.trim() !== '') {
                    initials += part.trim()[0].toLowerCase();
                }
            });

            preview.textContent = initials + first + adm + '@st.droboshs.edu.gh';
        }

        firstName.addEventListener('input', updateEmailPreview);
        lastName.addEventListener('input', updateEmailPreview);
        admissionNo.addEventListener('input', updateEmailPreview);
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/admin/students/create.blade.php ENDPATH**/ ?>