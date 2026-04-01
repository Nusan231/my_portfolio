@extends('layouts.public')

@section('content')
<!-- Hero Section -->
<section id="home" class="min-h-screen flex items-center justify-center pt-20 pb-12 relative overflow-hidden">
    <!-- Background Decor -->
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-indigo-600/20 rounded-full blur-[100px] pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-purple-600/20 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col items-center text-center relative z-10">
        <div data-aos="fade-up" class="w-40 h-40 md:w-56 md:h-56 rounded-full overflow-hidden border-4 border-slate-800 shadow-[0_0_30px_rgba(99,102,241,0.2)] mb-8 flex-shrink-0 relative">
            @if($profile && $profile->profile_photo)
                <img src="{{ asset('storage/images/' . $profile->profile_photo) }}" alt="Profile Photo" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full bg-slate-800 flex items-center justify-center text-6xl font-bold bg-clip-text text-transparent bg-gradient-to-br from-indigo-400 to-purple-500">{{ substr(optional($profile)->name ?? 'N', 0, 1) }}</div>
            @endif
        </div>
        <div data-aos="fade-up" data-aos-delay="100">
            <h2 class="text-indigo-400 font-medium tracking-widest text-sm uppercase mb-3">Welcome to my universe</h2>
            <h1 class="text-5xl md:text-7xl font-extrabold mb-6 text-white tracking-tight">
                I'm <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400">{{ optional($profile)->name ?? 'Nusan Agrarin' }}</span>
            </h1>
            <p class="text-xl md:text-2xl text-slate-400 mb-10 max-w-2xl mx-auto font-light leading-relaxed">
                {{ optional($profile)->bio ?? 'Siswa RPL / Junior Web Developer' }}
            </p>
            <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-6">
                <a href="#projects" class="px-8 py-4 bg-indigo-600 hover:bg-indigo-500 text-white rounded-full font-medium transition-all duration-300 shadow-lg shadow-indigo-600/30 hover:shadow-indigo-500/50 hover:-translate-y-1">
                    View My Work
                </a>
                <a href="#contact" class="px-8 py-4 bg-transparent border-2 border-slate-700 hover:border-slate-500 text-white rounded-full font-medium transition-all duration-300 hover:bg-slate-800 hover:-translate-y-1">
                    Contact Me
                </a>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-24 bg-slate-950 relative border-y border-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-3xl md:text-5xl font-bold mb-4 text-white">Behind The Code</h2>
            <div class="w-24 h-1 bg-gradient-to-r from-indigo-500 to-purple-500 mx-auto rounded-full"></div>
        </div>
        <div class="max-w-3xl mx-auto text-lg text-slate-300 leading-relaxed text-center font-light" data-aos="fade-up" data-aos-delay="100">
            <p class="mb-6">
                {{ optional($profile)->bio ?? 'Saya adalah siswa SMK Muhammadiyah jurusan Rekayasa Perangkat Lunak yang akan lulus tahun ini. Saya pribadi yang mampu bekerja dalam tim dan cepat beradaptasi dalam pembelajaran.' }}
            </p>
        </div>
    </div>
</section>

<!-- Skills Section -->
<section id="skills" class="py-24 bg-slate-900 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-3xl md:text-5xl font-bold mb-4 text-white">My Arsenal</h2>
            <div class="w-24 h-1 bg-gradient-to-r from-indigo-500 to-purple-500 mx-auto rounded-full"></div>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-5xl mx-auto">
            @php
                $skills = ['HTML5', 'CSS3', 'JavaScript', 'PHP', 'Laravel 11', 'Tailwind CSS', 'UI/UX Design', 'Git & GitHub'];
            @endphp
            @foreach($skills as $index => $skill)
                <div data-aos="fade-up" data-aos-delay="{{ $index * 50 }}" class="bg-slate-800/50 backdrop-blur-sm rounded-2xl p-6 text-center border border-slate-700/50 hover:border-indigo-500/50 transition-all duration-300 hover:-translate-y-2 hover:shadow-[0_10px_20px_rgba(99,102,241,0.1)] group">
                    <span class="font-medium text-slate-300 group-hover:text-indigo-400 group-hover:scale-110 block transition-all">{{ $skill }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Projects Section -->
<section id="projects" class="py-24 bg-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-3xl md:text-5xl font-bold mb-4 text-white">Featured Projects</h2>
            <div class="w-24 h-1 bg-gradient-to-r from-indigo-500 to-purple-500 mx-auto rounded-full"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($projects as $index => $project)
                <div data-aos="fade-up" data-aos-delay="{{ $index * 100 }}" class="bg-slate-900 rounded-3xl overflow-hidden border border-slate-800 hover:border-indigo-500/50 hover:shadow-2xl hover:shadow-indigo-500/10 transition-all duration-500 flex flex-col h-full group">
                    <div class="h-56 bg-slate-800 relative overflow-hidden">
                        @if($project->image)
                            <img src="{{ asset('storage/images/projects/' . $project->image) }}" alt="{{ $project->title }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-slate-800 to-slate-900">
                                <svg class="w-12 h-12 text-slate-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <span class="text-slate-500 font-medium">No Image</span>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent opacity-80"></div>
                    </div>
                    <div class="p-8 flex flex-col flex-1 relative bg-slate-900 z-10 -mt-4 rounded-t-3xl">
                        <div class="text-xs font-semibold text-indigo-400 mb-3 tracking-wider uppercase">{{ $project->date ? \Carbon\Carbon::parse($project->date)->format('M d, Y') : '' }}</div>
                        <h3 class="text-2xl font-bold mb-3 text-white transition-colors group-hover:text-indigo-300">{{ $project->title }}</h3>
                        <p class="text-slate-400 mb-8 flex-1 line-clamp-3 font-light leading-relaxed">{{ $project->description }}</p>
                        <div class="flex items-center gap-4 mt-auto">
                            <a href="{{ route('projects.show', $project->id) }}" class="flex-1 text-center py-3 bg-slate-800 hover:bg-slate-700 text-white rounded-xl transition duration-300 text-sm font-medium">
                                Details
                            </a>
                            @if($project->link)
                                <a href="{{ $project->link }}" target="_blank" class="flex-1 text-center py-3 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl transition duration-300 shadow-lg shadow-indigo-600/20 text-sm font-medium">
                                    Visit Site <span class="ml-1">→</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-24 bg-slate-900 border-t border-slate-800">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div data-aos="fade-up">
            <h2 class="text-3xl md:text-5xl font-bold mb-4 text-white">Let's Connect</h2>
            <div class="w-24 h-1 bg-gradient-to-r from-indigo-500 to-purple-500 mx-auto rounded-full mb-8"></div>
            <p class="text-slate-400 mb-12 text-lg font-light">Interested in working together? Drop me a message.</p>
            
            <div class="flex items-center justify-center space-x-6">
                @if(optional($profile)->email)
                <a href="mailto:{{ $profile->email }}" class="p-5 bg-slate-800 rounded-2xl hover:bg-indigo-600 hover:-translate-y-2 transition-all duration-300 border border-slate-700 group shadow-lg shadow-black/20" title="{{ $profile->email }}">
                    <svg class="w-7 h-7 text-slate-400 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </a>
                @endif
                
                @if(optional($profile)->phone)
                <a href="tel:{{ $profile->phone }}" class="p-5 bg-slate-800 rounded-2xl hover:bg-indigo-600 hover:-translate-y-2 transition-all duration-300 border border-slate-700 group shadow-lg shadow-black/20" title="{{ $profile->phone }}">
                    <svg class="w-7 h-7 text-slate-400 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                </a>
                @endif
                
                @if(optional($profile)->github_link)
                <a href="{{ $profile->github_link }}" target="_blank" class="p-5 bg-slate-800 rounded-2xl hover:bg-indigo-600 hover:-translate-y-2 transition-all duration-300 border border-slate-700 group shadow-lg shadow-black/20" title="GitHub">
                    <svg class="w-7 h-7 text-slate-400 group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd"></path></svg>
                </a>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
