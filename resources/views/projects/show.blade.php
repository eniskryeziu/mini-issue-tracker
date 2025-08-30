@extends('layouts.app')
@section('content')

    <div class="bg-white p-6 rounded-[var(--radius-card)] mb-6 border">
        <h1 class="text-3xl font-bold mb-2 text-[var(--color-text)]">{{ $project->name }}</h1>
        <p class="text-[var(--color-muted)] mb-6">{{ $project->description }}</p>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-[var(--color-muted)]">
            <p class="font-medium">
                Created by: <span class="font-semibold">{{ $project->user->name }}</span>
            </p>
            <p class="font-medium">
                Start: <span class="font-semibold">{{ $project->start_date ?? 'N/A' }}</span> | 
                Deadline: <span class="font-semibold">{{ $project->deadline ?? 'N/A' }}</span>
            </p>
            <p class="font-medium">
                Total Issues: <span class="font-semibold">{{ $project->issues->count() }}</span>
            </p>
        </div>

        @can('update', $project)
            <div class="flex gap-4 mt-4">
                <a href="{{ route('projects.edit', $project) }}" 
                class="text-[var(--color-primary)] font-medium hover:underline transition text-sm">
                Edit
                </a>

                <button type="button" onclick="openDeleteProjectModal('{{ $project->id }}', '{{ addslashes($project->name) }}')" 
                    class="text-[var(--color-danger)] font-medium hover:underline transition text-sm">
                    Delete
                </button>
            </div>
        @endcan
    </div>

    <a href="{{ route('projects.issues.create', $project) }}" 
    class="bg-[var(--color-primary)] hover:bg-blue-700 text-white px-4 py-2 rounded-[var(--radius-card)] transition mb-6 inline-block">
        Add Issue
    </a>

    <div class="flex flex-wrap gap-2 mb-6">
        <input type="text" id="issue-search" placeholder="Search issues..." 
            class="border border-gray-300 rounded-[var(--radius-card)] p-2 focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)] transition w-full md:w-1/3">

        <select id="status-filter" class="border min-w-[150px] border-gray-300 rounded-[var(--radius-card)] p-2 focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)] transition">
            <option value="">All Statuses</option>
            <option value="open">Open</option>
            <option value="in_progress">In Progress</option>
            <option value="closed">Closed</option>
        </select>

        <select id="priority-filter" class="border min-w-[150px] border-gray-300 rounded-[var(--radius-card)] p-2 focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)] transition">
            <option value="">All Priorities</option>
            <option value="low">Low</option>
            <option value="medium">Medium</option>
            <option value="high">High</option>
        </select>

        <select id="tag-filter" class="border min-w-[150px] border-gray-300 rounded-[var(--radius-card)] p-2 focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)] transition">
            <option value="">All Tags</option>
            @foreach (\App\Models\Tag::all() as $tag)
                <option value="{{ $tag->id }}">{{ $tag->name }}</option>
            @endforeach
        </select>
    </div>

    <h2 class="text-2xl font-semibold mb-4 text-[var(--color-text)]">Issues</h2>
    <div id="issues-list" class="space-y-4">
        @foreach($project->issues as $issue)
        <div class="bg-[var(--color-card)] border border-gray-200 p-4 rounded-[var(--radius-card)] mb-4 flex flex-col">
            <div>
                <h3 class="text-lg font-semibold mb-1">
                    <a href="{{ route('issues.show', $issue) }}" class="text-[var(--color-primary)] hover:underline">
                        {{ $issue->title }}
                    </a>
                </h3>
                <p class="text-[var(--color-muted)] mb-1">{{ $issue->description }}</p>
                <p class="text-sm text-[var(--color-muted)] mb-2">
                    Status: <span class="font-semibold capitalize">{{ $issue->status }}</span> | 
                    Priority: <span class="font-semibold capitalize">{{ $issue->priority }}</span> | 
                    Due: <span class="font-semibold">{{ $issue->due_date ?? 'N/A' }}</span>
                </p>
            </div>

            <div class="flex justify-between items-center flex-wrap gap-3 mt-2">
                <div class="flex flex-wrap gap-2">
                    @foreach($issue->tags as $tag)
                        <span class="inline-block px-2 py-1 rounded-[var(--radius-card)] text-sm font-medium" 
                            style="background-color: {{ $tag->color ?? '#9CA3AF' }}; color: {{ $tag->color ? '#fff' : '#000' }}">
                            {{ $tag->name }}
                        </span>
                    @endforeach
                </div>

                <div class="flex gap-3 items-center">
                        @can("edit", $issue)
                            <a href="{{ route('issues.edit', $issue) }}" class="text-[var(--color-primary)] font-medium hover:underline transition text-sm">
                                Edit
                            </a>
                        @endcan

                        @can("delete", $issue)
                        <button type="button"  onclick="openDeleteIssueModal('{{ $issue->id }}', '{{ addslashes($issue->title) }}')" 
                            class="text-[var(--color-danger)] font-medium hover:underline transition text-sm">
                            Delete
                        </button>
                            
                        @endcan
                    </div>
            </div>
        </div>
        @endforeach
    </div>

    <div id="deleteProjectModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-[var(--radius-card)] p-6 max-w-md w-full mx-4 shadow-xl">
            <div class="flex items-center mb-4">
                <div class="flex-shrink-0 w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-medium text-gray-900">Delete Project</h3>
                </div>
            </div>
            
            <div class="mb-6">
                <p class="text-sm text-gray-500">
                    Are you sure you want to delete the project "<span id="projectName" class="font-medium text-gray-900"></span>"? 
                
                </p>
            </div>
            
            <div class="flex justify-end space-x-3">
                <button type="button" 
                        onclick="closeDeleteProjectModal()" 
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition">
                    Cancel
                </button>
                <button type="button" 
                        onclick="confirmDeleteProject()" 
                        class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md hover:bg-red-700 transition">
                    Delete Project
                </button>
            </div>
        </div>
    </div>

    <div id="deleteIssueModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-[var(--radius-card)] p-6 max-w-md w-full mx-4 shadow-xl">
            <div class="flex items-center mb-4">
                <div class="flex-shrink-0 w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-medium text-gray-900">Delete Issue</h3>
                </div>
            </div>
            
            <div class="mb-6">
                <p class="text-sm text-gray-500">
                    Are you sure you want to delete the issue "<span id="issueName" class="font-medium text-gray-900"></span>"? 
                    
                </p>
            </div>
            
            <div class="flex justify-end space-x-3">
                <button type="button" 
                        onclick="closeDeleteIssueModal()" 
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition">
                    Cancel
                </button>
                <button type="button" 
                        onclick="confirmDeleteIssue()" 
                        class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md hover:bg-red-700 transition">
                    Delete Issue
                </button>
            </div>
        </div>
    </div>

    <form id="deleteProjectForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <form id="deleteIssueForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <script>
        let currentProjectId = null;
        let currentIssueId = null;
        let canEditIssue = @json(auth()->user()->can('update', $project));
        let canDeleteIssue = @json(auth()->user()->can('delete', $project));


        function openDeleteProjectModal(projectId, projectName) {
            currentProjectId = projectId;
            document.getElementById('projectName').textContent = projectName;
            document.getElementById('deleteProjectModal').classList.remove('hidden');
            document.getElementById('deleteProjectModal').classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeDeleteProjectModal() {
            document.getElementById('deleteProjectModal').classList.add('hidden');
            document.getElementById('deleteProjectModal').classList.remove('flex');
            document.body.style.overflow = 'auto';
            currentProjectId = null;
        }

        function confirmDeleteProject() {
            if (currentProjectId) {
                const form = document.getElementById('deleteProjectForm');
                form.action = `/projects/${currentProjectId}`;
                form.submit();
            }
        }

        function openDeleteIssueModal(issueId, issueName) {
            currentIssueId = issueId;
            document.getElementById('issueName').textContent = issueName;
            document.getElementById('deleteIssueModal').classList.remove('hidden');
            document.getElementById('deleteIssueModal').classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeDeleteIssueModal() {
            document.getElementById('deleteIssueModal').classList.add('hidden');
            document.getElementById('deleteIssueModal').classList.remove('flex');
            document.body.style.overflow = 'auto';
            currentIssueId = null;
        }

        function confirmDeleteIssue() {
            if (currentIssueId) {
                const form = document.getElementById('deleteIssueForm');
                form.action = `/issues/${currentIssueId}`;
                form.submit();
            }
        }

        document.getElementById('deleteProjectModal').addEventListener('click', function(e) {
            if (e.target === this) closeDeleteProjectModal();
        });

        document.getElementById('deleteIssueModal').addEventListener('click', function(e) {
            if (e.target === this) closeDeleteIssueModal();
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                if (!document.getElementById('deleteProjectModal').classList.contains('hidden')) {
                    closeDeleteProjectModal();
                }
                if (!document.getElementById('deleteIssueModal').classList.contains('hidden')) {
                    closeDeleteIssueModal();
                }
            }
        });

        function debounce(func, wait) {
            let timeout;
            return function (...args) {
                clearTimeout(timeout);
                timeout = setTimeout(() => func.apply(this, args), wait);
            };
        }

        function fetchIssues() {
            const query = document.getElementById('issue-search').value;
            const status = document.getElementById('status-filter').value;
            const priority = document.getElementById('priority-filter').value;
            const tag = document.getElementById('tag-filter').value;
            const projectId = {{ $project->id }};
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            
            let url = `/issues/search?project_id=${projectId}&query=${encodeURIComponent(query)}`;
            if(status) url += `&status=${status}`;
            if(priority) url += `&priority=${priority}`;
            if(tag) url += `&tag=${tag}`;

            fetch(url, { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }})
                .then(res => res.json())
                .then(issues => {
                    const issuesList = document.getElementById('issues-list');
                    issuesList.innerHTML = '';
                    issues.forEach(issue => {

                        let actionButtons = '';
                        if (canEditIssue) {
                            actionButtons += `<a href="/issues/${issue.id}/edit" class="text-[var(--color-primary)] font-medium hover:underline transition text-sm">Edit</a>`;
                        }
                        if (canDeleteIssue) {
                            actionButtons += `<button type="button" onclick="openDeleteIssueModal('${issue.id}', '${issue.title.replace(/'/g, '\\\'')}')" class="text-[var(--color-danger)] font-medium hover:underline transition text-sm">Delete</button>`;
                        }

                        issuesList.innerHTML += `
                        <div class="bg-[var(--color-card)] border border-gray-200 p-4 rounded-[var(--radius-card)] mb-4 flex flex-col">
                            <div>
                                <h3 class="text-lg font-semibold mb-1">
                                    <a href="/issues/${issue.id}" class="text-[var(--color-primary)] hover:underline">${issue.title}</a>
                                </h3>
                                <p class="text-[var(--color-muted)] mb-1">${issue.description}</p>
                                <p class="text-sm text-[var(--color-muted)] mb-2">
                                    Status: <span class="font-semibold capitalize">${issue.status}</span> | 
                                    Priority: <span class="font-semibold capitalize">${issue.priority}</span> | 
                                    Due: <span class="font-semibold">${issue.due_date || 'N/A'}</span>
                                </p>
                            </div>

                            <div class="flex justify-between items-center flex-wrap gap-3 mt-2">
                                <div class="flex flex-wrap gap-2">
                                    ${issue.tags.map(tag => `
                                        <span class="inline-block px-2 py-1 rounded-[var(--radius-card)] text-sm font-medium" 
                                            style="background-color:${tag.color || '#9CA3AF'}; color:${tag.color ? '#fff' : '#000'}">
                                            ${tag.name}
                                        </span>
                                    `).join('')}
                                </div>

                                <div class="flex gap-3 items-center">
                                    ${actionButtons}
                                </div>
                            </div>
                        </div>`;
                    });
                })
            .catch(console.error);
        }

        const debouncedFetchIssues = debounce(fetchIssues, 700);
        document.getElementById('issue-search').addEventListener('input', debouncedFetchIssues);
        document.getElementById('status-filter').addEventListener('change', debouncedFetchIssues);
        document.getElementById('priority-filter').addEventListener('change', debouncedFetchIssues);
        document.getElementById('tag-filter').addEventListener('change', debouncedFetchIssues);
    </script>
@endsection