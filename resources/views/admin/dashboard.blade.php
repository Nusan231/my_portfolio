@extends('layouts.admin')

@section('header', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-center space-x-4">
        <div class="p-4 bg-indigo-50 text-indigo-600 rounded-full">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
        </div>
        <div>
            <p class="text-sm font-medium text-slate-500">Total Projects</p>
            <p class="text-3xl font-bold text-slate-800">{{ $projectCount }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-center space-x-4">
        <div class="p-4 bg-purple-50 text-purple-600 rounded-full">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
        </div>
        <div>
            <p class="text-sm font-medium text-slate-500">Welcome Back</p>
            <p class="text-xl font-bold text-slate-800">{{ $user->name }}</p>
        </div>
    </div>
</div>

<div class="mt-8 bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
    <h3 class="text-lg font-semibold text-slate-800 mb-4">Quick Actions</h3>
    <div class="flex gap-4">
        <a href="{{ route('admin.projects.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-colors font-medium text-sm">
            + New Project
        </a>
        <a href="{{ route('profile.edit') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-800 rounded-lg transition-colors font-medium text-sm border border-slate-200">
            Edit Profile
        </a>
    </div>
</div>
@endsection
