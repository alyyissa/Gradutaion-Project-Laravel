<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\AdminMessageRead;
use Illuminate\Support\Facades\Auth;
use App\Models\AdminEmails;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    public function store(Request $request)
    {
        
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'You must log in to send a message.');
        }

        $request->validate([
            'message' => 'required|string|max:1000'
        ]);

        Message::create([
            'userId' => Auth::id(),
            'message' => $request->message
        ]);

        return redirect()->route('suggestions')->with('success', 'Message sent successfully!');
    }

    public function index()
    {
        $adminId = Auth::id();

        $messages = Message::with('user')
            ->whereDoesntHave('readByAdmins', function ($query) use ($adminId) {
                $query->where('adminId', $adminId);
            })
            ->latest()
            ->get();

        return view('admin.messages', compact('messages'));
    }

    public function markAsRead($id)
    {
        
        $userEmail = Auth::user()->email;

        $admin = AdminEmails::where('email', $userEmail)->first();
        if($admin){

            DB::table('admin_message_reads')->insert([
                'adminId' =>$admin->id,
                'messageId' => $id,
                'created_at' => now(),
                'updated_at' =>now()
            ]);
        }else{
            return response()->json(['error' => 'Admin not found']);
        }

        AdminMessageRead::firstOrCreate([
            'adminId' => $admin->id,
            'messageId' => $id
        ]);

        return redirect()->route('admin.messages')->with('success', 'Message marked as read');
    }

    


}

