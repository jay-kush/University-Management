<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    public function university()
    {
        return $this->hasOne('App\Models\University', 'id','university_id');
    }
}
