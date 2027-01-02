

<?php $__env->startSection('title', 'News & Events'); ?>

<?php $__env->startSection('content'); ?>
    <section class="w-full px-10 py-20 bg-white">
        <div class="border-l-4 border-green pl-5 mb-8">
            <p class="text-green text-sm font-bold tracking-[0.3em] uppercase mb-2">Stay Informed</p>
            <h1 class="font-serif text-5xl font-bold text-navy leading-tight">News &amp; Events</h1>
        </div>

        <p class="text-gray-700 text-lg leading-relaxed max-w-3xl mb-10">
            Official announcements, upcoming events, and the latest happenings at <?php echo e(config('app.school.name')); ?>.
        </p>

        <div class="flex flex-wrap gap-3 mb-12">
            <button class="px-5 py-2 rounded-full text-sm font-semibold bg-navy text-white">All</button>
            <button class="px-5 py-2 rounded-full text-sm font-semibold bg-gray-100 text-navy hover:bg-gray-200">📢 Announcements</button>
            <button class="px-5 py-2 rounded-full text-sm font-semibold bg-gray-100 text-navy hover:bg-gray-200">📅 Events</button>
            <button class="px-5 py-2 rounded-full text-sm font-semibold bg-gray-100 text-navy hover:bg-gray-200">🏆 Achievements</button>
        </div>

        <?php if(isset($announcements) && $announcements->count() > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php $__currentLoopData = $announcements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="h-48 bg-navy flex items-center justify-center">
                            <svg class="w-16 h-16 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                        </div>
                        <div class="p-6">
                            <p class="text-gray-500 text-xs font-semibold tracking-widest uppercase mb-2">
                                <?php echo e($item->published_at ? $item->published_at->format('d F Y') : 'Recent'); ?>

                            </p>
                            <h3 class="font-serif text-xl font-bold text-navy mb-3"><?php echo e($item->title); ?></h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-3"><?php echo e($item->body); ?></p>
                            <a href="<?php echo e(url('/news')); ?>" class="text-brand font-semibold text-sm">Read More →</a>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php else: ?>
            <div class="text-center text-gray-500 py-12">No news published yet.</div>
        <?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/public/news.blade.php ENDPATH**/ ?>