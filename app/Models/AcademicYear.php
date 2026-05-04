<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicYear extends Model
{
    //
    protected $fillable = [
        'tahun_ajaran',
        'aktif'
    ];

    public function students()
    {
        return $this->hasMany(Student::class);
    }
}
