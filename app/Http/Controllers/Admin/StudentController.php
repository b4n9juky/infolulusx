<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\AcademicYear;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{

// LIST + SEARCH
public function index(Request $request)
{
$query = Student::with('kelas','academicYear','graduation');

if($request->search){
$query->where('nama','like','%'.$request->search.'%')
      ->orWhere('nisn','like','%'.$request->search.'%');
}

$students = $query->latest()->paginate(10);

return view('admin.students.index',compact('students'));
}


// CREATE FORM
public function create()
{
$classes = SchoolClass::all();
$years   = AcademicYear::all();

return view('admin.students.create',compact('classes','years'));
}


// STORE
public function store(Request $request)
{
$data = $request->validate([
'nisn'=>'required|digits:10|unique:students',
'nis'=>'nullable',
'no_peserta'=>'required',
'nama'=>'required',
'jenis_kelamin'=>'required|in:L,P',
'class_id'=>'required',
'academic_year_id'=>'required',
'foto'=>'nullable|image|max:2048'
]);

if($request->hasFile('foto')){
$data['foto'] = $request->file('foto')
->store('students','public');
}

$data['token_cek'] = strtoupper(str()->random(8));

Student::create($data);

return redirect()
->route('students.index')
->with('success','Data siswa berhasil ditambah');
}


// EDIT
public function edit(Student $student)
{
$classes = SchoolClass::all();
$years   = AcademicYear::all();

return view('admin.students.edit',
compact('student','classes','years'));
}


// UPDATE
public function update(Request $request, Student $student)
{
$data = $request->validate([
'nisn'=>'required|digits:10|unique:students,nisn,'.$student->id,
'nis'=>'nullable',
'no_peserta'=>'required',
'nama'=>'required',
'jenis_kelamin'=>'required|in:L,P',
'class_id'=>'required',
'academic_year_id'=>'required',
'foto'=>'nullable|image|max:2048'
]);

if($request->hasFile('foto')){
if($student->foto){
Storage::disk('public')->delete($student->foto);
}

$data['foto'] = $request->file('foto')
->store('students','public');
}

$student->update($data);

return redirect()
->route('students.index')
->with('success','Data berhasil diupdate');
}


// DELETE
public function destroy(Student $student)
{
if($student->foto){
Storage::disk('public')->delete($student->foto);
}

$student->delete();

return back()->with('success','Data dihapus');
}

}