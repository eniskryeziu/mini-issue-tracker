@extends('layouts.app')
@section('content')
<h1 class="text-3xl font-bold mb-6 text-[var(--color-text)]">
    {{ $tag->exists ? 'Edit' : 'Create' }} Tag
</h1>

<form action="{{ $tag->exists ? route('tags.update', $tag) : route('tags.store') }}" 
      method="POST" class="space-y-6 bg-[var(--color-card)] p-6 rounded-[var(--radius-card)] border border-gray-200">
    @csrf
    @if($tag->exists)
        @method('PUT')
    @endif

    <div>
        <label for="name" class="block text-sm font-medium text-[var(--color-muted)] mb-1">Tag Name</label>
        <input type="text" name="name" id="name" 
               value="{{ old('name', $tag->name) }}" 
               class="w-full border border-gray-300 rounded-[var(--radius-card)] p-2 focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)] transition">
        @error('name') 
            <p class="text-[var(--color-danger)] text-sm mt-1">{{ $message }}</p> 
        @enderror
    </div>

    <div>
        <label for="color" class="block text-sm font-medium text-[var(--color-muted)] mb-1">Color (e.g., #3b82f6)</label>
        <input type="text" name="color" id="color" 
               value="{{ old('color', $tag->color) }}" 
               class="w-full border border-gray-300 rounded-[var(--radius-card)] p-2 focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)] transition">
        @error('color') 
            <p class="text-[var(--color-danger)] text-sm mt-1">{{ $message }}</p> 
        @enderror
    </div>

    <button type="submit" 
            class="bg-[var(--color-primary)] text-white px-5 py-2 rounded-[var(--radius-card)] hover:bg-blue-700 transition">
        {{ $tag->exists ? 'Update' : 'Save' }}
    </button>
</form>
@endsection
