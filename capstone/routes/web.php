<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\CommentController;
use App\Http\Middleware\Admin;
use App\Http\Middleware\MainAdminMiddleware;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MyProjectsController;
use App\Http\Controllers\EditProfileController;
use Illuminate\Support\Facades\Response;
use App\Http\Controllers\SupervisorController;

Route::get('/', [MainController::class, "homePage"])-> name('home');

Route::get('/home', [MainController::class, "homePage"])-> name('home');


Route::get('/register', [AuthController::class, "registerPage"])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, "register"])->name('registerAction')->middleware('guest');


Route::get('/login', [AuthController::class, "loginPage"])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, "login"])->name('loginAction')->middleware('guest');

Route::get('/logout', [AuthController::class, "logout"])->name('logout')->middleware('auth');


Route::middleware(['auth'])->group(function () {
    Route::post('/send-message', [MessageController::class, 'store'])->name('send.message');
    Route::post('/send-feedback',[FeedbackController::class, 'store'])->name('send.feedback');
    Route::get('/edit-profile',[EditProfileController::class, 'index'])->name('edit.profile');
    Route::post('/edit-profile/update', [EditProfileController::class, 'update'])->name('edit.profile.update.info');
    Route::post('/update-password', [EditProfileController::class, 'updatePassword'])->name('update.password');
    Route::post('/projects/{id}/rate', [ProjectController::class, 'rateProject'])->middleware('auth')->name('projects.rate');
    Route::post('/comments', [CommentController::class, 'store'])->name('comments.store');

});

Route::middleware(['auth', 'admin'])->group(function(){
    Route::get('/admin', [AdminController::class, 'homePage'])->name('admin.home')->middleware(Admin::class);
    Route::get('/admin/requests', [AdminController::class, 'requests'])->name('admin.requests')->middleware(Admin::class);
    Route::post('/admin/project/{project}/update-status', [AdminController::class, 'updateProjectStatus'])->name('admin.updateStatus')->middleware(Admin::class);
    Route::get('/admin/project-view/{id}', [AdminController::class, 'previewProject'])->name('projects.show.admin');
});
Route::middleware([MainAdminMiddleware::class])->group(function(){

    Route::get('/admin/categories', [AdminController::class, 'categories'])->name('admin.categories');
    Route::post('admin/add-category',[AdminController::class,'addCategory'])->name('addCategory');
    Route::delete('admin/delete-category/{id}', [AdminController::class, 'deleteCategory'])->name('deleteCategory');
    Route::get('/admin/messages', [AdminController::class, 'homePage'])->name('admin.messages');
    Route::post('/admin/messages/{id}/read', [MessageController::class, 'markAsRead'])->name('messages.markAsRead');
    Route::delete('/admin/messages/delete/{id}', [AdminController::class, 'deleteMessage'])->name('messages.delete');
    Route::get('/admin/emails', [AdminController::class, 'adminEmails'])->name('admin.emails');
    Route::post('/admin/emails', [AdminController::class, 'storeAdminEmail'])->name('admin.emails.store');
    Route::delete('/admin/delete-admin/{id}',[AdminController::class,'deleteAdmin'])->name('deleteAdmin');
    Route::patch('/feedback/toggle-view/{id}', [FeedbackController::class, 'toggleView'])->name('toggleFeedbackView');
    Route::get('/admin/feedbacks', [AdminController::class, 'feedback'])->name('admin.feedback');
    Route::get('/admin/suggesstions', [AdminController::class, 'suggesstions'])->name('admin.suggesstions');
    Route::delete('/admin/feedback/delete/{id}', [AdminController::class, 'deleteFeedback'])->name('feedback.delete');
    Route::delete('/admin/messages/delete/{id}', [AdminController::class, 'deleteSuggesstions'])->name('suggestions.delete');
    Route::get('/admin/projects/view', [AdminController::class, 'projectsview'])->name('admin.view.projects');
    Route::delete('/admin/projects/{id}', [AdminController::class, 'deleteProject'])->name('projects.delete');
    Route::get('/admin/projects', [AdminController::class, 'searchProject'])->name('admin.projects.search');
    Route::get('/admin/users', [AdminController::class, 'usersview'])->name('admin.view.user');
    Route::delete('/admin/users/delete/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    Route::get('/admin/users/search', [AdminController::class, 'searchUsers'])->name('admin.users.search');
    Route::get('/admin/graduated-students-without-projects', [AdminController::class, 'graduatedStudentsWithoutProjects'])->name('admin.graduatedStudentsWithoutProjects');
    Route::get('/admin/graduated-students-not-in-users', [AdminController::class, 'graduatedStudentsNotInUsers'])->name('admin.graduatedStudentsNotInUsers');

});


Route::middleware(['auth', 'graduated-students'])->group(function () {
    Route::get('/project/create', [ProjectController::class, 'create'])->name('project.create');
    Route::get('/my-projects', [MyProjectsController::class, 'index'])->name('my.project');
    Route::post('/project', [ProjectController::class, 'store'])->name('project.store');
    Route::get('/graduated-student/project-view/{id}', [AdminController::class, 'previewProject'])->name('projects.show.admin');

});

Route::get('/projects-page', [ProjectController::class, 'show'])->name('projects-page');
Route::get('/category/{category}', [CategoryController::class, 'show'])->name('category.projects');
Route::get('/suggesstions', [MainController::class, 'suggesstions'])->name('suggestions');
Route::get('/feedback', [MainController::class, 'feedback'])->name('feedback');
Route::get('/filter-projects', [ProjectController::class, 'filterProjects'])->name('filter.projects');
Route::get('/project-view/{id}', [ProjectController::class, 'preview'])->name('projects.show');
Route::get('/projects/files/{filename}', function ($filename) {
    $path = public_path('projects/zip/' .$filename);

    if (!file_exists($path)) {
        abort(404);
    }

    return response()->download($path);
})->name('project.file.download');
Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

