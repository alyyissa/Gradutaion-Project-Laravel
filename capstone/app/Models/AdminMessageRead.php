<?php

namespace App\Models;

use App\Http\Middleware\Admin;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Message;
class AdminMessageRead extends Model
{
    use HasFactory;

    protected $fillable = ['adminId', 'messageId'];

    public function admin()
    {
        return $this->belongsTo(AdminEmails::class, 'id');
    }

    public function message()
    {
        return $this->belongsTo(Message::class);
    }
}
