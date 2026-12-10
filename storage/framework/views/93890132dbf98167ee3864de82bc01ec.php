<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parent Portal - JHS Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 bg-blue-800 text-white flex flex-col">
        <div class="h-16 flex items-center justify-center text-2xl font-bold border-b border-blue-700">
            Parent Portal
        </div>
        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="<?php echo e(route('portal.dashboard')); ?>" class="block px-4 py-2 bg-blue-900 rounded">My Children</a>
            <a href="#" class="block px-4 py-2 hover:bg-blue-700 rounded">Results</a>
            <a href="#" class="block px-4 py-2 hover:bg-blue-700 rounded">Attendance</a>
            <a href="#" class="block px-4 py-2 hover:bg-blue-700 rounded">Announcements</a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">
        <!-- Top Header -->
        <header class="h-16 bg-white shadow-sm flex items-center justify-between px-8">
            <h2 class="text-xl font-semibold text-gray-800"><?php echo $__env->yieldContent('title', 'Dashboard'); ?></h2>
            <div class="flex items-center space-x-4">
                <span class="text-gray-600"><?php echo e(auth()->user()->name); ?></span>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="text-red-500 hover:text-red-700 font-semibold">Logout</button>
                </form>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto p-8">
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

</body>
</html><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/layouts/portal.blade.php ENDPATH**/ ?>