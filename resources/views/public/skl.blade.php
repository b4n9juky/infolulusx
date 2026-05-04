<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">

<style>

body{
font-family: Arial, sans-serif;
text-align:center;
}

h2{
margin-bottom:0;
}

p{
margin:5px 0;
}

.box{
border:2px solid #000;
padding:30px;
}

</style>

</head>

<body>

<div class="box">

<h2>SURAT KETERANGAN LULUS</h2>

<p>Nomor: {{ $student->graduation->verification_code }}</p>

<br>

<p>Yang bertanda tangan di bawah ini menerangkan bahwa:</p>

<br>

<h3>{{ $student->nama }}</h3>

<p>NISN: {{ $student->nisn }}</p>
<p>Kelas: {{ $student->kelas->nama_kelas ?? '-' }}</p>

<br>

<p>DINYATAKAN</p>

<h2 style="color:green;">LULUS</h2>

<br>

<p>Berdasarkan hasil rapat dewan guru</p>

<p>Tanggal: {{ $student->graduation->tanggal_kelulusan }}</p>

<br><br>

<p>Mengetahui,</p>

<br><br><br>

<p><b>Kepala Sekolah</b></p>

</div>

</body>
</html>