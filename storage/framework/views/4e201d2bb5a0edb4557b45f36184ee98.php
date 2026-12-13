<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unity JHS - <?php echo $__env->yieldContent('title', 'Home'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            DEFAULT: '#157A45', // The green from the design
                            light: '#EAF6EE',
                            dark: '#0E5931',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-white flex flex-col min-h-screen text-gray-800">

    <!-- Navigation Bar -->
    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
            <!-- Logo & Name -->
            <a href="<?php echo e(url('/')); ?>" class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-brand rounded-full flex items-center justify-center text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <span class="text-xl font-bold tracking-tight">Unity JHS</span>
            </a>

            <!-- Links -->
            <div class="hidden md:flex space-x-8 text-sm font-medium text-gray-600">
                <a href="<?php echo e(url('/')); ?>" class="hover:text-brand">Home</a>
                <a href="<?php echo e(url('/about')); ?>" class="hover:text-brand">About</a>
                <a href="<?php echo e(url('/admissions')); ?>" class="hover:text-brand">Admissions</a>
                <a href="<?php echo e(url('/academics')); ?>" class="hover:text-brand">Academics</a>
                <a href="<?php echo e(url('/staff')); ?>" class="hover:text-brand">Staff</a>
                <a href="<?php echo e(url('/gallery')); ?>" class="hover:text-brand">Gallery</a>
                <a href="<?php echo e(url('/news')); ?>" class="hover:text-brand">News</a>
                <a href="<?php echo e(url('/contact')); ?>" class="hover:text-brand">Contact</a>
            </div>

            <!-- Portal Button -->
            <div>
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(url('/dashboard')); ?>" class="bg-brand hover:bg-brand-dark text-white px-5 py-2.5 rounded-md text-sm font-semibold transition">My Portal</a>
                <?php else: ?>
                    <a href="<?php echo e(url('/login')); ?>" class="bg-brand hover:bg-brand-dark text-white px-5 py-2.5 rounded-md text-sm font-semibold transition">Student Portal</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-50 border-t border-gray-200 py-12 mt-12">
        <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center text-sm text-gray-500">
            <div class="mb-4 md:mb-0">
                <p>&copy; <?php echo e(date('Y')); ?> Unity JHS · Tarkwa</p>
            </div>
            <div class="flex space-x-6">
                <span>+233 20 000 0000</span>
                <span>info@unityjhs.edu.gh</span>
            </div>
        </div>
    </footer>

</body>
</html><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/layouts/public.blade.php ENDPATH**/ ?>