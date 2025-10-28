<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $primaryKey = 'commentId';
    protected $fillable = ['userId', 'projectId', 'comment'];

    /**
     * Relationship: A comment belongs to a user.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'userId');
    }

    /**
     * Relationship: A comment belongs to a project.
     */
    public function project()
    {
        return $this->belongsTo(Project::class, 'projectId');
    }
}
