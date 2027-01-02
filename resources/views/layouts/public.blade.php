<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.school.name') }} - @yield('title', 'Home')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Playfair Display"', 'serif'],
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        navy: '#0F2A5C',
                        navyDark: '#0A1E44',
                        brand: '#1E40AF',
                        brandlight: '#EFF6FF',
                        green: '#16A34A',
                        greenDark: '#15803D',
                    }
                }
            }
        }
    </script>
    <style>
        .nav-item:hover .dropdown { opacity: 1; visibility: visible; transform: translateY(0); }
        .dropdown { opacity: 0; visibility: hidden; transform: translateY(-4px); transition: opacity .15s ease, transform .15s ease, visibility .15s; }
    </style>
</head>
<body class="bg-white flex flex-col min-h-screen text-gray-800 font-sans">

    <!-- Top info strip -->
    <div class="bg-navy text-white text-sm">
        <div class="w-full px-10 py-2 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <svg class="w-4 h-4 text-green" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                <span>{{ config('app.school.district') }}, {{ config('app.school.region') }}, Ghana</span>
            </div>
            <div class="flex items-center space-x-6">
                <span>📞 {{ config('app.school.phone') }}</span>
                <span>✉ {{ config('app.school.email') }}</span>
            </div>
        </div>
    </div>

    <!-- Main navbar -->
    <nav class="bg-navy text-white sticky top-0 z-50 border-b-[3px] border-green">
        <div class="w-full px-10 py-3 flex justify-between items-center">
            <a href="{{ url('/') }}" class="flex items-center space-x-3">
                <img src="{{ asset(config('app.school.logo')) }}" alt="Logo" class="w-14 h-14 rounded-full bg-white object-cover p-0.5">
                <div>
                    <p class="font-serif text-lg font-bold leading-tight text-white">{{ config('app.school.name') }}</p>
                    <p class="text-[11px] text-green tracking-widest font-semibold uppercase">{{ config('app.school.motto_en') }}</p>
                </div>
            </a>

            <div class="hidden lg:flex items-center space-x-1 text-base font-medium">
                {{-- HOME --}}
                <a href="{{ url('/') }}" class="relative px-4 py-2 rounded-md transition {{ request()->is('/') ? 'bg-blue-700/60 text-white' : 'hover:bg-green' }}">
                    Home
                    @if(request()->is('/'))
                        <span class="absolute left-1/2 -translate-x-1/2 bottom-0 w-8 h-[3px] bg-green rounded-t"></span>
                    @endif
                </a>

                {{-- ABOUT --}}
                <div class="nav-item relative">
                    <button class="relative px-4 py-2 rounded-md flex items-center space-x-1 transition {{ request()->is('about*') ? 'bg-blue-700/60 text-white' : 'hover:bg-green' }}">
                        <span>About</span>
                        <svg class="w-3 h-3 opacity-70" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                        @if(request()->is('about*'))
                            <span class="absolute left-1/2 -translate-x-1/2 bottom-0 w-8 h-[3px] bg-green rounded-t"></span>
                        @endif
                    </button>
                    <div class="dropdown absolute left-0 top-full pt-2 w-60 z-50">
                        <div class="bg-white text-gray-800 rounded-xl shadow-2xl py-3 overflow-hidden">
                            <a href="{{ url('/about') }}" class="block px-6 py-2.5 hover:bg-blue-50">Overview</a>
                            <a href="{{ url('/about/history') }}" class="block px-6 py-2.5 hover:bg-blue-50">History</a>
                            <a href="{{ url('/about/mission') }}" class="block px-6 py-2.5 hover:bg-blue-50">Vision &amp; Mission</a>
                            <a href="{{ url('/about/leadership') }}" class="block px-6 py-2.5 hover:bg-blue-50">Leadership</a>
                            <a href="{{ url('/about/governors') }}" class="block px-6 py-2.5 hover:bg-blue-50">Board of Governors</a>
                            <a href="{{ url('/about/pta') }}" class="block px-6 py-2.5 hover:bg-blue-50">PTA</a>
                        </div>
                    </div>
                </div>

                {{-- ACADEMICS --}}
                <div class="nav-item relative">
                    <button class="relative px-4 py-2 rounded-md flex items-center space-x-1 transition {{ request()->is('academics*') ? 'bg-blue-700/60 text-white' : 'hover:bg-green' }}">
                        <span>Academics</span>
                        <svg class="w-3 h-3 opacity-70" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                        @if(request()->is('academics*'))
                            <span class="absolute left-1/2 -translate-x-1/2 bottom-0 w-8 h-[3px] bg-green rounded-t"></span>
                        @endif
                    </button>
                    <div class="dropdown absolute left-0 top-full pt-2 w-60 z-50">
                        <div class="bg-white text-gray-800 rounded-xl shadow-2xl py-3 overflow-hidden">
                            <a href="{{ url('/academics') }}" class="block px-6 py-2.5 hover:bg-blue-50">All Programmes</a>
                            <a href="{{ url('/academics/general-arts') }}" class="block px-6 py-2.5 hover:bg-blue-50">General Arts</a>
                            <a href="{{ url('/academics/general-science') }}" class="block px-6 py-2.5 hover:bg-blue-50">General Science</a>
                            <a href="{{ url('/academics/business') }}" class="block px-6 py-2.5 hover:bg-blue-50">Business</a>
                            <a href="{{ url('/academics/visual-arts') }}" class="block px-6 py-2.5 hover:bg-blue-50">Visual Arts</a>
                            <a href="{{ url('/academics/home-economics') }}" class="block px-6 py-2.5 hover:bg-blue-50">Home Economics</a>
                            <a href="{{ url('/academics/fashion') }}" class="block px-6 py-2.5 hover:bg-blue-50">Fashion</a>
                        </div>
                    </div>
                </div>

                {{-- ADMISSIONS --}}
                <a href="{{ url('/admissions') }}" class="relative px-4 py-2 rounded-md transition {{ request()->is('admissions') ? 'bg-blue-700/60 text-white' : 'hover:bg-green' }}">
                    Admissions
                    @if(request()->is('admissions'))
                        <span class="absolute left-1/2 -translate-x-1/2 bottom-0 w-8 h-[3px] bg-green rounded-t"></span>
                    @endif
                </a>

                {{-- CAMPUS LIFE --}}
                <div class="nav-item relative">
                    <button class="relative px-4 py-2 rounded-md flex items-center space-x-1 transition {{ request()->is('campus*') ? 'bg-blue-700/60 text-white' : 'hover:bg-green' }}">
                        <span>Campus Life</span>
                        <svg class="w-3 h-3 opacity-70" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                        @if(request()->is('campus*'))
                            <span class="absolute left-1/2 -translate-x-1/2 bottom-0 w-8 h-[3px] bg-green rounded-t"></span>
                        @endif
                    </button>
                    <div class="dropdown absolute left-0 top-full pt-2 w-60 z-50">
                        <div class="bg-white text-gray-800 rounded-xl shadow-2xl py-3 overflow-hidden">
                            <a href="{{ url('/campus') }}" class="block px-6 py-2.5 hover:bg-blue-50">Overview</a>
                            <a href="{{ url('/campus/boarding') }}" class="block px-6 py-2.5 hover:bg-blue-50">Boarding Houses</a>
                            <a href="{{ url('/campus/clubs') }}" class="block px-6 py-2.5 hover:bg-blue-50">Clubs &amp; Societies</a>
                            <a href="{{ url('/campus/gallery') }}" class="block px-6 py-2.5 hover:bg-blue-50">Gallery</a>
                        </div>
                    </div>
                </div>

                {{-- NEWS & BLOG --}}
                <div class="nav-item relative">
                    <button class="relative px-4 py-2 rounded-md flex items-center space-x-1 transition {{ request()->is('news*') || request()->is('blog*') || request()->is('pen-news*') ? 'bg-blue-700/60 text-white' : 'hover:bg-green' }}">
                        <span>News &amp; Blog</span>
                        <svg class="w-3 h-3 opacity-70" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                        @if(request()->is('news*') || request()->is('blog*') || request()->is('pen-news*'))
                            <span class="absolute left-1/2 -translate-x-1/2 bottom-0 w-8 h-[3px] bg-green rounded-t"></span>
                        @endif
                    </button>
                    <div class="dropdown absolute left-0 top-full pt-2 w-60 z-50">
                        <div class="bg-white text-gray-800 rounded-xl shadow-2xl py-3 overflow-hidden">
                            <a href="{{ url('/news') }}" class="block px-6 py-2.5 hover:bg-blue-50">News &amp; Announcements</a>
                            <a href="{{ url('/blog') }}" class="block px-6 py-2.5 hover:bg-blue-50">School Blog</a>
                            <a href="{{ url('/pen-news') }}" class="block px-6 py-2.5 hover:bg-blue-50">✏ Pen News</a>
                        </div>
                    </div>
                </div>

                {{-- CONTACT --}}
                <a href="{{ url('/contact') }}" class="relative px-4 py-2 rounded-md transition {{ request()->is('contact') ? 'bg-blue-700/60 text-white' : 'hover:bg-green' }}">
                    Contact
                    @if(request()->is('contact'))
                        <span class="absolute left-1/2 -translate-x-1/2 bottom-0 w-8 h-[3px] bg-green rounded-t"></span>
                    @endif
                </a>
            </div>

            <a href="{{ url('/login') }}" class="bg-green hover:bg-greenDark text-white px-5 py-2.5 rounded font-semibold text-base whitespace-nowrap transition">
                {{ config('app.school.short_name') }} Portal
            </a>
        </div>
    </nav>

    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-navyDark text-white pt-16 pb-6">
        <div class="w-full px-10">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">
                <div>
                    <div class="flex items-center space-x-3 mb-5">
                        <img src="{{ asset(config('app.school.logo')) }}" alt="Logo" class="w-16 h-16 rounded-full bg-white object-cover p-1">
                        <div>
                            <p class="font-serif text-xl font-bold text-white leading-tight">{{ config('app.school.name') }}</p>
                            <p class="text-[11px] text-green tracking-widest font-semibold uppercase">{{ config('app.school.motto_en') }}</p>
                        </div>
                    </div>
                    <p class="text-white/90 text-sm leading-relaxed">
                        A citadel of inclusive secondary education for all learners. Located in {{ config('app.school.district') }}, {{ config('app.school.region') }}.
                    </p>
                </div>

                <div>
                    <h3 class="text-green font-bold tracking-widest text-sm uppercase mb-5">Quick Links</h3>
                    <ul class="space-y-3 text-sm text-white">
                        <li><a href="{{ url('/about/history') }}" class="hover:text-green">Our History</a></li>
                        <li><a href="{{ url('/about/leadership') }}" class="hover:text-green">Leadership</a></li>
                        <li><a href="{{ url('/academics') }}" class="hover:text-green">Programmes</a></li>
                        <li><a href="{{ url('/admissions') }}" class="hover:text-green">Admissions</a></li>
                        <li><a href="{{ url('/campus/gallery') }}" class="hover:text-green">Gallery</a></li>
                        <li><a href="{{ url('/news') }}" class="hover:text-green">News &amp; Events</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-green font-bold tracking-widest text-sm uppercase mb-5">Programmes</h3>
                    <ul class="space-y-3 text-sm text-white">
                        <li><a href="{{ url('/academics/general-arts') }}" class="hover:text-green">General Arts</a></li>
                        <li><a href="{{ url('/academics/general-science') }}" class="hover:text-green">General Science</a></li>
                        <li><a href="{{ url('/academics/business') }}" class="hover:text-green">Business</a></li>
                        <li><a href="{{ url('/academics/visual-arts') }}" class="hover:text-green">Visual Arts</a></li>
                        <li><a href="{{ url('/academics/home-economics') }}" class="hover:text-green">Home Economics</a></li>
                        <li><a href="{{ url('/academics/fashion') }}" class="hover:text-green">Fashion</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-green font-bold tracking-widest text-sm uppercase mb-5">Contact Us</h3>
                    <ul class="space-y-4 text-sm text-white">
                        <li class="flex items-start space-x-3">
                            <span class="text-green mt-0.5">📍</span>
                            <span>{{ config('app.school.address') }}<br>{{ config('app.school.district') }}, {{ config('app.school.region') }}, Ghana</span>
                        </li>
                        <li class="flex items-start space-x-3">
                            <span class="text-green mt-0.5">📞</span>
                            <span>{{ config('app.school.phone') }}</span>
                        </li>
                        <li class="flex items-start space-x-3">
                            <span class="text-green mt-0.5">✉</span>
                            <span>{{ config('app.school.email') }}</span>
                        </li>
                    </ul>
                    <div class="flex space-x-3 mt-6">
                        <a href="#" class="w-9 h-9 border border-white/40 rounded flex items-center justify-center text-xs text-white hover:bg-green hover:border-green transition">FB</a>
                        <a href="#" class="w-9 h-9 border border-white/40 rounded flex items-center justify-center text-xs text-white hover:bg-green hover:border-green transition">TW</a>
                        <a href="#" class="w-9 h-9 border border-white/40 rounded flex items-center justify-center text-xs text-white hover:bg-green hover:border-green transition">YT</a>
                    </div>
                </div>
            </div>

            <div class="border-t border-white/20 pt-6 flex flex-col md:flex-row justify-between items-center text-sm text-white">
                <p>&copy; {{ date('Y') }} {{ config('app.school.name') }}. All rights reserved.</p>
                <a href="{{ url('/login') }}" class="hover:text-green mt-3 md:mt-0">{{ config('app.school.short_name') }} Portal</a>
            </div>
        </div>
    </footer>

</body>
</html>