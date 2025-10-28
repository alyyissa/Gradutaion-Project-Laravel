<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $primaryKey = 'projectId';

    protected $fillable = [
        'userId',
        'supervisorId',
        'category_id',
        'title',
        'skills_and_techniques',
        'date_of_graduation',
        'resources',
        'description',
        'rating',
        'rating_count',
        'visit_counter',
        'file_path',
        'status',
        'partner_email',
        'semester',
        'main_picture',
        'pictures',
        'template_features',
        'deploy_link', 
    ];

    protected $casts = [
        'skills_and_techniques' => 'array',
        'resources' => 'array',
        'pictures' =>'array',
        'template_features' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userId');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    public function supervisor()
    {
        return $this->belongsTo(AdminEmails::class, 'supervisorId');
    }

    public function ratings()
{
    return $this->hasMany(Rating::class, 'project_id');
}

public function partner()
    {
        return $this->hasOne(GraduatedStudent::class, 'email', 'partner_email');
    }

}

