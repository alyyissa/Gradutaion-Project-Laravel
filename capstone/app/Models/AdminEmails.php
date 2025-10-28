<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminEmails extends Model
{
    protected $table = 'admin_emails';

    protected $fillable = ['name','email'];
}
