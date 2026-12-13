<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Unity JHS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 bg-green-800 text-white flex flex-col">
        <div class="h-16 flex items-center justify-center text-2xl font-bold border-b border-green-700">
            JHS Admin
        </div>
                <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="block px-4 py-2 rounded font-semibold transition <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-green-900' : 'hover:bg-green-700'); ?>">
                Dashboard
            </a>
            <a href="<?php echo e(route('admin.students.index')); ?>" class="block px-4 py-2 rounded font-semibold transition <?php echo e(request()->routeIs('admin.students.*') ? 'bg-green-900' : 'hover:bg-green-700'); ?>">
                Students
            </a>
            
            <!-- ADD THIS ADMISSIONS LINK -->
            <a href="<?php echo e(route('admin.admissions.index')); ?>" class="block px-4 py-2 rounded font-semibold transition <?php echo e(request()->routeIs('admin.admissions.*') ? 'bg-green-900' : 'hover:bg-green-700'); ?>">
                Admissions
            </a>

            <a href="<?php echo e(route('admin.teachers.index')); ?>" class="block px-4 py-2 rounded font-semibold transition <?php echo e(request()->routeIs('admin.teachers.*') ? 'bg-green-900' : 'hover:bg-green-700'); ?>">
                Teachers
            </a>
            <a href="<?php echo e(route('admin.classes.index')); ?>" class="block px-4 py-2 rounded font-semibold transition <?php echo e(request()->routeIs('admin.classes.*') ? 'bg-green-900' : 'hover:bg-green-700'); ?>">
                Classes
            </a>
            <a href="<?php echo e(route('admin.subjects.index')); ?>" class="block px-4 py-2 rounded font-semibold transition <?php echo e(request()->routeIs('admin.subjects.*') ? 'bg-green-900' : 'hover:bg-green-700'); ?>">
                Subjects
            </a>
            <a href="<?php echo e(route('admin.gallery.index')); ?>" class="block px-4 py-2 rounded font-semibold transition <?php echo e(request()->routeIs('admin.gallery.*') ? 'bg-green-900' : 'hover:bg-green-700'); ?>">
                Gallery
            </a>
            <a href="<?php echo e(route('admin.announcements.index')); ?>" class="block px-4 py-2 rounded font-semibold transition <?php echo e(request()->routeIs('admin.announcements.*') ? 'bg-green-900' : 'hover:bg-green-700'); ?>">
                Announcements
            </a>
                <a href="<?php echo e(route('admin.settings')); ?>" class="block px-4 py-2 rounded font-semibold transition <?php echo e(request()->routeIs('admin.settings') ? 'bg-green-900' : 'hover:bg-green-700'); ?>">
                Settings
            </a>
        </nav>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col">
        <header class="h-16 bg-white shadow-sm flex items-center justify-between px-8">
            <h2 class="text-xl font-semibold text-gray-800"><?php echo $__env->yieldContent('title', 'Dashboard'); ?></h2>
            <div class="flex items-center space-x-4">
                <span class="text-gray-600 font-medium"><?php echo e(auth()->user()->name); ?></span>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="text-red-500 hover:text-red-700 font-semibold transition">Logout</button>
                </form>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-8">
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

</body>
</html><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/layouts/admin.blade.php ENDPATH**/ ?>