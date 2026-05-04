<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Pengumuman Kelulusan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
min-height:100vh;
background:
linear-gradient(
135deg,
#0d6efd,
#4f46e5
);
color:white;
}

.hero{
padding-top:100px;
padding-bottom:80px;
text-align:center;
}

.card-box{
background:white;
color:#222;
border-radius:25px;
padding:40px;
box-shadow:0 20px 50px rgba(0,0,0,.15);
}

.title{
font-size:50px;
font-weight:700;
}

.subtitle{
font-size:20px;
opacity:.9;
}

.btn-check{
padding:14px 40px;
border-radius:30px;
font-weight:bold;
}

.school-box{
margin-top:40px;
font-size:18px;
}

.footer{
margin-top:80px;
text-align:center;
opacity:.8;
padding-bottom:30px;
}

</style>

</head>
<body>


<div class="container">

<div class="hero">
    <h2 id="countdown"></h2>

<h1 class="title">
PENGUMUMAN KELULUSAN
</h1>

<p class="subtitle">
Tahun Ajaran 2025/2026
</p>

<div class="school-box">
Madrasah Aliyah Mus'ab bin Umair
</div>

</div>


<div class="row justify-content-center">
<div class="col-md-6">

<div class="card-box">

<h3 class="mb-4 text-center">
Cek Hasil Kelulusan
</h3>

@if(session('error'))
<div class="alert alert-danger">
{{session('error')}}
</div>
@endif

<form
method="POST"
action="{{route('cek')}}"
>

@csrf

<div class="mb-3">
<label>NISN</label>
<input
type="text"
name="nisn"
class="form-control"
placeholder="Masukkan NISN"
required>
</div>

<!-- <div class="mb-4">
<label>Token Kelulusan</label>
<input
type="text"
name="token"
class="form-control"
placeholder="Masukkan Token"
required>
</div> -->

<div class="text-center">
<button class="btn btn-primary btn-check">
Lihat Hasil
</button>
</div>

</form>

</div>

</div>
</div>

<div class="footer">
© 2026 Sistem Informasi Kelulusan
</div>

</div>


</body>
<script>
let target=
new Date(
"May 2, 2026 17:00:00"
).getTime();

setInterval(function(){

let now=new Date().getTime();

let distance=
target-now;

let h=
Math.floor(
(distance%(1000*60*60*24))
/
(1000*60*60)
);

let m=
Math.floor(
(distance%(1000*60*60))
/
(1000*60)
);

document.getElementById(
"countdown"
).innerHTML=
"Pengumuman dibuka "
+h+" jam "
+m+" menit lagi";

},1000);
</script>
</html>