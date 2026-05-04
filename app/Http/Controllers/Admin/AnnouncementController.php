<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;

class AnnouncementController extends Controller
{

public function publish()
{

Announcement::updateOrCreate(
['id'=>1],
[
'judul'=>'Pengumuman Kelulusan',
'isi'=>'Kelulusan resmi dibuka',
'tanggal_publish'=>now(),
'is_open'=>true
]
);

return back()
->with(
'success',
'Pengumuman dipublish'
);

}


public function close()
{

Announcement::updateOrCreate(
['id'=>1],
[
'is_open'=>false
]
);

return back()
->with(
'success',
'Pengumuman ditutup'
);

}

}