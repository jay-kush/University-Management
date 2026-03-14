<?php

namespace App\Http\Controllers\Backend;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Student;

class BackendIndexController extends Controller
{
    public function index(){
        $student = Student::all();
        $studentsRussia = Student::where('country_id', 1)->count();
        $studentsGeorgia = Student::where('country_id', 2)->count();
        $studentsKazakhstan = Student::where('country_id', 3)->count();
        $studentsKyrgyzstan = Student::where('country_id', 4)->count();
        $studentsUkraine = Student::where('country_id', 5)->count();
        $studentsTajikistan = Student::where('country_id', 6)->count();
        $studentsChina = Student::where('country_id', 7)->count();
        $studentsUniversity1 = Student::where('university_id', 1)->count();
        $studentsUniversity2 = Student::where('university_id', 2)->count();
        $studentsUniversity3 = Student::where('university_id', 37)->count();
        $studentsUniversity4 = Student::where('university_id', 14)->count();
        return view('admin.index',compact('student','studentsRussia','studentsGeorgia','studentsKazakhstan','studentsKyrgyzstan','studentsUkraine','studentsTajikistan','studentsChina','studentsUniversity1','studentsUniversity2','studentsUniversity3','studentsUniversity4'));
    }
}
