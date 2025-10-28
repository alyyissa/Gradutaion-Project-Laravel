<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    function logout(){
        Auth::logout();
        return redirect()->route('home')->with('success', 'Logged Out Successfully');
    }

    function login(Request $request){
        $fields = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
    
        if (Auth::attempt($fields)) { 
    
            $user = User::where('email', $request->email)->first();
    
            if (!$user) {
                return redirect()->route('login')->with('error', 'User not found.');
            }
    
            
            $isGraduatedStudent = DB::table('graduated_students_emails')->where('email', $user->email)->exists();
            
    
            
            if ($isGraduatedStudent) {
                $user->update(['role' => 'graduated-students']);
            } 

            Auth::setUser($user);
    
            return redirect()->route('home')->with('success', 'Logged In Successfully');
    
        } else { 
            return redirect()->route('login')->with('error', 'Wrong Email or Password');
        }
    }
    function loginPage(){
        return view('auth.login');
    }
    function registerPage(){
        return view('auth.register');
    }
    function register(Request $request){

        $role = 'student';
        $defaultImagePath = 'default.jpg';

        if(DB::table('graduated_students_emails')->where('email',$request->email)->exists())
        {
            $role = 'graduated-students';
        }elseif(DB::table('admin_emails')->where('email', $request->email)->exists())
        {
            $role = 'admin';
        }

        $messages = [
            'email.regex' => 'Only @mu.edu.lb emails are allowed to register.',
        ];

        $fields = $request->validate([
        'email'=> ['required', 'email', 'unique:users', 'max:255', 'min:5', 'regex:/^[a-zA-Z0-9._%+-]+@mu\.edu\.lb$/'],
        'name' => ['required', 'string', 'min:3', 'max:255'],
        'password' => ['required', 'min:8', 'max:32', 'confirmed'],
        ], $messages);
        
        $user = User::create([
            'name' => $fields['name'],
            'email' => $fields['email'],
            'password' => Hash::make($fields['password']),
            'role' => $role,
            'image' =>$defaultImagePath
        ]);

        Auth::login($user);
        return redirect()->route('home')->with('Success', 'Account Created Successfully');

    }
}
