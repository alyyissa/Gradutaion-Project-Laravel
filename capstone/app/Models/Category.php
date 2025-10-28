<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    
    protected $table = "project_category";

    protected $fillable = ['name','image'];

    public function projects()
    {
        return $this->hasMany(Project::class, 'category_id'); // Assuming 'category_id' is the foreign key in the projects table
    }
    
}
