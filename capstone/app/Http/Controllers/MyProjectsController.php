<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;

class MyProjectsController extends Controller
{
    public function index(){
        $userEmail = Auth::user()->email;

    // Fetch projects where the user is either the owner or a partner
    $projects = Project::where(function ($query) use ($userEmail) {
        $query->where('userId', Auth::id())
              ->orWhere('partner_email', $userEmail);
    })->get();

    return view('my-projects', compact('projects'));
    }
}
