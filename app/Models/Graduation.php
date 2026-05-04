<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Graduation extends Model
{
    //
    protected $fillable = [
   'student_id',
   'status',
   'nilai_akhir',
   'peringkat',
   'catatan',
   'tanggal_kelulusan',
   'published_at',
   'verification_code'
 ];

 public function student()
 {
   return $this->belongsTo(
      Student::class
   );
 }
}


