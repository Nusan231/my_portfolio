@extends('layouts.public')

@section('title', $project->title . ' | Portfolio')

@section('content')
<div class="min-h-screen pt-24 pb-12 bg-slate-900">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <a href="{{ route('home') }}#projects" class="inline-flex items-center text-slate-400 hover:text-indigo-400 mb-8 transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to Projects
        </a>

        <div class="bg-slate-800 rounded-3xl overflow-hidden border border-slate-700 shadow-2xl" data-aos="fade-up">
            <div class="h-64 sm:h-96 w-full bg-slate-900 relative">
                @if($project->image)
                    <img src="{{ asset('storage/images/projects/' . $project->image) }}" alt="{{ $project->title }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-slate-800 to-slate-900">
                        <svg class="w-16 h-16 text-slate-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="text-slate-500 text-xl font-medium">No Image Available</span>
                    </div>
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-slate-800 via-transparent to-transparent"></div>
            </div>
            
            <div class="p-8 md:p-12 relative -mt-8 bg-slate-800 rounded-t-3xl z-10">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
                    <div>
                        <div class="text-sm font-semibold text-indigo-400 mb-2 tracking-wider uppercase">
                            {{ $project->date ? \Carbon\Carbon::parse($project->date)->format('F d, Y') : 'Unknown Date' }}
                        </div>
                        <h1 class="text-3xl md:text-5xl font-bold text-white">{{ $project->title }}</h1>
                    </div>
                    
                    @if($project->link)
                    <a href="{{ $project->link }}" target="_blank" class="inline-flex items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl transition-all duration-300 shadow-lg shadow-indigo-600/20 font-medium whitespace-nowrap">
                        Visit Project <span class="ml-2">↗</span>
                    </a>
                    @endif
                </div>
                
                <div class="w-full h-px bg-slate-700 mb-8"></div>
                
                <div class="prose prose-invert prose-lg max-w-none text-slate-300 font-light leading-relaxed">
                    {{-- Convert newlines to paragraphs --}}
                    {!! nl2br(e($project->description)) !!}
                </div>
            </div>
        </div>
        
    </div>
</div>
@endsection
