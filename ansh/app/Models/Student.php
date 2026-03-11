<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



class Student extends Model
{
    protected $fillable = [
        'name','email','phone','gender','course','profile_pic','status'
    ];

    public $timestamps = false;
}

