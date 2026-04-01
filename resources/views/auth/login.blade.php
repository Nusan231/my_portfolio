@extends('layouts.public')

@section('title', 'Login | Admin Panel')

@section('content')
<div class="min-h-screen flex items-center justify-center pt-16 bg-slate-900 pb-12">
    <div class="max-w-md w-full px-6 py-8 bg-slate-800 rounded-2xl shadow-2xl border border-slate-700" data-aos="zoom-in">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-white mb-2">Admin Panel</h2>
            <p class="text-slate-400">Sign in to manage your portfolio</p>
        </div>

        @if($errors->any())
            <div class="bg-red-500/10 border border-red-500/50 text-red-400 p-4 rounded-xl mb-6">
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-slate-300 mb-2">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full px-4 py-3 bg-slate-900 border border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-white transition-all outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-300 mb-2">Password</label>
                <input id="password" type="password" name="password" required class="w-full px-4 py-3 bg-slate-900 border border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-white transition-all outline-none">
            </div>

            <button type="submit" class="w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-medium transition-colors shadow-lg shadow-indigo-600/20">
                Sign In
            </button>
        </form>
        
        <div class="mt-6 text-center">
            <a href="{{ route('home') }}" class="text-sm text-slate-400 hover:text-indigo-400 transition-colors">
                &larr; Back to Portfolio
            </a>
        </div>
    </div>
</div>
@endsection
