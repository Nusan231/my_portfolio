<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 font-sans antialiased">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-slate-900 text-white flex flex-col hidden md:flex">
            <div class="h-16 flex items-center justify-center border-b border-slate-800">
                <span class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 to-purple-500">Admin Panel</span>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-2">
                <a href="{{ route('dashboard') }}" class="block px-4 py-2 rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('dashboard') ? 'bg-indigo-600 hover:bg-indigo-700' : '' }}">Dashboard</a>
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('profile.*') ? 'bg-indigo-600 hover:bg-indigo-700' : '' }}">Profile</a>
                <a href="{{ route('admin.projects.index') }}" class="block px-4 py-2 rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('admin.projects.*') ? 'bg-indigo-600 hover:bg-indigo-700' : '' }}">Projects</a>
                <a href="{{ route('home') }}" target="_blank" class="block px-4 py-2 rounded-lg hover:bg-slate-800 transition text-slate-300">View Public Site</a>
            </nav>
            <div class="p-4 border-t border-slate-800">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-red-400 hover:bg-slate-800 rounded-lg transition">Logout</button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-y-auto">
            <!-- Top Header -->
            <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6">
                <div class="text-xl font-semibold text-slate-800">
                    @yield('header')
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm font-medium text-slate-600">{{ auth()->user()->name }}</span>
                </div>
            </header>

            <main class="p-6">
                @if(session('success'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
