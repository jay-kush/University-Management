<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasFactory;

    public function course()
    {
        return $this->hasOne('App\Models\Course', 'id','course_id');
    }

    public function university()
    {
        return $this->hasOne('App\Models\University', 'id','university_id');
    }

    public function students()
    {
    return $this->hasMany(Student::class);
    }
}
