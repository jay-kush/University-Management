<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Models\Country;
use App\Models\Course;
use App\Models\Student;
use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use File;
use ZipArchive;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::query();

        if ($request->has('name') && $request->name !== null) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->has('agentname') && $request->agentname !== null) {
            $query->where('agentname', 'like', '%' . $request->agentname . '%');
        }

        if ($request->has('country_id') && $request->country_id !== null) {
            $query->whereHas('country', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->country_id . '%');
            });
        }

        if ($request->has('university_id') && $request->university_id !== null) {
            $query->whereHas('university', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->university_id . '%');
            });
        }

        $students = $query->paginate(15);

        return view('admin.student.index', compact('students'));
    }

    public function create()
    {
        $countries = Country::all();
        $universities = University::all();
        $courses = Course::all();
        return view('admin.student.create', compact('countries', 'universities', 'courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            //
        ]);

        $data = $request->all();

        if ($request->hasFile('photo')) {
            $fileIcon = $request->file('photo');
            $fileIconName = rand() . '.' . $fileIcon->getClientOriginalName();
            $fileIcon->move(public_path('storage/photo'), $fileIconName);
            $data['photo'] = $fileIconName;
        }
        if ($request->hasFile('aadhaar')) {
            $fileIcon = $request->file('aadhaar');
            $fileIconName = rand() . '.' . $fileIcon->getClientOriginalName();
            $fileIcon->move(public_path('storage/aadhaar'), $fileIconName);
            $data['aadhaar'] = $fileIconName;
        }
        if ($request->hasFile('marksheet')) {
            $fileIcon = $request->file('marksheet');
            $fileIconName = rand() . '.' . $fileIcon->getClientOriginalName();
            $fileIcon->move(public_path('storage/marksheet'), $fileIconName);
            $data['marksheet'] = $fileIconName;
        }

        if ($request->hasFile('neet')) {
            $fileIcon = $request->file('neet');
            $fileIconName = rand() . '.' . $fileIcon->getClientOriginalName();
            $fileIcon->move(public_path('storage/neet'), $fileIconName);
            $data['neet'] = $fileIconName;
        }
        if ($request->hasFile('invitation')) {
            $fileIcon = $request->file('invitation');
            $fileIconName = rand() . '.' . $fileIcon->getClientOriginalName();
            $fileIcon->move(public_path('storage/invitation'), $fileIconName);
            $data['invitation'] = $fileIconName;
        }
        if ($request->hasFile('other')) {
            $fileIcon = $request->file('other');
            $fileIconName = rand() . '.' . $fileIcon->getClientOriginalName();
            $fileIcon->move(public_path('storage/other'), $fileIconName);
            $data['other'] = $fileIconName;
        }

        Student::create($data);
        return redirect('/admin/student')->with('success', 'Student created successfully.');
    }

    public function show($id)
    {
        //
    }

    public function download($id, $fileType)
    {
        $fileDownload = DB::table('students')->where('id', $id)->first();

        switch ($fileType) {
            case 'aadhaar':
                $filePath = public_path("storage/aadhaar/{$fileDownload->aadhaar}");
                $fileName = 'aadhaar_' . $fileDownload->aadhaar;
                break;
            case 'photo':
                $filePath = public_path("storage/photo/{$fileDownload->photo}");
                $fileName = 'photo_' . $fileDownload->photo;
                break;
            case 'marksheet':
                $filePath = public_path("storage/marksheet/{$fileDownload->marksheet}");
                $fileName = 'marksheet_' . $fileDownload->marksheet;
                break;
            case 'neet':
                $filePath = public_path("storage/neet/{$fileDownload->neet}");
                $fileName = 'neet_' . $fileDownload->neet;
                break;
            case 'invitation':
                $filePath = public_path("storage/invitation/{$fileDownload->invitation}");
                $fileName = 'invitation_' . $fileDownload->invitation;
                break;
            case 'other':
                $filePath = public_path("storage/other/{$fileDownload->other}");
                $fileName = 'other_' . $fileDownload->other;
                break;
            default:
                return response()->json(['error' => 'Invalid file type'], 400);
        }

        if (!file_exists($filePath)) {
            return response()->json(['error' => 'File not found'], 404);
        }

        return response()->download($filePath, $fileName);
    }

    function delete($id)
    {
        $student = Student::find($id);
        $student->delete();
    }

    function showData($id)
    {
        $student = Student::find($id);
        return view('admin/student/edit', ['student' => $student]);
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $countries = Country::all();
        $universities = University::all();
        $courses = Course::all();
        return view('admin.student.edit', compact('student', 'countries', 'universities', 'courses'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'aadhaar' => 'nullable|image|mimes:jpeg,png,jpg',
            'hidden_aadhaar' => 'required|string',
            'marksheet' => 'nullable|image|mimes:jpeg,png,jpg',
            'hidden_marksheet' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg',
            'hidden_photo' => 'required|string',
            'neet' => 'nullable|image|mimes:jpeg,png,jpg',
            'hidden_neet' => 'required|string',
            'invitation' => 'nullable|image|mimes:jpeg,png,jpg',
            'hidden_invitation' => 'required|string',
            'other' => 'nullable|image|mimes:jpeg,png,jpg',
            'hidden_other' => 'required|string',
        ]);

        $student = Student::findOrFail($id);
        $data = $request->all();

        $aadhaar_name = $request->hidden_aadhaar;
        $aadhaar = $request->file('aadhaar');
        if ($aadhaar != '') {
            if ($student->aadhaar != 'default.jpg') {
                File::delete('storage/aadhaar/' . $student->aadhaar);
            }
            $aadhaar_name = rand() . '.' . $aadhaar->getClientOriginalName();
            $aadhaar->move(public_path('storage/aadhaar'), $aadhaar_name);
            $aadhaar_name = $aadhaar_name;
        }

        $marksheet_name = $request->hidden_marksheet;
        $marksheet = $request->file('marksheet');
        if ($marksheet != '') {
            if ($student->marksheet != 'default.jpg') {
                File::delete('storage/marksheet/' . $student->marksheet);
            }
            $marksheet_name = rand() . '.' . $marksheet->getClientOriginalName();
            $marksheet->move(public_path('storage/marksheet'), $marksheet_name);
            $marksheet_name = $marksheet_name;
        }

        $photo_name = $request->hidden_photo;
        $photo = $request->file('photo');
        if ($photo != '') {
            if ($student->photo != 'default.jpg') {
                File::delete('storage/photo/' . $student->photo);
            }
            $photo_name = rand() . '.' . $photo->getClientOriginalName();
            $photo->move(public_path('storage/photo'), $photo_name);
            $photo_name = $photo_name;
        }

        $neet_name = $request->hidden_neet;
        $neet = $request->file('neet');
        if ($neet != '') {
            if ($student->neet != 'default.jpg') {
                File::delete('storage/neet/' . $student->neet);
            }
            $neet_name = rand() . '.' . $neet->getClientOriginalName();
            $neet->move(public_path('storage/neet'), $neet_name);
            $neet_name = $neet_name;
        }

        $invitation_name = $request->hidden_invitation;
        $invitation = $request->file('invitation');
        if ($invitation != '') {
            if ($student->invitation != 'default.jpg') {
                File::delete('storage/invitation/' . $student->invitation);
            }
            $invitation_name = rand() . '.' . $invitation->getClientOriginalName();
            $invitation->move(public_path('storage/invitation'), $invitation_name);
            $invitation_name = $invitation_name;
        }

        $other_name = $request->hidden_other;
        $other = $request->file('other');
        if ($other != '') {
            if ($student->other != 'default.jpg') {
                File::delete('storage/other/' . $student->other);
            }
            $other_name = rand() . '.' . $other->getClientOriginalName();
            $other->move(public_path('storage/other'), $other_name);
            $other_name = $other_name;
        }

        $data['aadhaar'] = $aadhaar_name;
        $data['marksheet'] = $marksheet_name;
        $data['photo'] = $photo_name;
        $data['neet'] = $neet_name;
        $data['invitation'] = $invitation_name;
        $data['other'] = $other_name;
        $student->update($data);
        return redirect('admin/student')->with('success', 'Student has been successfully updated.');
    }

    public function getUniversities($country_id)
    {
        $universities = University::where('country_id', $country_id)->get();
        return response()->json([
            'success' => true,
            'universities' => $universities
        ]);
    }

    public function getCourses($university_id)
    {
        $courses = Course::where('university_id', $university_id)->get();
        return response()->json([
            'success' => true,
            'courses' => $courses
        ]);
    }

    public function filter(Request $request)
    {
        $query = Student::query();

        if ($request->has('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->has('agentname')) {
            $query->where('agentname', 'like', '%' . $request->agentname . '%');
        }

        if ($request->has('country_id')) {
            $query->whereHas('country', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->country_id . '%');
            });
        }

        if ($request->has('university_id')) {
            $query->whereHas('university', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->university_id . '%');
            });
        }
        $students = $query->get();

        return view('admin.student.index', compact('students'));
    }

    public function downloadMultiple($id, $fileTypes)
    {
        $fileTypes = explode(',', $fileTypes);

        $fileDownload = DB::table('students')->where('id', $id)->first();

        $files = [];

        $fileMap = [
            'aadhaar' => $fileDownload->aadhaar,
            'photo' => $fileDownload->photo,
            'marksheet' => $fileDownload->marksheet,
            'neet' => $fileDownload->neet,
            'invitation' => $fileDownload->invitation,
            'other' => $fileDownload->other,
        ];

        foreach ($fileTypes as $fileType) {
            if (!isset($fileMap[$fileType])) {
                return response()->json(['error' => "Invalid file type: $fileType"], 400);
            }

            $fileName = $fileMap[$fileType];
            $filePath = public_path("storage/{$fileType}/{$fileName}");

            if (file_exists($filePath)) {
                $files[] = $filePath;
            } else {
                return response()->json(['error' => "File not found: $fileName"], 404);
            }
        }

        $zipFileName = "download_{$id}.zip";
        $zipFilePath = public_path($zipFileName);
        $zip = new \ZipArchive();

        if ($zip->open($zipFilePath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) {
            foreach ($files as $file) {
                $zip->addFile($file, basename($file));
            }
            $zip->close();
        } else {
            return response()->json(['error' => 'Could not create zip file'], 500);
        }

        return response()->download($zipFilePath)->deleteFileAfterSend(true);

    }

}
