<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portfolio | Nusan Agrarin')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-900 text-white font-sans antialiased overflow-x-hidden selection:bg-indigo-500 selection:text-white">
    <!-- Navbar -->
    <nav class="fixed w-full z-50 top-0 transition-all duration-300 backdrop-blur-md bg-slate-900/80 border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('home') }}" class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 to-purple-500">
                    Nusan.
                </a>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-8">
                        <a href="{{ route('home') }}#home" class="hover:text-indigo-400 transition">Home</a>
                        <a href="{{ route('home') }}#about" class="hover:text-indigo-400 transition">About</a>
                        <a href="{{ route('home') }}#skills" class="hover:text-indigo-400 transition">Skills</a>
                        <a href="{{ route('home') }}#projects" class="hover:text-indigo-400 transition">Projects</a>
                        <a href="{{ route('home') }}#contact" class="hover:text-indigo-400 transition">Contact</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="min-h-screen">
        @yield('content')
    </main>

    <footer class="bg-slate-950 py-8 border-t border-slate-800 text-center text-slate-400">
        <p>&copy; {{ date('Y') }} Nusan Agrarin. All rights reserved.</p>
    </footer>
</body>
</html>
