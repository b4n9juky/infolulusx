<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Major extends Model
{
    //
     protected $fillable = [
       'kode_jurusan',
       'nama_jurusan'
    ];

    public function classes()
    {
       return $this->hasMany(SchoolClass::class);
    }
}
