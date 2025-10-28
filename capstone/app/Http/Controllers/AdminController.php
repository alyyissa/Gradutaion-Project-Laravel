<?php

namespace App\Http\Controllers;

use App\Http\Middleware\Admin;
use App\Models\AdminEmails;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Notifications\ProjectRejectedNotification;
use App\Models\SubmissionRequests;
use Illuminate\Support\Facades\Storage;
use App\Models\Message;
use App\Models\AdminMessageRead;
use App\Models\Feedback;
use Illuminate\Support\Facades\DB;



class AdminController extends Controller
{

    public function homepage(){

        $userEmail = Auth::user()->email;
        $admin = AdminEmails::where('email', $userEmail)->first();

        

        $categories = Category::all();
        $usercount = User::count();
        $projectcount = Project::where('status', 'approved')->count();

        $registeredGradStudents = User::where('role', 'graduated-students')->count();

        
        $gradStudents = DB::table('graduated_students_emails')->count();
        
        
        $data = [
            'labels' => $categories->pluck('name')->toArray(), 
            'values' => $categories->map(function ($category) {
            return $category->projects->count();
        })->toArray(),
        ];

$enumValuesDateOfGraduation = DB::select("SHOW COLUMNS FROM projects WHERE Field = 'date_of_graduation'")[0]->Type;
preg_match("/^enum\((.*)\)$/", $enumValuesDateOfGraduation, $matches);
$graduationYears = isset($matches[1]) ? explode(",", str_replace("'", "", $matches[1])) : [];

$enumValuesSemester = DB::select("SHOW COLUMNS FROM projects WHERE Field = 'semester'")[0]->Type;
preg_match("/^enum\((.*)\)$/", $enumValuesSemester, $matches);
$semesters = isset($matches[1]) ? explode(",", str_replace("'", "", $matches[1])) : [];

$projectsByYearSemester = Project::select('date_of_graduation', 'semester', DB::raw('count(*) as project_count'))
    ->groupBy('date_of_graduation', 'semester')
    ->get();

    $data2 = [
        'labels' => [],
        'values' => [],
    ];
    
    // Group projects by graduation year and count Fall and Spring semesters
    foreach ($graduationYears as $year) {
        $fallCount = $projectsByYearSemester->where('date_of_graduation', $year)
            ->where('semester', 'Fall')->sum('project_count');
            
        $springCount = $projectsByYearSemester->where('date_of_graduation', $year)
            ->where('semester', 'Spring')->sum('project_count');
    
        $data2['labels'][] = $year;
        $data2['values'][] = [$fallCount, $springCount];
    }
    
        $messages = Message::all();

        $adminProjectsCount = [];
    if ($admin) {
        $adminProjectsCount = Project::where('supervisorId', $admin->id)
            ->count();
    }
    $requestsCount = SubmissionRequests::where('supervisorId', $admin->id)->count();

        return view('admin.home', ['admin' => Auth::user()], compact('requestsCount','adminProjectsCount','categories', 'usercount','projectcount','data','data2','registeredGradStudents','gradStudents'));
        
    }
    public function requests()
    {
        $adminRecord = AdminEmails::where('email', Auth::user()->email)->first();
        if (!$adminRecord) {
            abort(403, 'Unauthorized: You are not registered as an admin.');
        }

        $submissionRequests = SubmissionRequests::where('supervisorId', $adminRecord->id)->get();

        return view('admin.requests', compact('submissionRequests'));
    }

    public function categories(){
        $adminRecord = AdminEmails::where('email', Auth::user()->email)->first();
        if (!$adminRecord) {
            abort(403, 'Unauthorized: You are not registered as an admin.');
        }

        $categories = Category::all();
        return view('admin.categories', compact('categories'));
    }
    public function updateProjectStatus(Request $request, Project $project)
    {
        $validated = $request->validate([
            'status'=> 'required|in:approved,rejected',
        ]);

        $adminRecord = AdminEmails::where('email',Auth::user()->email)->first();
        $submissionRequest = SubmissionRequests::where('projectId', $project->projectId)->first();

        if(!$adminRecord){
            return redirect()->back()->with('error', 'no access');
        }
        
        if($validated['status'] == 'rejected'){

            $project->user->notifications()
        ->where('type', 'App\Notifications\ProjectRejectedNotification')
        ->delete();
    
            $project->delete();
            return redirect()->route('admin.requests')->with('success', 'Project rejected and removed.');
        }else{
            $oldPath = $project->file_path;
        $newPath = 'projects/' . basename($oldPath);

        if (Storage::exists($oldPath)) {
            Storage::move($oldPath, $newPath);
        }

        $project->update([
            'status' => 'approved',
            'file_path' => $newPath
        ]);
            
        if($submissionRequest){
        $submissionRequest->delete();
        }
        Category::where('id', $project->category_id)->increment('projects_count');

            $project->update(['status'=> (string)$validated['status']]);
            return redirect()->route('admin.requests')->with('success', 'Project approved.');
        }

    }

    public function deleteAdmin($id){
        $admin = AdminEmails::findOrFail($id);
        $admin->delete();

        return redirect()->back()->with('success', 'Admin removed successully');
    }

    public function toggleView(Request $request, $id)
{
    $feedback = Feedback::findOrFail($id);
    $feedback->view = $request->view;
    $feedback->save();

    return response()->json(['message' => 'View status updated successfully']);
}

    public function addCategory(Request $request){

        $request->validate([
            'name' => 'required|unique:project_category|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {

            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('category_images'), $imageName);
        }

        Category::create([
            'name' => $request->name,
            'image' => $imageName
        ]);

        return redirect()->back()->with('success','category added successfully');
    }
    public function deleteCategory($id){

        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->back()->with('success', 'Category removed successully');
    }
    public function deleteMessage($id)
{
    $feedbacks = Feedback::all();
    $message = Feedback::find($id);
    if ($message) {
        Feedback::where('id', $id)->delete(); 
        $message->delete();
        return view('admin.feedback',compact('feedbacks'))->with('success', 'Message deleted');
    }

    return view('admin.feedback')->with('error', 'Message not found');
}

    public function adminEmails()
    {
        $admins = AdminEmails::all();
        return view('admin.add-admin', compact('admins'));
    }
    
    public function storeAdminEmail(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:admin_emails,email',
        ]);

        AdminEmails::create([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('admin.emails')->with('success', 'Admin added successfully!');
    }

    public function feedback(){
        $feedbacks = Feedback::all();
        return view('admin.feedback',compact('feedbacks'));
    }

    public function suggesstions(){
        $suggestions = Message::all();
        return view('admin.suggesstions',compact('suggestions'));
    }

    public function deleteFeedback($id)
{
    Feedback::findOrFail($id)->delete();
    return back()->with('success', 'Feedback deleted successfully.');
}

public function deleteSuggesstions($id)
{
    Message::findOrFail($id)->delete();
    return back()->with('success', 'Feedback deleted successfully.');
}

public function previewProject($id){
    $project = Project::findOrFail($id);

    return view('admin.project-view-admin', compact('project'));
}

public function projectsview(){
    $projects = Project::with('category')->paginate(15);
    return view('admin.admin-projects', compact('projects'));
}
public function deleteProject($id)
{
    $project = Project::find($id);
    $projects = Project::with('category')->paginate(15);
    if (!$project) {
        return redirect()->route('admin.view.projects')->with('error', 'Project not found.');
    }

    $project->delete();

    return redirect()->route('admin.view.projects')->with('success', 'Project deleted successfully.');
}
public function searchProject(Request $request)
{
    $query = Project::query();

    if ($request->has('search') && !empty($request->search)) {
        $search = $request->search;

        $query->where('title', 'LIKE', "%$search%")
            ->orWhereHas('user', function ($q) use ($search) {
            $q->where('name', 'LIKE', "%$search%");
            });
    }

    $projects = $query->paginate(15); // Paginate results

    return view('admin.admin-projects', compact('projects'));
}
public function usersview(){
    $users = User::paginate(15);
    return view('admin.admin-users', compact('users'));
}

public function deleteUser($id)
{
    $user = User::find($id);

    if (!$user) {
        // If user is not found, redirect with an error message
        return redirect()->route('admin.view.user')->with('error', 'User not found.');
    }

    // Delete the user
    $user->delete();

    // Redirect to the users list page with a success message
    return redirect()->route('admin.view.user')->with('success', 'User deleted successfully.');
}


public function searchUsers(Request $request)
{
    $search = $request->input('search');

    $users = User::where('name', 'LIKE', "%$search%")
                ->orWhere('email', 'LIKE', "%$search%")
                ->paginate(15);

    return view('admin.admin-users', compact('users'));
}

public function graduatedStudentsNotInUsers()
{
    // Users in graduated_students_emails table whose email is not in users table
    $users = DB::table('graduated_students_emails')
        ->whereNotIn('email', User::pluck('email')) // Email not found in users table
        ->paginate(15);

    return view('admin.admin-users', compact('users'));
}


}
