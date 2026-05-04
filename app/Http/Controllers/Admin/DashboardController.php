<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Student;
use App\Models\Graduation;
use App\Models\Announcement;

class DashboardController extends Controller
{
public function index()
{
return view(
'admin.dashboard',
[
'totalSiswa'=>Student::count(),
'totalLulus'=>Graduation::where(
'status',
'lulus'
)->count(),
'totalTidakLulus'=>Graduation::where(
'status',
'tidak_lulus'
)->count(),
'announcement'=>Announcement::first()
]
);

}
}