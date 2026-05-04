<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Panel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
margin:0;
background:#f4f6fb;
}

.sidebar{
width:260px;
height:100vh;
position:fixed;
background:#1e293b;
padding:30px 20px;
color:white;
}

.sidebar h3{
margin-bottom:35px;
}

.sidebar a{
display:block;
color:white;
text-decoration:none;
padding:14px;
margin-bottom:8px;
border-radius:12px;
}

.sidebar a:hover{
background:#334155;
}

.content{
margin-left:280px;
padding:40px;
}

.topbar{
background:white;
padding:20px 30px;
border-radius:20px;
box-shadow:0 5px 20px rgba(0,0,0,.05);
margin-bottom:30px;
}

.stat-card{
background:white;
padding:30px;
border-radius:25px;
box-shadow:0 10px 30px rgba(0,0,0,.06);
}

.big{
font-size:42px;
font-weight:700;
}

</style>

</head>
<body>


<div class="sidebar">

<h3>E-Kelulusan</h3>

<a href="{{route('admin.dashboard')}}">
Dashboard
</a>

<a href="#">
Data Siswa
</a>

<a href="#">
Import Excel
</a>

<a href="#">
Publish Pengumuman
</a>


<form method="POST"
action="{{ route('logout') }}">
@csrf

<button class="btn btn-danger mt-4">
Logout
</button>

</form>

</div>


<div class="content">

<div class="topbar">
Selamat Datang,
{{auth()->user()->name}}
</div>


@yield('content')

</div>

</body>
</html>