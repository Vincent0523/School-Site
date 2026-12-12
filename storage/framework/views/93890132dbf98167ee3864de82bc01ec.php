<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal - Unity JHS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            DEFAULT: '#0E5931',
                            light: '#EAF6EE',
                            dark: '#0A4526',
                            yellow: '#FACC15',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden font-sans">

    <!-- Sidebar -->
    <aside class="w-64 bg-brand text-white flex flex-col">
        <div class="h-24 flex items-center px-8 space-x-3">
            <div class="w-10 h-10 bg-brand-yellow rounded-full flex items-center justify-center text-brand-dark">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72l5 2.73 5-2.73v3.72z"/></svg>
            </div>
            <span class="text-xl font-bold tracking-wide">Unity JHS</span>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="<?php echo e(route('portal.dashboard')); ?>" class="flex items-center space-x-4 px-4 py-3 rounded-xl font-medium <?php echo e(request()->routeIs('portal.dashboard') ? 'bg-brand-dark text-white' : 'text-gray-300 hover:bg-brand-dark hover:text-white transition'); ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                <span>Dashboard</span>
            </a>
            
            <a href="<?php echo e(route('portal.results')); ?>" class="flex items-center space-x-4 px-4 py-3 rounded-xl font-medium <?php echo e(request()->routeIs('portal.results') ? 'bg-brand-dark text-white' : 'text-gray-300 hover:bg-brand-dark hover:text-white transition'); ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                <span>Results</span>
            </a>

            <a href="<?php echo e(route('portal.attendance')); ?>" class="flex items-center space-x-4 px-4 py-3 rounded-xl font-medium <?php echo e(request()->routeIs('portal.attendance') ? 'bg-brand-dark text-white' : 'text-gray-300 hover:bg-brand-dark hover:text-white transition'); ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span>Attendance</span>
            </a>

            <a href="<?php echo e(route('portal.announcements')); ?>" class="flex items-center space-x-4 px-4 py-3 rounded-xl font-medium <?php echo e(request()->routeIs('portal.announcements') ? 'bg-brand-dark text-white' : 'text-gray-300 hover:bg-brand-dark hover:text-white transition'); ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                <span>Announcements</span>
            </a>

            <a href="<?php echo e(route('portal.fees')); ?>" class="flex items-center space-x-4 px-4 py-3 rounded-xl font-medium <?php echo e(request()->routeIs('portal.fees') ? 'bg-brand-dark text-white' : 'text-gray-300 hover:bg-brand-dark hover:text-white transition'); ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                <span>Fees</span>
            </a>

            <a href="<?php echo e(route('portal.settings')); ?>" class="flex items-center space-x-4 px-4 py-3 rounded-xl font-medium <?php echo e(request()->routeIs('portal.settings') ? 'bg-brand-dark text-white' : 'text-gray-300 hover:bg-brand-dark hover:text-white transition'); ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span>Settings</span>
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col h-screen overflow-y-auto">
        <!-- Dynamic Header -->
        <header class="h-24 px-10 flex items-center justify-between bg-gray-50">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900"><?php echo $__env->yieldContent('page_title'); ?></h1>
                <p class="text-gray-500 mt-1">Student Portal · Term 2</p>
            </div>
            <div class="flex items-center space-x-4">
                <button class="flex items-center space-x-2 bg-white px-4 py-2 rounded-full shadow-sm border border-gray-200">
                    <span class="font-bold text-gray-800"><?php echo e($student->full_name); ?></span>
                    <span class="text-gray-500">· <?php echo e($student->classRoom->name); ?></span>
                </button>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="text-sm font-semibold text-red-500 hover:text-red-700">Logout</button>
                </form>
            </div>
        </header>

        <!-- Page Content -->
        <main class="px-10 pb-12">
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

</body>
</html><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/layouts/portal.blade.php ENDPATH**/ ?>