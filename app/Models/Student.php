<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $table = 'students';

    protected $fillable = [
        'name',
        'email',
        'mobile',
        'gender',
        'agentname',
        'agentmobile',
        'visa',
        'psp_status',
        'status_date',
        'country_id',
        'university_id',
        'course_id',
        'aadhaar',
        'aadhaar1',
        'marksheet',
        'marksheet1',
        'photo',
        'photo1',
        'neet',
        'neet1',
        'invitation',
        'invitation1',
        'other',
        'other1',
        'ttotal',
        'treceived',
        'tbalance',
        'tremark',
        'ctotal',
        'creceived',
        'cbalance',
        'cremark',
        'ototal',
        'oreceived',
        'obalance',
        'oremark',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }
    public function university()
    {
        return $this->belongsTo(University::class, 'university_id');
    }
}
