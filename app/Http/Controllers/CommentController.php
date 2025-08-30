<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(Issue $issue)
    {
        $comments = $issue->comments()->paginate(5);
        return response()->json($comments);
    }

    public function store(Request $request, Issue $issue)
    {
        $data = $request->validate([
            'author_name' => 'required|string|max:255',
            'body' => 'required|string',
        ]);
        $comment = $issue->comments()->create($data);
        return response()->json($comment, 201);
    }
}
