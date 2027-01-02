

<?php $__env->startSection('title', 'Home'); ?>

<?php $__env->startSection('content'); ?>
    
    <section class="relative w-full h-[600px] bg-navy overflow-hidden">
        <img src="<?php echo e(asset('images/hero.jpg')); ?>" alt="<?php echo e(config('app.school.name')); ?>" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-navyDark/80"></div>

        <div class="relative z-10 w-full h-full px-10 flex flex-col justify-center max-w-5xl">
            <p class="text-green text-sm font-semibold tracking-[0.3em] mb-4">WELCOME TO</p>
            <h1 class="font-serif text-white text-6xl md:text-7xl font-bold leading-tight mb-4"><?php echo e(config('app.school.name')); ?></h1>
            <p class="text-green text-sm font-semibold tracking-[0.3em] uppercase mb-6"><?php echo e(config('app.school.motto_en')); ?></p>
            <p class="text-white text-xl max-w-2xl mb-10 leading-relaxed">
                A citadel of inclusive secondary education for all learners.<br>
                <?php echo e(config('app.school.district')); ?>, <?php echo e(config('app.school.region')); ?> — Est. <?php echo e(config('app.school.founded')); ?>

            </p>
            <div class="flex space-x-4">
                <a href="<?php echo e(url('/admissions')); ?>" class="bg-green hover:bg-greenDark text-white font-bold px-8 py-4 rounded shadow-lg text-lg">Apply for Admission</a>
                <a href="<?php echo e(url('/about')); ?>" class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-navyDark font-bold px-8 py-4 rounded text-lg transition">Discover <?php echo e(config('app.school.short_name')); ?></a>
            </div>
        </div>
    </section>

    
    <section class="bg-navy py-12">
        <div class="w-full px-10 grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <div>
                <p class="font-serif text-5xl font-bold text-green"><?php echo e(number_format(config('app.school.students_total'))); ?></p>
                <p class="text-white tracking-widest text-sm uppercase mt-2">Students</p>
            </div>
            <div>
                <p class="font-serif text-5xl font-bold text-green"><?php echo e(config('app.school.staff_teaching')); ?></p>
                <p class="text-white tracking-widest text-sm uppercase mt-2">Teaching Staff</p>
            </div>
            <div>
                <p class="font-serif text-5xl font-bold text-green"><?php echo e(count(config('app.school.programmes'))); ?></p>
                <p class="text-white tracking-widest text-sm uppercase mt-2">Programmes</p>
            </div>
            <div>
                <p class="font-serif text-5xl font-bold text-green">1966</p>
                <p class="text-white tracking-widest text-sm uppercase mt-2">Established</p>
            </div>
        </div>
    </section>

    
    <section class="w-full px-10 py-24 bg-white">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div class="relative">
                <img src="<?php echo e(asset('images/about.jpg')); ?>" alt="About <?php echo e(config('app.school.short_name')); ?>" class="w-full h-[500px] object-cover rounded-2xl shadow-lg">
                <div class="absolute -bottom-6 right-6 bg-green text-white px-8 py-5 rounded-xl shadow-xl text-center">
                    <p class="font-serif text-4xl font-bold leading-none">59+</p>
                    <p class="text-xs font-bold tracking-widest uppercase mt-1">Years of Excellence</p>
                </div>
            </div>
            <div>
                <p class="text-green text-sm font-bold tracking-[0.3em] mb-3">ABOUT <?php echo e(strtoupper(config('app.school.short_name'))); ?></p>
                <h2 class="font-serif text-5xl font-bold text-navy mb-6 leading-tight">A Legacy of Knowledge and Service</h2>
                <div class="w-12 h-1 bg-green mb-8"></div>
                <p class="text-gray-600 text-lg leading-relaxed mb-6">
                    <?php echo e(config('app.school.name')); ?> was established on <?php echo e(config('app.school.founded')); ?> as a co-educational second cycle institution. Today, we stand as one of the most respected schools in the <?php echo e(config('app.school.region')); ?>.
                </p>
                <div class="flex flex-wrap gap-3 mb-8">
                    <span class="bg-blue-50 text-brand px-4 py-1.5 rounded-full text-sm font-medium">🎯 Discipline</span>
                    <span class="bg-blue-50 text-brand px-4 py-1.5 rounded-full text-sm font-medium">📚 Academic Excellence</span>
                    <span class="bg-blue-50 text-brand px-4 py-1.5 rounded-full text-sm font-medium">💡 Critical Thinking</span>
                    <span class="bg-blue-50 text-brand px-4 py-1.5 rounded-full text-sm font-medium">🤝 Integrity</span>
                </div>
                <a href="<?php echo e(url('/about')); ?>" class="inline-block bg-navy hover:bg-navyDark text-white font-bold px-8 py-4 rounded-lg">Learn Our Story</a>
            </div>
        </div>
    </section>

    
    <section class="w-full px-10 py-24 bg-gray-50">
        <div class="text-center mb-16">
            <p class="text-gray-500 text-sm font-bold tracking-[0.3em] mb-2">ACADEMICS</p>
            <h2 class="font-serif text-5xl font-bold text-navy mb-4">Our Programmes</h2>
            <div class="w-12 h-1 bg-green mx-auto mb-6"></div>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                Choose from six comprehensive academic tracks designed to develop well-rounded, critical-thinking future leaders.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php
                $programmeDescriptions = [
                    'General Science' => 'Biology, Chemistry, Physics, Geography, Computing and Additional Mathematics.',
                    'General Arts' => 'History, Government, Literature, Languages, Economics and Social Sciences.',
                    'Business' => 'Financial Accounting, Cost Accounting, Economics, ICT and Additional Maths.',
                    'Visual Arts' => 'Ceramics, Art & Design Foundation, Art & Design Studio, Elective ICT.',
                    'Home Economics' => 'Food & Nutrition, Clothing & Textiles, Management in Living, Economics.',
                    'Fashion' => 'Fashion Design, Textiles, Clothing Construction and Creative Studies.',
                ];
            ?>
            <?php $__currentLoopData = config('app.school.programmes'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $programme): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 border-l-4 border-green">
                    <div class="w-12 h-12 bg-navy text-white rounded-xl flex items-center justify-center mb-6 text-xl font-bold">
                        <?php echo e(substr($programme, 0, 1)); ?>

                    </div>
                    <h3 class="font-serif text-2xl font-bold text-navy mb-3"><?php echo e($programme); ?></h3>
                    <p class="text-gray-600 leading-relaxed text-sm">
                        <?php echo e($programmeDescriptions[$programme] ?? 'A comprehensive academic track under the Ghana Education Service syllabus.'); ?>

                    </p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="text-center mt-12">
            <a href="<?php echo e(url('/academics')); ?>" class="inline-block bg-navy hover:bg-navyDark text-white font-bold px-8 py-4 rounded-lg">View All Programmes</a>
        </div>
    </section>

    
    <section class="w-full px-10 py-24 bg-white">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div>
                <img src="<?php echo e(asset('images/headmaster.jpg')); ?>" alt="Headmaster" class="w-full h-[500px] object-cover rounded-2xl shadow-lg">
            </div>
            <div>
                <p class="text-green text-sm font-bold tracking-[0.3em] mb-3">FROM THE HEADMASTER'S DESK</p>
                <h2 class="font-serif text-5xl font-bold text-navy mb-6 leading-tight">A Word from Our Leader</h2>
                <div class="w-12 h-1 bg-green mb-8"></div>
                <p class="text-gray-600 text-lg leading-relaxed mb-6">
                    Welcome to <?php echo e(config('app.school.name')); ?> — a school where we believe in developing the whole person: academically, morally, and socially.
                </p>
                <p class="text-gray-600 text-lg leading-relaxed mb-6">
                    Our school is built on the values of discipline, hard work, integrity and academic excellence. Whether you are a prospective student, a parent, or a member of our alumni community, we are delighted to have you here.
                </p>
                <p class="text-gray-600 text-lg leading-relaxed italic mb-8">
                    Together, we live our motto: <?php echo e(config('app.school.motto')); ?> (<?php echo e(config('app.school.motto_en')); ?>).
                </p>
                <p class="font-serif font-bold text-navy text-xl mb-1"><?php echo e(config('app.school.headmaster')); ?></p>
                <p class="text-gray-500 mb-8">Headmaster, <?php echo e(config('app.school.name')); ?></p>
                <a href="<?php echo e(url('/staff')); ?>" class="inline-block bg-green hover:bg-greenDark text-white font-bold px-8 py-4 rounded-lg">Meet Our Leadership</a>
            </div>
        </div>
    </section>

    
    <section class="bg-navy py-24">
        <div class="w-full px-10 text-center">
            <h2 class="font-serif text-5xl font-bold text-white mb-6">Ready to Join <?php echo e(config('app.school.short_name')); ?>?</h2>
            <p class="text-white text-xl max-w-2xl mx-auto mb-10">
                Applications are now open. Complete your admission process online through our secure student portal — no need to visit the school physically.
            </p>
            <div class="flex justify-center space-x-4">
                <a href="<?php echo e(url('/admissions')); ?>" class="bg-green hover:bg-greenDark text-white font-bold px-8 py-4 rounded-lg text-lg">Apply Online Now</a>
                <a href="<?php echo e(url('/admissions')); ?>" class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-navyDark font-bold px-8 py-4 rounded-lg text-lg transition">Admission Information</a>
            </div>
        </div>
    </section>

    
    <section class="w-full px-10 py-24 bg-gray-50">
        <div class="text-center mb-16">
            <p class="text-gray-500 text-sm font-bold tracking-[0.3em] mb-2">STAY INFORMED</p>
            <h2 class="font-serif text-5xl font-bold text-navy mb-4">Latest News &amp; Events</h2>
            <div class="w-12 h-1 bg-green mx-auto"></div>
        </div>

        <?php if(isset($news) && $news->count() > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php $__currentLoopData = $news; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
            <div class="text-center text-gray-500">No news yet.</div>
        <?php endif; ?>

        <div class="text-center mt-12">
            <a href="<?php echo e(url('/news')); ?>" class="inline-block bg-navy hover:bg-navyDark text-white font-bold px-8 py-4 rounded-lg">View All News</a>
        </div>
    </section>

    
    <section class="w-full px-10 py-24 bg-white">
        <div class="text-center mb-16">
            <p class="text-gray-500 text-sm font-bold tracking-[0.3em] mb-2">CAMPUS LIFE</p>
            <h2 class="font-serif text-5xl font-bold text-navy mb-4">Life at <?php echo e(config('app.school.name')); ?></h2>
            <div class="w-12 h-1 bg-green mx-auto mb-6"></div>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                A vibrant boarding and day school community with modern facilities, dormitories, labs, and a rich student life.
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="col-span-2 row-span-2 rounded-2xl overflow-hidden">
                <img src="<?php echo e(asset('images/campus-1.jpg')); ?>" alt="Campus" class="w-full h-full object-cover">
            </div>
            <div class="rounded-2xl overflow-hidden">
                <img src="<?php echo e(asset('images/campus-2.jpg')); ?>" alt="ICT Laboratory" class="w-full h-48 object-cover">
            </div>
            <div class="rounded-2xl overflow-hidden">
                <img src="<?php echo e(asset('images/campus-3.jpg')); ?>" alt="Dormitory" class="w-full h-48 object-cover">
            </div>
            <div class="rounded-2xl overflow-hidden">
                <img src="<?php echo e(asset('images/campus-4.jpg')); ?>" alt="Classroom" class="w-full h-48 object-cover">
            </div>
            <div class="rounded-2xl overflow-hidden">
                <img src="<?php echo e(asset('images/campus-5.jpg')); ?>" alt="School Compound" class="w-full h-48 object-cover">
            </div>
        </div>

        <div class="text-center mt-12">
            <a href="<?php echo e(url('/gallery')); ?>" class="inline-block bg-navy hover:bg-navyDark text-white font-bold px-8 py-4 rounded-lg">View Full Gallery</a>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Na me\OneDrive\Documents\Project\School site\resources\views/welcome.blade.php ENDPATH**/ ?>