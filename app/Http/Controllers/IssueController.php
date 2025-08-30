<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIssueRequest;
use App\Http\Requests\UpdateIssueRequest;
use App\Models\Issue;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class IssueController extends Controller
{
    use AuthorizesRequests;

    public function create(Project $project)
    {
        return view('issues.form', ['issue' => new Issue, 'project' => $project]);
    }

    public function store(StoreIssueRequest $request, Project $project)
    {
        $issue = $project->issues()->create($request->validated());
        return redirect()->route('issues.show', $issue);
    }

    public function show(Issue $issue)
    {
        $issue->load('project', 'tags', 'comments', 'users');
        $users = User::all();
        return view('issues.show', compact('issue', 'users'));
    }

    public function edit(Issue $issue)
    {
        $this->authorize('edit', $issue);
        return view('issues.form', ['issue' => $issue, 'project' => $issue->project]);
    }

    public function update(UpdateIssueRequest $request, Issue $issue)
    {
        $this->authorize('update', $issue);
        $issue->update($request->validated());
        return redirect()->route('issues.show', $issue);
    }

    public function destroy(Issue $issue)
    {
        $this->authorize('delete', $issue);
        $issue->delete();
        return redirect()->route('projects.show', $issue->project_id);
    }



    public function syncTags(Request $request, Issue $issue)
    {
        $request->validate([
            'tags' => 'array',
            'tags.*' => 'exists:tags,id',
        ]);

        $issue->tags()->sync($request->tags);
        $tags = $issue->tags()->get();
        return response()->json(['tags' => $tags]);
    }

    public function syncUsers(Request $request, Issue $issue)
    {
        $request->validate([
            'users' => 'array',
            'users.*' => 'exists:users,id',
        ]);

        $issue->users()->sync($request->users);
        $users = $issue->users()->get();
        return response()->json(['users' => $users]);
    }

    public function search(Request $request)
    {
        $projectId = $request->input('project_id');
        $query = Issue::where('project_id', $projectId);

        if ($search = $request->input('query')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                    ->orWhere('description', 'like', "%$search%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($priority = $request->input('priority')) {
            $query->where('priority', $priority);
        }

        if ($tag = $request->input('tag')) {
            $query->whereHas('tags', function ($q) use ($tag) {
                $q->where('tags.id', $tag);
            });
        }

        $issues = $query->with('tags', 'comments', 'users')->get();

        return response()->json($issues);
    }
}
