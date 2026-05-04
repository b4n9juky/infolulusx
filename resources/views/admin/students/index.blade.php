@extends('layouts.admin')

@section('content')

<h3>Data Siswa</h3>

<a href="{{ route('students.create') }}"
class="btn btn-primary mb-3">
Tambah Siswa
</a>

<form method="GET" class="mb-3">
<input type="text" name="search"
placeholder="Cari nama / NISN"
class="form-control"
value="{{ request('search') }}">
</form>

<table class="table table-bordered">

<tr>
<th>No</th>
<th>NISN</th>
<th>Nama</th>
<th>Kelas</th>
<th>Status</th>
<th>Aksi</th>
</tr>

@foreach($students as $s)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $s->nisn }}</td>
<td>{{ $s->nama }}</td>
<td>{{ $s->kelas->nama_kelas ?? '-' }}</td>
<td>

@if($s->graduation)

    @if($s->graduation->status == 'lulus')

        <span class="badge bg-success">
        Lulus
        </span>

    @else

        <span class="badge bg-danger">
        Tidak Lulus
        </span>

    @endif

@else

    <span class="badge bg-secondary">
    Belum ada
    </span>

@endif

<td>
<a href="{{ route('students.edit',$s->id) }}"
class="btn btn-warning btn-sm">Edit</a>

<form action="{{ route('students.destroy',$s->id) }}"
method="POST" style="display:inline">
@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm">
Hapus
</button>
</form>

</td>

</tr>
@endforeach

</table>

{{ $students->links() }}

@endsection