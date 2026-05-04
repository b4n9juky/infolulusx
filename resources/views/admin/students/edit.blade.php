@extends('layouts.admin')

@section('content')

<h3>Tambah Siswa</h3>

<form method="PUT"
action="{{ route('students.store') }}"
enctype="multipart/form-data">

@csrf

<input name="nisn" placeholder="NISN" class="form-control mb-2" value="{{ $student->nisn }}">
<input name="nama" placeholder="Nama" class="form-control mb-2" value="{{ $student->nama }}">

<select name="jenis_kelamin" class="form-control mb-2">
<option value="L">Laki-laki</option>
<option value="P">Perempuan</option>
</select>

<select name="class_id" class="form-control mb-2">
@foreach($classes as $c)
<option value="{{ $c->id }}">
{{ $c->nama_kelas }}
</option>
@endforeach
</select>

<select name="academic_year_id" class="form-control mb-2">
@foreach($years as $y)
<option value="{{ $y->id }}">
{{ $y->tahun_ajaran }}
</option>
@endforeach
</select>

<input type="file" name="foto" class="form-control mb-2">

<button class="btn btn-primary">
Update
</button>

</form>

@endsection