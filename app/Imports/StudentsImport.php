<?php

namespace App\Imports;

use App\Models\Student;
use App\Models\Graduation;
use App\Models\Major;
use App\Models\SchoolClass;
use App\Models\AcademicYear;

use Illuminate\Support\Str;

use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class StudentsImport implements
ToModel,
WithHeadingRow,
WithChunkReading
{

public function model(array $row)
{

// NORMALISASI JK
$jk = strtolower(trim($row['jenis_kelamin'] ?? ''));
$jk = in_array($jk,['l','laki-laki','lakilaki']) ? 'L' : 'P';

// STATUS
$status = strtolower(trim($row['status'] ?? ''));
$status = $status == 'lulus' ? 'lulus' : 'tidak_lulus';

// MAJOR
$major = Major::firstOrCreate(
[
'kode_jurusan'=>$row['jurusan'] ?? 'UMUM'
],
[
'nama_jurusan'=>$row['jurusan'] ?? 'UMUM'
]
);

// CLASS
$class = SchoolClass::firstOrCreate(
[
'nama_kelas'=>$row['kelas'] ?? 'UNKNOWN',
'major_id'=>$major->id
]
);

// YEAR
$year = AcademicYear::where('aktif', true)->first();

if(!$year){
throw new \Exception('Tahun ajaran aktif belum ada');
}

// CEK EXISTING
$existing = Student::where('nisn', $row['nisn'])->first();

// STUDENT
$student = Student::updateOrCreate(

['nisn'=>$row['nisn']],

[
'nis'=>$row['nis'] ?? null,
'no_peserta'=>$row['no_peserta'] ?? null,
'nama'=>$row['nama'] ?? '-',
'jenis_kelamin'=>$jk,
'class_id'=>$class->id,
'academic_year_id'=>$year->id,
'token_cek'=> $existing?->token_cek ?? strtoupper(Str::random(8))
]

);

// GRADUATION
Graduation::updateOrCreate(

[
'student_id'=>$student->id
],

[
'status'=>$status,
'nilai_akhir'=>$row['nilai_akhir'] ?? null,
'peringkat'=>$row['peringkat'] ?? null,
'tanggal_kelulusan'=>now(),
'verification_code'=> 'SKL-'.$student->id
]

);

return $student;
}

public function chunkSize(): int
{
return 500;
}

}