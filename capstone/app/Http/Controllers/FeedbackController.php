<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class FeedbackController extends Controller
{
    public function store(Request $request)
    {
        
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'You must log in to send a message.');
        }

        $request->validate([
            'feedback' => 'required|string|max:1000'
        ]);

        Feedback::create([
            'userId' => Auth::id(),
            'feedback' => $request->feedback
        ]);

        return redirect()->route('feedback')->with('success', 'Your feedback sent successfully!');
    }

    public function toggleView(Request $request, $id)
{
    $feedback = Feedback::findOrFail($id);
    $feedback->view = $request->input('view');
    $feedback->save();

    return response()->json(['success' => true, 'message' => 'Feedback visibility updated']);
}

}
