<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class University extends Model
{
    use HasFactory;

    public function country()
    {
        return $this->hasOne('App\Models\Country', 'id','country_id');
    }

    public function students()
    {
    return $this->hasMany(Student::class);
    }
}
