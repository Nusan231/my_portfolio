@extends('layouts.admin')

@section('header', 'Edit Project')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 max-w-4xl">
    <form method="POST" action="{{ route('admin.projects.update', $project) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        @if($errors->any())
            <div class="bg-red-50 text-red-600 p-4 rounded-lg text-sm border border-red-100">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-6">
            <div>
                <label for="title" class="block text-sm font-medium text-slate-700 mb-1">Project Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" id="title" value="{{ old('title', $project->title) }}" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all">
            </div>

            <div>
                <label for="date" class="block text-sm font-medium text-slate-700 mb-1">Project Date</label>
                <input type="date" name="date" id="date" value="{{ old('date', $project->date) }}" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all">
            </div>

            <div>
                <label for="link" class="block text-sm font-medium text-slate-700 mb-1">Project Link (GitHub / Deploy)</label>
                <input type="url" name="link" id="link" value="{{ old('link', $project->link) }}" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all" placeholder="https://...">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Current Image</label>
                @if($project->image)
                    <div class="mb-3 h-32 w-48 rounded-lg overflow-hidden border border-slate-200">
                        <img src="{{ asset('storage/images/projects/' . $project->image) }}" class="h-full w-full object-cover">
                    </div>
                @else
                    <div class="mb-3 text-sm text-slate-500">No image uploaded.</div>
                @endif
                <label for="image" class="block text-sm font-medium text-slate-700 mb-1">Update Image (Thumbnail)</label>
                <input type="file" name="image" id="image" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition-all cursor-pointer">
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Description <span class="text-red-500">*</span></label>
                <textarea name="description" id="description" rows="5" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all">{{ old('description', $project->description) }}</textarea>
            </div>
        </div>

        <div class="flex justify-end pt-4 border-t border-slate-100 gap-3">
            <a href="{{ route('admin.projects.index') }}" class="px-6 py-2.5 bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 rounded-lg font-medium transition-colors">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-medium transition-colors border border-transparent">
                Update Project
            </button>
        </div>
    </form>
</div>
@endsection
