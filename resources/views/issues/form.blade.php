@extends('layouts.app')
@section('content')

    <h1 class="text-2xl font-bold mb-6">
        {{ $issue->exists ? 'Edit' : 'Create' }} Issue for 
        <span class="text-blue-600">{{ $project->name }}</span>
    </h1>

    <form action="{{ $issue->exists ? route('issues.update', $issue) : route('projects.issues.store', $project) }}" 
        method="POST" class="space-y-6 bg-[var(--color-card)] p-6 rounded-[var(--radius-card)] border border-gray-200">
        @csrf
        @if($issue->exists)
            @method('PUT')
        @endif

        <div>
            <label for="title" class="block font-medium mb-1">Title</label>
            <input type="text" name="title" id="title" value="{{ old('title', $issue->title) }}" 
                class="w-full border border-gray-300 rounded-lg p-2 focus:ring-blue-500 focus:border-blue-500">
            @error('title') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>


        <div>
            <label for="description" class="block font-medium mb-1">Description</label>
            <textarea name="description" id="description" rows="4"
                      class="w-full border border-gray-300 rounded-lg p-2 focus:ring-blue-500 focus:border-blue-500">{{ old('description', $issue->description) }}</textarea>
            @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="status" class="block font-medium mb-1">Status</label>
            <select name="status" id="status" 
                    class="w-full border border-gray-300 rounded-lg p-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="open" {{ old('status', $issue->status) == 'open' ? 'selected' : '' }}>Open</option>
                <option value="in_progress" {{ old('status', $issue->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="closed" {{ old('status', $issue->status) == 'closed' ? 'selected' : '' }}>Closed</option>
            </select>
            @error('status') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="priority" class="block font-medium mb-1">Priority</label>
            <select name="priority" id="priority" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="low" {{ old('priority', $issue->priority) == 'low' ? 'selected' : '' }}>Low</option>
                <option value="medium" {{ old('priority', $issue->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                <option value="high" {{ old('priority', $issue->priority) == 'high' ? 'selected' : '' }}>High</option>
            </select>
            @error('priority') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>


        <div>
            <label for="due_date" class="block font-medium mb-1">Due Date</label>
            <input type="date" name="due_date" id="due_date" 
                value="{{ old('due_date', $issue->exists ? $issue->due_date : now()->format('Y-m-d')) }}" 
                class="w-full border border-gray-300 rounded-lg p-2 focus:ring-blue-500 focus:border-blue-500">

            @error('due_date') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mt-4">
            <button type="submit" class="bg-[var(--color-primary)] text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                Save
            </button>
        </div>
    </form>

@endsection
