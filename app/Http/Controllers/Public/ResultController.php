<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Announcement;
use Barryvdh\DomPDF\Facade\Pdf;

class ResultController extends Controller
{
    public function index()
    {
        return view('public.check');
    }


    public function check(Request $request)
    {
        $request->validate([
            'nisn' => 'required'
        ]);


        // Cek apakah pengumuman dibuka
        $announcement = Announcement::first();

        if(
            !$announcement ||
            !$announcement->is_open
        ){
            abort(
                403,
                'Pengumuman belum dibuka'
            );
        }


        $student = Student::with('graduation','kelas')->where( 'nisn',$request->nisn)->first();


        if(!$student){
            return back()
            ->with(
                'error',
                'Data tidak ditemukan'
            );
        }


        return view(
            'public.result',
            compact('student')
        );
    }


    public function print(Student $student)
{
    $student->load('graduation','kelas');

    if(!$student->graduation || $student->graduation->status != 'lulus'){
        abort(403,'Tidak bisa mencetak SKL');
    }

    $pdf = Pdf::loadView('public.skl', compact('student'))
              ->setPaper('A4','portrait');

    return $pdf->download('SKL-'.$student->nisn.'.pdf');
}
}