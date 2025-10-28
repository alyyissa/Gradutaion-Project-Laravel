<?php

namespace App\Http\Controllers;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller{
    public function store(Request $request)
    {
        $request->validate([
            'comment' => 'required|string|max:255',
            'project_id' => 'required|exists:projects,projectId',
        ]);
    
        Comment::create([
            'userId' => Auth::user()->userId,
            'projectId' => $request->project_id,
            'comment' => $request->comment,
        ]);
    
        return back()->with('success', 'Comment added successfully.');
    }

public function destroy($commentId)
{
    // Find the comment by its custom primary key
    $comment = Comment::findOrFail($commentId);

    // Additional authorization logic
    $project = $comment->project;
    if (Auth::user()->userId === $comment->user->userId || Auth::user()->role === 'main_admin' 
    ||Auth::user()->userId === $project->userId   
    || Auth::user()->role === 'admin') {
        $comment->delete();
        return redirect()->back()->with('success', 'Comment deleted successfully!');
    } else {
        return redirect()->back()->with('error', 'You are not authorized to delete this comment.');
    }
}


    
}