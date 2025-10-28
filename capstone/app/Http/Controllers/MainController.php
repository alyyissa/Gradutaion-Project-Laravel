<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Feedback;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class MainController extends Controller
{
    function homePage(){
        $categories = Category::all();
        $feedbacks = Feedback::where('view', true)->get();

        return view('home', compact('categories', 'feedbacks'));
    }

    function suggesstions(){
        return view('suggestions');
    }
    function feedback(){
        return view('feedback');
    }

}
