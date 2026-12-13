

<?php $__env->startSection('title', 'Home'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Hero Section -->
    <div class="bg-green-50 overflow-hidden">
        <div class="max-w-6xl mx-auto px-6 py-20 lg:py-28 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            
            <!-- Left Content -->
            <div>
                <span class="inline-block bg-white text-green-700 font-bold text-xs tracking-wider uppercase px-3 py-1 rounded-full mb-6 shadow-sm border border-green-100">
                    Admissions open for 2027
                </span>
                <h1 class="text-5xl lg:text-6xl font-extrabold text-gray-900 leading-tight mb-6">
                    Know how your child is doing — every term, every day.
                </h1>
                <p class="text-lg text-gray-600 mb-8 max-w-lg leading-relaxed">
                    Direct, secure access to results, attendance and school news. No more lost report sheets.
                </p>
                <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                    <a href="<?php echo e(url('/login')); ?>" class="bg-green-700 hover:bg-green-800 text-white px-8 py-3.5 rounded-lg font-bold transition text-center shadow-lg">
                        Log in to Student Portal
                    </a>
                    <a href="<?php echo e(url('/admissions')); ?>" class="bg-white border-2 border-green-700 text-green-700 hover:bg-gray-50 px-8 py-3.5 rounded-lg font-bold transition text-center">
                        Apply for admission
                    </a>
                </div>
            </div>
            
            <!-- Right Graphic -->
            <div class="relative mt-10 lg:mt-0">
                <div class="bg-white rounded-3xl shadow-xl w-full h-[400px] flex items-center justify-center border border-gray-200 relative overflow-hidden">
                    <span class="text-gray-400 font-semibold text-lg flex flex-col items-center">
                        <svg class="w-16 h-16 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Students in class photo
                    </span>
                </div>

                <!-- Floating Notification Card -->
                <div class="absolute -bottom-6 -left-6 bg-white p-5 rounded-2xl shadow-2xl border border-gray-100 flex items-center space-x-4 w-72">
                    <div class="w-10 h-10 bg-green-100 text-green-700 rounded-full flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Term 2 results</p>
                        <p class="text-sm font-bold text-gray-900">Ama Mensah · JHS 2A</p>
                        <p class="text-xs font-semibold text-green-600 mt-1">↗ Position 4th · Up 3 places</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="max-w-6xl mx-auto px-6 py-24">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="bg-gray-50 p-8 rounded-3xl border border-gray-100">
                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">School Website</h3>
                <p class="text-gray-600 leading-relaxed text-sm">Admissions, academics, staff, gallery and news — always up to date.</p>
            </div>

            <!-- Feature 2 -->
            <div class="bg-white p-8 rounded-3xl border-2 border-green-700 shadow-lg relative overflow-hidden">
                <div class="w-12 h-12 bg-green-700 text-white rounded-2xl flex items-center justify-center mb-6 shadow-md">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Student Portal</h3>
                <p class="text-gray-600 leading-relaxed text-sm">Each student logs in to securely view their own results, attendance, and fees.</p>
            </div>

            <!-- Feature 3 -->
            <div class="bg-gray-50 p-8 rounded-3xl border border-gray-100">
                <div class="w-12 h-12 bg-yellow-100 text-yellow-600 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Instant Updates</h3>
                <p class="text-gray-600 leading-relaxed text-sm">Announcements, events and fee reminders sent directly to the portal.</p>
            </div>
        </div>
    </div>

    <!-- Call to Action Banner (GREEN BACKGROUND) -->
    <div class="bg-green-800 py-16">
        <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center">
            <div class="mb-8 md:mb-0 text-center md:text-left">
                <h2 class="text-3xl md:text-4xl font-extrabold text-white mb-3">Ready to see your results?</h2>
                <p class="text-green-200 text-lg">Log in with the details the school gave you.</p>
            </div>
            
            <!-- HARDCODED BRIGHT YELLOW BUTTON -->
            <a href="<?php echo e(url('/login')); ?>" class="bg-[#FACC15] hover:bg-yellow-400 text-black px-8 py-4 rounded-lg font-bold transition shadow-lg text-lg whitespace-nowrap">
                Student Portal Login
            </a>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/welcome.blade.php ENDPATH**/ ?>