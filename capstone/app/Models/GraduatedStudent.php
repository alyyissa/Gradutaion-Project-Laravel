<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


    class GraduatedStudent extends Model
{
    use HasFactory;

    // The table associated with the model.
    protected $table = 'graduated_students_emails'; 

    // Specify the columns that are mass assignable
    protected $fillable = ['name', 'email'];
}

