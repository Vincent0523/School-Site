

<?php $__env->startSection('title', 'Home'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Hero Section -->
    <div class="bg-brand-light">
        <div class="max-w-6xl mx-auto px-6 py-20 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <!-- Left Text -->
            <div>
                <span class="text-brand font-semibold text-sm tracking-wide uppercase mb-4 block">Admissions open for 2027</span>
                <h1 class="text-5xl font-extrabold text-gray-900 leading-tight mb-6">
                    Know how your child is doing — every term, every day.
                </h1>
                <p class="text-lg text-gray-600 mb-8 max-w-lg">
                    Direct, secure access to results, attendance and school news. No more lost report sheets.
                </p>
                <div class="flex space-x-4">
                    <a href="<?php echo e(url('/login')); ?>" class="bg-brand hover:bg-brand-dark text-white px-6 py-3 rounded-md font-semibold transition text-lg">Log in to Student Portal</a>
                    <a href="<?php echo e(url('/admissions')); ?>" class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 px-6 py-3 rounded-md font-semibold transition text-lg">Apply for admission</a>
                </div>
            </div>
            
            <!-- Right Graphic -->
            <div class="relative">
                <div class="bg-brand-light/50 rounded-2xl w-full h-80 flex items-center justify-center border border-brand/10">
                    <span class="text-brand font-medium">PHOTO · Students in class</span>
                </div>
                <!-- Floating Notification Card -->
                <div class="absolute bottom-6 -left-6 bg-white p-4 rounded-xl shadow-lg border border-gray-100 flex items-center space-x-4">
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase">Term 2 results</p>
                        <p class="text-sm font-bold text-gray-800">Ama Mensah · JHS 2A</p>
                    </div>
                    <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2 py-1 rounded">New</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="max-w-6xl mx-auto px-6 py-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Card 1 -->
            <div class="bg-gray-50 p-8 rounded-2xl border border-gray-100">
                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">School Website</h3>
                <p class="text-gray-600 leading-relaxed">Admissions, academics, staff, gallery and news — always up to date.</p>
            </div>

            <!-- Card 2 -->
            <div class="bg-brand-light p-8 rounded-2xl border border-brand/10">
                <div class="w-12 h-12 bg-brand text-white rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Student Portal</h3>
                <p class="text-gray-600 leading-relaxed">Each parent sees only their own child's results and attendance.</p>
            </div>

            <!-- Card 3 -->
            <div class="bg-gray-50 p-8 rounded-2xl border border-gray-100">
                <div class="w-12 h-12 bg-yellow-100 text-yellow-600 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Instant Updates</h3>
                <p class="text-gray-600 leading-relaxed">Announcements, events and fee reminders by SMS and email.</p>
            </div>
        </div>
    </div>

    <!-- Call to Action Banner -->
    <div class="bg-brand">
        <div class="max-w-6xl mx-auto px-6 py-12 flex flex-col md:flex-row justify-between items-center">
            <div class="mb-6 md:mb-0">
                <h2 class="text-3xl font-bold text-white mb-2">Parents: see your child's results today</h2>
                <p class="text-brand-light">Log in with the details the school gave you.</p>
            </div>
            <a href="<?php echo e(url('/login')); ?>" class="bg-yellow-400 hover:bg-yellow-500 text-gray-900 px-8 py-3 rounded-md font-bold transition">Student Portal login</a>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/welcome.blade.php ENDPATH**/ ?>