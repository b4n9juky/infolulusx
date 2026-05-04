@extends('layouts.admin')

@section('content')

<div class="row g-4">

<div class="col-md-4">
<div class="stat-card">

<h5>Total Siswa</h5>

<div class="big">
{{ $totalSiswa }}
</div>

</div>
</div>


<div class="col-md-4">
<div class="stat-card">

<h5>Lulus</h5>

<div class="big">
{{ $totalLulus }}
</div>

</div>
</div>


<div class="col-md-4">
<div class="stat-card">

<h5>Tidak Lulus</h5>

<div class="big">
{{ $totalTidakLulus }}
</div>

</div>
</div>

</div>


<div class="mt-5 stat-card">

<h4>Kontrol Pengumuman</h4>

@if($announcement && $announcement->is_open)

<div class="alert alert-success mt-3">
Pengumuman sedang dibuka
</div>

<form method="POST"
action="{{route('close')}}">
@csrf

<button class="btn btn-danger">
Tutup Pengumuman
</button>

</form>

@else

<div class="alert alert-warning mt-3">
Pengumuman belum dibuka
</div>

<form method="POST"
action="{{route('publish')}}">
@csrf

<button class="btn btn-primary">
Publish Sekarang
</button>

</form>

@endif

</div>

@endsection