<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    protected $fillable = ['userId', 'feedback','view'];

    protected $casts = [
        'view' => 'boolean',
    ];
    public function user()
    {
        return $this->belongsTo(User::class,'userId');
    }

}

