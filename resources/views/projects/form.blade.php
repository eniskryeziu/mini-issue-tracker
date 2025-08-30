@extends('layouts.app')
@section('content')
<h1 class="text-3xl font-bold mb-6 text-[var(--color-text)]">
    {{ $project->exists ? 'Edit' : 'Create' }} Project
</h1>

<form action="{{ $project->exists ? route('projects.update', $project) : route('projects.store') }}" method="POST" class="space-y-6 bg-[var(--color-card)] p-6 rounded-[var(--radius-card)] border border-gray-200">
    @csrf
    @if($project->exists) @method('PUT') @endif

    <div>
        <label for="name" class="block text-sm font-medium text-[var(--color-muted)] mb-1">Project Name</label>
        <input type="text" name="name" id="name" value="{{ old('name', $project->name) }}" 
            class="w-full border border-gray-300 rounded-[var(--radius-card)] p-2 focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)] transition">
        @error('name') <p class="text-[var(--color-danger)] text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-[var(--color-muted)] mb-1">Description</label>
        <textarea name="description" id="description" 
            class="w-full border border-gray-300 rounded-[var(--radius-card)] p-2 focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)] transition">{{ old('description', $project->description) }}</textarea>
        @error('description') <p class="text-[var(--color-danger)] text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="start_date" class="block text-sm font-medium text-[var(--color-muted)] mb-1">Start Date</label>
            <input type="date" name="start_date" id="start_date"
       value="{{ old('start_date', $project->exists ? $project->start_date : now()->format('Y-m-d')) }}"
       class="w-full border border-gray-300 rounded-[var(--radius-card)] p-2 focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)] transition">
            @error('start_date') <p class="text-[var(--color-danger)] text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="deadline" class="block text-sm font-medium text-[var(--color-muted)] mb-1">Deadline</label>
            <input type="date" name="deadline" id="deadline"
       value="{{ old('deadline', $project->exists ? $project->deadline : now()->format('Y-m-d')) }}"
       class="w-full border border-gray-300 rounded-[var(--radius-card)] p-2 focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)] transition">
            @error('deadline') <p class="text-[var(--color-danger)] text-sm mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <button type="submit" class="bg-[var(--color-primary)] text-white px-5 py-2 rounded-[var(--radius-card)] hover:bg-blue-700 transition">
        Save
    </button>
</form>
@endsection
