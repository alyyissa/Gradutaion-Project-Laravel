<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\SubmissionRequests;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\AdminEmails;
use App\Models\Category;
use App\Models\Rating;
use App\Models\Comment;
use Illuminate\Support\Facades\DB;


class ProjectController extends Controller
{
    public function create()
    {
        if (Project::where('userId', Auth::user()->userId)->exists()) {
            return redirect()->route('my.project')
                ->with('error', 'You have already submitted a project.');
        }

        if (Auth::user()->role !== 'graduated-students') {
            return redirect()->route('home')->with('error', 'You do not have access to this page.');
        }

        $admins = AdminEmails::all();
        $categories = Category::all();

        return view('project.create', compact('admins','categories'));
    }

    public function store(Request $request)
{
    if (Project::where('userId', Auth::user()->userId)->exists()) {
        return redirect()->route('my.project')
            ->with('error', 'You have already submitted a project.');
    }

    if (Auth::user()->role !== 'graduated-students') {
        return redirect()->route('home')->with('error', 'You do not have access to this page.');
    }
    
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'supervisorId' => 'required|exists:admin_emails,id',
        'date_of_graduation' => 'required|string',
        'category_id' => 'required|exists:project_category,id',
        'skills_and_techniques' => 'required|string',
        'template_features' => 'required|string',
        'deploy_link' => 'nullable|url',
        'resources' => 'required|string',
        'description' => 'required|string',
        'file_path' => 'required|file|mimes:zip|max:30480',
        'main_picture' => 'required|image|mimes:jpeg,png,jpg|max:5120', 
        'pictures.*' => 'image|mimes:jpeg,png,jpg|max:5120',
        'partner_email' => 'nullable|email|max:255',
        'semester' => 'required|in:Spring,Fall'
    ]);
    $features = explode("\n", $request->template_features);
    // Validate partner email
    $partnerEmail = $request->partner_email;
    if (!empty($partnerEmail)) {
        // Check if email exists in graduated_students_emails table
        $existsInGraduatedEmails = DB::table('graduated_students_emails')
            ->where('email', $partnerEmail)
            ->exists();

        if (!$existsInGraduatedEmails) {
            return redirect()->back()->with('error', 'Partner email is not registered in the graduated students list.');
        }

        // Check if email is already a project owner or a partner
        $alreadyAssigned = Project::where('userId', function ($query) use ($partnerEmail) {
                $query->select('userId')
                      ->from('users')
                      ->where('email', $partnerEmail);
            })
            ->orWhere('partner_email', $partnerEmail)
            ->exists();

        if ($alreadyAssigned) {
            return redirect()->back()->with('error', 'Partner email is already associated with another project.');
        }
    }

    // Handle project ZIP file upload
    if ($request->hasFile('file_path')) {
        $file = $request->file('file_path');
        $fileName = Auth::user()->userId . '.' .time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('projects/zip'), $fileName);
    } else {
        return redirect()->route('my.project')->with('error', 'File upload failed.');
    }
    
    // Handle main picture upload
    if ($request->hasFile('main_picture')) {
        // Generate a unique name for the image
        $MainimageName = Auth::user()->userId . '_' . uniqid() .  '.' .time() . '.' . $request->main_picture->extension();

        // Store the image in public/projects/projectImages
        $request->main_picture->move(public_path('projects/projectImages'), $MainimageName);

    }
    
    
    // Handle multiple pictures upload (from dynamically added inputs)
    $pictures = [];
if ($request->hasFile('pictures')) {
    foreach ($request->file('pictures') as $picture) {

        // Generate a unique filename
        $imageName = Auth::user()->userId . '_' . uniqid() . '.' . time() . '.' . $picture->extension();

        // Move the picture to the storage path
        $picture->move(public_path('projects/projectImages'), $imageName);

        // Add the image name to the array
        $pictures[] = $imageName;
    }
}
    // Convert skills and resources to arrays
    $skillsAndTechniques = array_filter(array_map('trim', explode(' ', $request->skills_and_techniques)));
    $resources = array_filter(array_map('trim', explode(' ', $request->resources)));
    // Save project to DB
    $project = Project::create([
        'userId' => Auth::user()->userId,
        'supervisorId' => $validated['supervisorId'],
        'title' => $validated['title'],
        'skills_and_techniques' => $skillsAndTechniques,
        'date_of_graduation' => $validated['date_of_graduation'],
        'resources' => $resources,
        'category_id' => $validated['category_id'],
        'description' => $validated['description'],
        'file_path' => $fileName,
        'main_picture' => $MainimageName,
        'pictures' => $pictures,
        'rating' => 0.0,
        'visit_counter' => 0,
        'status' => 'pending',
        'partner_email' => $partnerEmail,
        'semester' => $validated['semester'],
        'template_features' => json_encode($features),
        'deploy_link' => $validated['deploy_link'],
    ]);

    SubmissionRequests::create([
        'projectId' => $project->projectId,
        'studentId' => Auth::user()->userId,
        'supervisorId' => $validated['supervisorId'],
        'status' => 'pending',
    ]);

    return redirect()->route('home')->with('success', 'Project submitted successfully! Waiting for approval.');
}


public function rateProject(Request $request, $projectId)
{
    $request->validate([
        'rating' => 'required|integer|min:1|max:5',
    ]);

    $user = Auth::user();
    $project = Project::findOrFail($projectId);

    // Check if the user has already rated this project
    $existingRating = Rating::where('user_id', $user->userId)->where('project_id', $project->projectId)->first();

    if ($existingRating) {
        return back()->with('error', 'You have already rated this project.');
    }

    // Create the new rating
    Rating::create([
        'user_id' => $user->userId, 
        'project_id' => $project->projectId,
        'rating' => $request->rating,
    ]);

    // Calculate the new average rating and total count
    $totalRatings = $project->ratings()->sum('rating');
    $ratingCount = $project->ratings()->count();
    $newAverage = $totalRatings / $ratingCount;
    
    // Update the project's rating and rating count
    $project->update([
        'rating' => $newAverage,
        'rating_count' => $ratingCount, // Assuming you have a 'rating_count' column
    ]);

    return back()->with('success', 'Rating submitted successfully!');
}


public function show(){
    $categories = Category::all();
    $totalProjects = Project::count();
    $projects = Project::where('status', 'approved')->paginate(15);
    $enumValues = DB::select("SHOW COLUMNS FROM projects WHERE Field = 'date_of_graduation'")[0]->Type;

    preg_match("/^enum\((.*)\)$/", $enumValues, $matches);
    $graduationYears = [];

    if (isset($matches[1])) {
        $graduationYears = explode(",", str_replace("'", "", $matches[1]));
    }

    $projectCounts = Project::select('date_of_graduation', DB::raw('COUNT(*) as count'))
        ->groupBy('date_of_graduation')
        ->pluck('count', 'date_of_graduation');
    
    $enumValues2 = DB::select("SHOW COLUMNS FROM projects WHERE Field = 'semester'")[0]->Type;

    preg_match("/^enum\((.*)\)$/", $enumValues2, $matches);
    $semesters = [];

    if (isset($matches[1])) {
        $semesters = explode(",", str_replace("'", "", $matches[1]));
    }
    return view('project.projects',compact('categories','projects','totalProjects','graduationYears','semesters','projectCounts'));
}

public function filterProjects(Request $request)
{
    $query = Project::where('status', 'approved'); // Fetch only approved projects

    // Check if "View All" is selected
    if (!($request->has('view_all') && $request->view_all == 'all')) {
        // Filter by Categories
        if ($request->has('categories') && is_array($request->categories)) {
            $query->whereIn('category_id', $request->categories);
        }

        // Filter by Graduation Years (now supports multiple selection)
        if ($request->has('date_of_graduation') && is_array($request->date_of_graduation)) {
            $query->whereIn('date_of_graduation', $request->date_of_graduation);
        }

        // Filter by Semesters (now supports multiple selection)
        if ($request->has('semester') && is_array($request->semester)) {
            $query->whereIn('semester', $request->semester);
        }
    }

    // Apply search functionality
    if ($request->has('search') && !empty($request->search)) {
        $searchTerm = $request->search;

        $query->where(function ($q) use ($searchTerm) {
            $q->where('title', 'LIKE', "%{$searchTerm}%")
              ->orWhere('skills_and_techniques', 'LIKE', "%{$searchTerm}%")
              ->orWhere('resources', 'LIKE', "%{$searchTerm}%")
              ->orWhere('template_features', 'LIKE', "%{$searchTerm}%");
        });
    }

    // Fetch paginated projects
    $projects = $query->paginate(15);

    // Get the count of only approved projects
    $totalProjects = Project::where('status', 'approved')->count();

    // Get categories with the count of approved projects
    $categories = Category::withCount(['projects' => function ($query) {
        $query->where('status', 'approved');
    }])->get();

    // Get ENUM values for Graduation Years
    $enumValues = DB::select("SHOW COLUMNS FROM projects WHERE Field = 'date_of_graduation'")[0]->Type;
    preg_match("/^enum\((.*)\)$/", $enumValues, $matches);
    $graduationYears = isset($matches[1]) ? explode(",", str_replace("'", "", $matches[1])) : [];

    // Get count of approved projects for each Graduation Year
    $projectCounts = Project::where('status', 'approved')
        ->select('date_of_graduation', DB::raw('COUNT(*) as count'))
        ->groupBy('date_of_graduation')
        ->pluck('count', 'date_of_graduation');

    // Get ENUM values for Semesters
    $enumValues2 = DB::select("SHOW COLUMNS FROM projects WHERE Field = 'semester'")[0]->Type;
    preg_match("/^enum\((.*)\)$/", $enumValues2, $matches);
    $semesters = isset($matches[1]) ? explode(",", str_replace("'", "", $matches[1])) : [];

    return view('project.projects', compact('projects', 'categories', 'totalProjects', 'graduationYears', 'semesters', 'projectCounts'));
}




public function preview($id)
{
    $project = Project::findOrFail($id);

    $comments = Comment::where('projectId', $id)
    ->with('user')
    ->orderBy('created_at','desc')
    ->get();


    return view('project-view', compact('project', 'comments'));
}
}