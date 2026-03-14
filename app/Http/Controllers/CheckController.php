<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\University;
use App\Models\Course;

class CheckController extends Controller
{
     public function loadAddStudent()
    {
        $countries = Country::with('course','university')->get();
        // echo "<pre>";
        // print_r($students);
        // dd();
        return view('welcome');
    }

    public function addStudent(Request $request)
    {
        $student = new Student;
        $student->name = $request->name;
        $student->subject_id = $request->subject_id;
        $student->plan_id = $request->plan_id;
        $student->save();

        return back();
    }

    public function getPlans($subject_id)
    {
        $plans = Plan::where('subject_id',$subject_id)->get();
        return response()->json(['plans'=>$plans]);
    }

    public function editStudentLoad($id)
    {
        $student = Student::where('id',$id)->get();
        $subjects = Subject::all();
        $plans = Plan::where('subject_id',$student[0]['subject_id'])->get();

        return view('editStudent',['student'=>$student,'subjects'=>$subjects,'plans'=>$plans]);
    }

    public function updateStudent(Request $request)
    {
        $student = Student::find($request->id);
        $student->name = $request->name;
        $student->subject_id = $request->subject_id;
        $student->plan_id = $request->plan_id;
        $student->save();

        return redirect('/');
    }
}
