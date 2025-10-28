<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SubmissionRequests extends Model
{
    use HasFactory;

    protected $primaryKey = 'requestId';
    protected $fillable = ['projectId', 'studentId', 'supervisorId', 'status'];

    public function project(){
        return $this->belongsTo(Project::class, 'projectId');
    }

    public function student(){
        return $this->belongsTo(User::class, 'studentId');
    }

    public function supervisor(){
        return $this->belongsTo(User::class,'supervisorId');
    }
}
