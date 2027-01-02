<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - {{ config('app.school.short_name') }}</title>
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
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100 flex h-screen overflow-hidden">

    <aside class="w-64 bg-brand text-white flex flex-col">
        <div class="h-20 flex items-center px-6 space-x-3 border-b border-brand-dark">
            <img src="{{ asset(config('app.school.logo')) }}" alt="Logo" class="w-9 h-9 rounded-full object-cover">
            <div>
                <p class="font-bold leading-tight">{{ config('app.school.short_name') }}</p>
                <p class="text-xs text-blue-200">Admin</p>
            </div>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 rounded font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-brand-dark' : 'hover:bg-brand-dark' }}">Dashboard</a>
            <a href="{{ route('admin.students.index') }}" class="block px-4 py-2 rounded font-semibold transition {{ request()->routeIs('admin.students.*') ? 'bg-brand-dark' : 'hover:bg-brand-dark' }}">Students</a>
            <a href="{{ route('admin.admissions.index') }}" class="block px-4 py-2 rounded font-semibold transition {{ request()->routeIs('admin.admissions.*') ? 'bg-brand-dark' : 'hover:bg-brand-dark' }}">Admissions</a>
            <a href="{{ route('admin.teachers.index') }}" class="block px-4 py-2 rounded font-semibold transition {{ request()->routeIs('admin.teachers.*') ? 'bg-brand-dark' : 'hover:bg-brand-dark' }}">Teachers</a>
            <a href="{{ route('admin.classes.index') }}" class="block px-4 py-2 rounded font-semibold transition {{ request()->routeIs('admin.classes.*') ? 'bg-brand-dark' : 'hover:bg-brand-dark' }}">Classes</a>
            <a href="{{ route('admin.subjects.index') }}" class="block px-4 py-2 rounded font-semibold transition {{ request()->routeIs('admin.subjects.*') ? 'bg-brand-dark' : 'hover:bg-brand-dark' }}">Subjects</a>
            <a href="{{ route('admin.gallery.index') }}" class="block px-4 py-2 rounded font-semibold transition {{ request()->routeIs('admin.gallery.*') ? 'bg-brand-dark' : 'hover:bg-brand-dark' }}">Gallery</a>
            <a href="{{ route('admin.announcements.index') }}" class="block px-4 py-2 rounded font-semibold transition {{ request()->routeIs('admin.announcements.*') ? 'bg-brand-dark' : 'hover:bg-brand-dark' }}">Announcements</a>
            <a href="{{ route('admin.settings') }}" class="block px-4 py-2 rounded font-semibold transition {{ request()->routeIs('admin.settings') ? 'bg-brand-dark' : 'hover:bg-brand-dark' }}">Settings</a>
        </nav>
    </aside>

    <div class="flex-1 flex flex-col">
        <header class="h-16 bg-white shadow-sm flex items-center justify-between px-8">
            <h2 class="text-xl font-semibold text-gray-800">@yield('title', 'Dashboard')</h2>
            <div class="flex items-center space-x-4">
                <span class="text-gray-600 font-medium">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-500 hover:text-red-700 font-semibold transition">Logout</button>
                </form>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-8">
            @yield('content')
        </main>
    </div>

</body>
</html>