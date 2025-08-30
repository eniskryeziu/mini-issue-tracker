@extends('layouts.app')
@section('content')

    <div class="flex justify-between">
        <h1 class="text-3xl font-bold mb-6 text-[var(--color-text)]">Projects</h1>
        <h1>Hello, {{ Auth::user()->name }}</h1>
    </div>

    <a href="{{ route('projects.create') }}" class="bg-[var(--color-primary)] text-white px-5 py-2 rounded-[var(--radius-card)] hover:bg-blue-700 transition inline-block mb-6">
        Create Project
    </a>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($projects as $project)
            <div class="bg-[var(--color-card)] rounded-[var(--radius-card)] border border-gray-200 p-6 h-full flex flex-col">
                <div>
                    <h2 class="text-xl font-semibold text-[var(--color-text)] mb-3 min-h-[3rem] flex items-center">
                       <a href="{{ route('projects.show', $project) }}" class="hover:text-[var(--color-primary)] transition line-clamp-2 inline-flex items-center gap-1 group">
                            {{ $project->name }}
                            <svg class="w-5 h-5 opacity-60 transition-all group-hover:opacity-100 group-hover:translate-x-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </a>
                    </h2>
                </div>

                <div class="mb-4 flex-1">
                    <p class="text-[var(--color-muted)] line-clamp-4 leading-relaxed">
                        {{ $project->description ?: 'No description provided.' }}
                    </p>
                </div>

                <div class="mb-4 space-y-3">
                    <div class="grid grid-cols-2 gap-x-4 gap-y-2 text-sm">
                        <div class="text-[var(--color-muted)]">
                            <span class="block font-medium text-xs uppercase tracking-wide mb-1">Start Date</span>
                            <span>{{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('M j, Y') : 'Not set' }}</span>
                        </div>
                        <div class="text-[var(--color-muted)] justify-self-end">
                            <span class="block font-medium text-xs uppercase tracking-wide mb-1">Deadline</span>
                            <span>{{ $project->deadline ? \Carbon\Carbon::parse($project->deadline)->format('M j, Y') : 'Not set' }}</span>
                        </div>
                    </div>
                    
                    <div class="flex justify-between items-center pt-2 border-t border-gray-100">
                        @can('update', $project)

                            @php
                                $css = "";
                            @endphp

                            <div class="flex items-center space-x-4">
                                <a href="{{ route('projects.edit', $project) }}" 
                                class="text-[var(--color-primary)] font-medium hover:underline transition text-sm">
                                    Edit
                                </a>
                                <button type="button" 
                                        onclick="openDeleteModal('{{ $project->id }}', '{{ addslashes($project->name) }}')" 
                                        class="text-[var(--color-danger)] font-medium hover:underline transition text-sm">
                                    Delete
                                </button>
                            </div>
                        @else
                            @php
                                $css = "w-full text-center";
                            @endphp
                        @endcan
                        <div class="bg-red-500 {{ $css }} bg-opacity-10 text-[var(--color-danger)] px-2 py-1 rounded-full text-xs font-medium">
                            {{ $project->issues_count ?? $project->issues->count() }} {{ Str::plural('Issue', $project->issues_count ?? $project->issues->count()) }}
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-gray-100 min-h-[2.5rem] flex items-center">
                     <div class="text-sm text-[var(--color-muted)]">
                            Created by: <span class="font-medium">{{ $project->user->name ?? 'Unknown' }}</span>
                        </div>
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
                    <h3 class="text-lg font-medium text-gray-900">Confirm Delete</h3>
                </div>
            </div>
            
            <div class="mb-6">
                <p class="text-sm text-gray-500">
                    Are you sure you want to delete the project "<span id="projectName" class="font-medium text-gray-900"></span>"? 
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
                    Delete Project
                </button>
            </div>
        </div>
    </div>

    <form id="deleteForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <script>
        let currentProjectId = null;

        function openDeleteModal(projectId, projectName) {
            currentProjectId = projectId;
            document.getElementById('projectName').textContent = projectName;
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteModal').classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            document.getElementById('deleteModal').classList.remove('flex');
            document.body.style.overflow = 'auto';
            currentProjectId = null;
        }

        function confirmDelete() {
            if (currentProjectId) {
                const form = document.getElementById('deleteForm');
                form.action = `/projects/${currentProjectId}`;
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