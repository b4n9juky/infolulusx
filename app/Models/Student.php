<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
     use SoftDeletes;

 protected $fillable = [
   'nisn',
   'nis',
   'no_peserta',
   'nama',
   'tempat_lahir',
   'tanggal_lahir',
   'jenis_kelamin',
   'class_id',
   'academic_year_id',
   'foto',
   'token_cek'
 ];

 public function kelas()
 {
   return $this->belongsTo(
      SchoolClass::class,
      'class_id'
   );
 }

 public function academicYear()
 {
   return $this->belongsTo(
      AcademicYear::class
   );
 }

 public function graduation()
 {
   return $this->hasOne(
      Graduation::class
   );
 }
}


