<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Hasil Kelulusan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

<style>

body{
background:
linear-gradient(
135deg,
#0d6efd,
#4f46e5
);
min-height:100vh;
color:white;
}

.wrapper{
padding-top:60px;
padding-bottom:60px;
}

.hero{
text-align:center;
margin-bottom:40px;
}

.hero h1{
font-size:56px;
font-weight:800;
}

.hero p{
font-size:22px;
opacity:.95;
}

.result-card{
background:white;
color:#222;
border-radius:30px;
padding:50px;
box-shadow:
0 25px 60px rgba(0,0,0,.18);
}

.badge-lulus{
display:inline-block;
padding:14px 35px;
border-radius:50px;
background:#198754;
color:white;
font-size:24px;
font-weight:bold;
margin:20px 0;
}

.info-box{
background:#f8f9fa;
border-radius:18px;
padding:25px;
margin-top:25px;
}

.info-box p{
font-size:18px;
margin-bottom:12px;
}

.btn-area{
margin-top:35px;
}

.btn-custom{
padding:14px 30px;
border-radius:30px;
font-weight:bold;
margin:8px;
}

.quote{
margin-top:30px;
font-style:italic;
font-size:20px;
color:#555;
}

.footer{
margin-top:50px;
text-align:center;
opacity:.85;
}

</style>

</head>
<body>

<div class="container wrapper">

<div class="hero">

<h1>
🎓 SELAMAT!
</h1>

<p>
Anda Dinyatakan Lulus
</p>

</div>


<div class="row justify-content-center">

<div class="col-lg-8">

<div class="result-card text-center">

<h2>
{{ $student->nama }}
</h2>

<div class="badge-lulus">
LULUS
</div>


<div class="info-box text-start">

<p>
<b>NISN:</b>
{{ $student->nisn }}
</p>

<p>
<b>No Peserta:</b>
{{ $student->no_peserta }}
</p>

<p>
<b>Kelas:</b>
{{ $student->kelas->nama_kelas }}
</p>

<p>
<b>Nilai Akhir:</b>
{{ $student->graduation->nilai_akhir }}
</p>

@if($student->graduation->peringkat)

<p>
<b>Peringkat:</b>
{{ $student->graduation->peringkat }}
</p>

@endif

</div>


<div class="quote">
“Kesuksesan adalah awal perjalanan baru.”
</div>


<div class="btn-area">

<a href="{{ route('cetak.skl',$student->id) }}"
class="btn btn-success mt-3">
Cetak SKL (PDF)
</a>


<a
href="/"
class="btn btn-outline-primary btn-custom"
>
Kembali
</a>

</div>


</div>

</div>

</div>


<div class="footer">
Madrasah Aliyah Mus'ab bin Umair
</div>

</div>


<script>
confetti({
particleCount:180,
spread:180
});
</script>

</body>
</html>