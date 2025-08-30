@extends('layouts.app')
@section('content')
    <div class="bg-white p-6 rounded-[var(--radius-card)] mb-6 border">
        <div class="flex justify-between items-start mb-4">
            <h1 class="text-2xl font-bold text-gray-900">{{ $issue->title }}</h1>
            <div class="flex space-x-2">

                <div class="flex gap-4 mt-4">
                    @can("edit", $issue)
                        <a href="{{ route('issues.edit', $issue) }}" class="text-[var(--color-primary)] font-medium hover:underline transition text-sm">
                            Edit
                        </a>
                    @endcan

                    @can("delete", $issue)
                        <button type="button" 
                            onclick="openDeleteIssueModal('{{ $issue->id }}', '{{ addslashes($issue->title) }}')"
                            class="text-[var(--color-danger)] font-medium hover:underline transition text-sm">
                            Delete
                        </button>
                        
                    @endcan
                </div>

            </div>
        </div>
        
        <p class="text-gray-700 mb-2">{{ $issue->description }}</p>

        <div class="flex flex-col md:flex-row md:items-center md:justify-between text-sm text-gray-500 mb-2 space-y-1 md:space-y-0">
            <span>Status: <span class="font-semibold capitalize">{{ $issue->status }}</span></span>
            <span>Priority: <span class="font-semibold capitalize">{{ $issue->priority }}</span></span>
            <span>Due: <span class="font-semibold">{{ $issue->due_date ?? 'N/A' }}</span></span>
        </div>

        <div class="flex items-center justify-between text-sm text-gray-500 mb-2">
            <div>
                Project: 
                <a href="{{ route('projects.show', $issue->project) }}" class="text-blue-600 font-semibold hover:underline">
                    {{ $issue->project->name }}
                </a>
            </div>
        </div>
    </div>

    <h2 class="text-xl font-semibold mb-2 text-gray-900 flex gap-2">
        <span>Tags</span>
        <button onclick="openTagModal()" class="px-3 py-1 bg-[var(--color-primary)] text-white rounded-full hover:opacity-90 transition text-sm">
            +
        </button>
    </h2>
    <div id="tags-container" class="flex flex-wrap gap-2 mb-4">
        @foreach ($issue->tags as $tag)
            <span class="px-3 py-1 text-sm rounded-full font-medium"
                style="background-color: {{ $tag->color ?? '#E5E7EB' }}; color: {{ $tag->color ? '#fff' : '#111' }}">
                #{{ $tag->name }}
            </span>
        @endforeach
    </div>

    <div id="tag-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center">
        <div class="bg-white p-6 rounded-lg shadow w-1/3">
            <h3 class="text-lg font-semibold mb-4">Manage Tags</h3>
            <div class="space-y-2 mb-4 max-h-60 overflow-y-auto px-2">
                @foreach (\App\Models\Tag::all() as $tag)
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" 
                            class="tag-checkbox" 
                            value="{{ $tag->id }}" 
                            @if($issue->tags->contains($tag->id)) checked @endif>
                        <span>{{ $tag->name }}</span>
                    </label>
                @endforeach
            </div>
            <div class="flex justify-end">
                <button onclick="syncTags({{ $issue->id }})" class="bg-[var(--color-primary)] text-white px-4 py-2 rounded-lg hover:opacity-90 transition">Save</button>
                <button onclick="closeTagModal()" class="text-gray-500 ml-2">Cancel</button>
            </div>
        </div>
    </div>

    <h2 class="text-xl font-semibold mb-2 text-gray-900 flex gap-2">
        <span>Assigned Members</span>
        <button onclick="openUserModal()" class="px-3 py-1 bg-[var(--color-primary)] text-white rounded-full hover:opacity-90 transition text-sm">
            +
        </button>
    </h2>
    <div id="assigned-users" class="flex flex-wrap gap-2 mb-4">
        @foreach ($issue->users as $user)
            <span class="px-3 py-1 text-sm bg-gray-200 rounded-full font-medium">
                #{{ $user->name }}
            </span>
        @endforeach
    </div>

    <div id="user-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center">
        <div class="bg-white p-6 rounded-lg shadow w-1/3">
            <h3 class="text-lg font-semibold mb-4">Manage Assigned Users</h3>
            <div class="space-y-2 mb-4 max-h-60 overflow-y-auto px-2">
                @foreach ($users as $user)
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" 
                            class="user-checkbox" 
                            value="{{ $user->id }}" 
                            @if($issue->users->contains($user->id)) checked @endif>
                        <span>{{ $user->name }}</span>
                    </label>
                @endforeach
            </div>
            <div class="flex justify-end">
                <button onclick="syncUsers({{ $issue->id }})" class="bg-[var(--color-primary)] text-white px-4 py-2 rounded-lg hover:opacity-90 transition">Save</button>
                <button onclick="closeUserModal()" class="text-gray-500 ml-2">Cancel</button>
            </div>
        </div>
    </div>

    <h2 class="text-xl font-semibold mb-2 text-gray-900">Comments</h2>
    <div id="comments-list" class="space-y-4 mb-4">


    </div>

    <form id="comment-form" data-issue-id="{{ $issue->id }}" class="space-y-4 bg-white p-4 rounded-lg shadow-sm">
        <div>
            <label for="author_name" class="block font-medium">Your Name</label>
            <input type="text" id="author_name" name="author_name" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-blue-500 focus:border-blue-500">
            @error('author_name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="body" class="block font-medium">Comment</label>
            <textarea id="body" name="body" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
            @error('body') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="bg-[var(--color-primary)] text-white px-4 py-2 rounded-lg hover:opacity-90 transition">Add Comment</button>
    </form>

    <div id="deleteIssueModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4 shadow-xl">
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
                    Are you sure you want to delete the issue "<span id="issueTitle" class="font-medium text-gray-900"></span>"? 
                   
                </p>
            </div>
            
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeDeleteIssueModal()" 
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

    <div id="deleteProjectModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4 shadow-xl">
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
                    Are you sure you want to delete the project "<span id="projectTitle" class="font-medium text-gray-900"></span>"? 
                    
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


    <form id="deleteIssueForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <form id="deleteProjectForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        let currentCommentPage = 1;
        let currentIssueId = null;
        let currentProjectId = null;

        function openDeleteIssueModal(issueId, issueTitle) {
            currentIssueId = issueId;
            document.getElementById('issueTitle').textContent = issueTitle;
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

        document.getElementById('deleteIssueModal').addEventListener('click', function(e) {
            if (e.target === this) closeDeleteIssueModal();
        });

        document.getElementById('deleteProjectModal').addEventListener('click', function(e) {
            if (e.target === this) closeDeleteProjectModal();
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                if (!document.getElementById('deleteIssueModal').classList.contains('hidden')) {
                    closeDeleteIssueModal();
                }
                if (!document.getElementById('deleteProjectModal').classList.contains('hidden')) {
                    closeDeleteProjectModal();
                }
            }
        });

        function loadComments(issueId, page = 1) {
            fetch(`/issues/${issueId}/comments?page=${page}`, { headers: { 'Accept': 'application/json' } })
                .then(res => res.json())
                .then(data => {
                    const commentsList = document.getElementById('comments-list');
                    if (page === 1) commentsList.innerHTML = '';
                    data.data.forEach(comment => {
                        const div = document.createElement('div');
                        div.className = "bg-gray-50 p-4 rounded-lg";
                        div.innerHTML = `
                            <p class="font-semibold">${comment.author_name}</p>
                            <p>${comment.body}</p>
                            <p class="text-sm text-gray-500">${new Date(comment.created_at).toLocaleString()}</p>
                        `;
                        commentsList.appendChild(div);
                    });

                    const oldButton = document.getElementById('load-more-comments');
                    if (oldButton) oldButton.remove();

                    if (data.next_page_url) {
                        const button = document.createElement('button');
                        button.id = 'load-more-comments';
                        button.className = 'text-blue-600 mt-2 hover:underline';
                        button.textContent = 'Load More';
                        button.onclick = () => loadComments(issueId, page + 1);
                        commentsList.appendChild(button);
                    }

                    currentCommentPage = data.current_page;
                });
        }

        document.getElementById('comment-form')?.addEventListener('submit', function(e) {
            e.preventDefault();
            const issueId = this.dataset.issueId;
            const authorName = document.getElementById('author_name').value;
            const body = document.getElementById('body').value;
            clearErrors();
            fetch(`/issues/${issueId}/comments`, {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json', 
                    'X-CSRF-TOKEN': csrfToken, 
                    'Accept': 'application/json' 
                },
                body: JSON.stringify({ author_name: authorName, body })
            })
            .then(response => {
                if (response.ok) {
                    return response.json();
                } else if (response.status === 422) {
                    return response.json().then(errorData => {
                        displayErrors(errorData.errors);
                    });
                } else {
                    throw new Error('Network response was not ok');
                }
            })
            .then(comment => {
                const commentsList = document.getElementById('comments-list');
                const div = document.createElement('div');
                div.className = "bg-gray-50 p-4 rounded-lg";
                div.innerHTML = `
                    <p class="font-semibold">${comment.author_name}</p>
                    <p>${comment.body}</p>
                    <p class="text-sm text-gray-500">${new Date(comment.created_at).toLocaleString()}</p>
                `;
                commentsList.prepend(div);
                this.reset();
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });

        function clearErrors() {
            const existingErrors = document.querySelectorAll('.error-message');
            existingErrors.forEach(error => error.remove());
            const inputs = document.querySelectorAll('#comment-form input, #comment-form textarea');
            inputs.forEach(input => {
                input.classList.remove('border-red-500');
            });
        }

        function displayErrors(errors) {
            Object.keys(errors).forEach(fieldName => {
                const field = document.getElementById(fieldName);
                if (field) {
                    field.classList.add('border-red-500');
                    const errorDiv = document.createElement('p');
                    errorDiv.className = 'text-red-500 text-sm mt-1 error-message';
                    errorDiv.textContent = errors[fieldName][0];
                    field.parentNode.insertBefore(errorDiv, field.nextSibling);
                }
            });
        }

        if (document.getElementById('comments-list')) loadComments({{ $issue->id }});

        function openTagModal() { document.getElementById('tag-modal').classList.remove('hidden'); }
        function closeTagModal() { document.getElementById('tag-modal').classList.add('hidden'); }

        function syncTags(issueId) {
            const selected = Array.from(document.querySelectorAll('.tag-checkbox:checked')).map(cb => cb.value);
            fetch(`/issues/${issueId}/tags/sync`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: JSON.stringify({ tags: selected })
            })
            .then(res => res.json())
            .then(data => {
                const container = document.getElementById('tags-container');
                container.innerHTML = '';
                data.tags.forEach(tag => {
                    const span = document.createElement('span');
                    span.className = "px-3 py-1 text-sm rounded-full font-medium";
                    span.style.backgroundColor = tag.color || '#E5E7EB';
                    span.style.color = tag.color ? '#fff' : '#111';
                    span.innerHTML = "#"+tag.name;
                    container.appendChild(span);
                });
                closeTagModal();
            });
        }

        function detachTag(issueId, tagId, btn) {
            fetch(`/issues/${issueId}/tags/${tagId}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
            }).then(() => btn.parentElement.remove());
        }

        function openUserModal() { document.getElementById('user-modal').classList.remove('hidden'); }
        function closeUserModal() { document.getElementById('user-modal').classList.add('hidden'); }

        function syncUsers(issueId) {
            const selected = Array.from(document.querySelectorAll('.user-checkbox:checked')).map(cb => cb.value);
            fetch(`/issues/${issueId}/users/sync`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: JSON.stringify({ users: selected })
            })
            .then(res => res.json())
            .then(data => {
                const container = document.getElementById('assigned-users');
                container.innerHTML = '';
                data.users.forEach(user => {
                    const span = document.createElement('span');
                    span.className = "px-3 py-1 text-sm bg-gray-200 rounded-full font-medium";
                    span.innerHTML = "#"+user.name;
                    container.appendChild(span);
                });
                closeUserModal();
            });
        }

        function detachUser(issueId, userId, btn) {
            fetch(`/issues/${issueId}/detach`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: JSON.stringify({ user_id: userId })
            }).then(() => btn.parentElement.remove());
        }
    </script>
@endsection