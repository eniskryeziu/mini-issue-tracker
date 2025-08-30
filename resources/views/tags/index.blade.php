@extends('layouts.app')
@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<h1 class="text-3xl font-bold mb-6 text-[var(--color-text)]">Tags</h1>

<a href="{{ route('tags.create') }}" 
   class="bg-[var(--color-primary)] text-white px-5 py-2 rounded-[var(--radius-card)] hover:bg-blue-700 transition inline-block mb-6">
   Create Tag
</a>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach ($tags as $tag)
        <div class="bg-[var(--color-card)] rounded-[var(--radius-card)] border border-gray-200 p-6 flex flex-col justify-between">
            <div>
                <span class="inline-block px-3 py-1 rounded font-medium text-sm mb-4 w-full text-center"
                      @if($tag->color)
                        style="background-color: {{ $tag->color }}; color: #fff;"
                      @else
                        class="bg-gray-200 text-gray-800"
                      @endif>
                    {{ $tag->name }}
                </span>
            </div>

            <div class="flex items-center justify-center space-x-6 mt-2">
                <a href="{{ route('tags.edit', $tag) }}" 
                   class="text-[var(--color-primary)] font-medium hover:underline transition text-sm">
                   Edit
                </a>
                <button type="button" 
                        onclick="openDeleteModal('{{ $tag->id }}', '{{ addslashes($tag->name) }}', '{{ $tag->color ?? '' }}')" 
                        class="text-[var(--color-danger)] font-medium hover:underline transition text-sm">
                    Delete
                </button>
            </div>
        </div>
    @endforeach
</div>

<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-[var(--radius-card)] p-6 max-w-md w-full mx-4 shadow-xl">
        <div class="flex items-center mb-4">
            <div class="flex-shrink-0 w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-medium text-gray-900">Delete Tag</h3>
            </div>
        </div>
        
        <div class="mb-6">
            <p class="text-sm text-gray-500 mb-3">
                Are you sure you want to delete the tag 
                <span id="tagPreview" class="inline-block px-2 py-1 rounded text-xs font-medium mx-1"></span>?
            </p>
            <p class="text-sm text-gray-500">
                This action cannot be undone and will remove this tag from all associated issues.
            </p>
        </div>
        
        <div class="flex justify-end space-x-3">
            <button type="button" 
                    onclick="closeDeleteModal()" 
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition">
                Cancel
            </button>
            <button type="button" 
                    onclick="confirmDelete()" 
                    class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md hover:bg-red-700 transition">
                Delete Tag
            </button>
        </div>
    </div>
</div>


<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script>
let currentTagId = null;

function openDeleteModal(tagId, tagName, tagColor) {
    currentTagId = tagId;
    
    // Update the tag preview in the modal
    const tagPreview = document.getElementById('tagPreview');
    tagPreview.textContent = tagName;
    document.getElementById('deleteModal').classList.remove('hidden');
    document.getElementById('deleteModal').classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    document.getElementById('deleteModal').classList.remove('flex');
    document.body.style.overflow = 'auto';
    currentTagId = null;
}

function confirmDelete() {
    if (currentTagId) {
        const form = document.getElementById('deleteForm');
        form.action = `/tags/${currentTagId}`;
        form.submit();
    }
}

document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteModal();
    }
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && !document.getElementById('deleteModal').classList.contains('hidden')) {
        closeDeleteModal();
    }
});
</script>
@endsection