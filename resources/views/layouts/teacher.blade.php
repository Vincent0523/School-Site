<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard - {{ config('app.school.short_name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            DEFAULT: '#1E40AF',
                            light: '#EFF6FF',
                            dark: '#1E3A8A',
                            yellow: '#FACC15',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden font-sans">

    <aside class="w-64 bg-brand text-white flex flex-col">
        <div class="h-24 flex items-center px-6 space-x-3">
            <img src="{{ asset(config('app.school.logo')) }}" alt="Logo" class="w-10 h-10 rounded-full object-cover">
            <span class="text-lg font-bold tracking-wide">{{ config('app.school.short_name') }}</span>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="{{ route('teacher.dashboard') }}" class="flex items-center space-x-4 px-4 py-3 rounded-xl font-medium {{ request()->routeIs('teacher.dashboard') ? 'bg-brand-dark text-white' : 'text-gray-300 hover:bg-brand-dark hover:text-white transition' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                <span>My Classes</span>
            </a>
            <a href="{{ route('teacher.attendance.index') }}" class="flex items-center space-x-4 px-4 py-3 rounded-xl font-medium {{ request()->routeIs('teacher.attendance.*') ? 'bg-brand-dark text-white' : 'text-gray-300 hover:bg-brand-dark hover:text-white transition' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span>Attendance</span>
            </a>
            <a href="{{ route('teacher.settings') }}" class="flex items-center space-x-4 px-4 py-3 rounded-xl font-medium {{ request()->routeIs('teacher.settings') ? 'bg-brand-dark text-white' : 'text-gray-300 hover:bg-brand-dark hover:text-white transition' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span>Settings</span>
            </a>
        </nav>
    </aside>

    <div class="flex-1 flex flex-col h-screen overflow-y-auto">
        <header class="h-24 px-8 flex items-center justify-between bg-gray-50">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900">@yield('page_title')</h1>
                <p class="text-gray-500 mt-1">Teacher Portal</p>
            </div>
            <div class="flex items-center space-x-4">
                <button class="flex items-center space-x-2 bg-white px-4 py-2 rounded-full shadow-sm border border-gray-200">
                    <span class="font-bold text-gray-800">{{ auth()->user()->name }}</span>
                </button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm font-semibold text-red-500 hover:text-red-700">Logout</button>
                </form>
            </div>
        </header>

        <main class="px-8 pb-12">
            @yield('content')
        </main>
    </div>

</body>
</html>