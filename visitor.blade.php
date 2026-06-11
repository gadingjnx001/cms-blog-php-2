<!DOCTYPE html>
<html>
<head>
    <title>Blog Artikel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f8f9fa;
        }

        .sidebar{
            background:white;
            padding:20px;
            border-radius:10px;
        }

        .card{
            margin-bottom:20px;
        }

        footer{
            margin-top:50px;
            text-align:center;
            padding:20px;
            background:#212529;
            color:white;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a href="{{ route('home') }}"
           class="navbar-brand">
            Blog Artikel
        </a>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

<footer>
    Pemrograman Web - UAS 2026
</footer>

</body>
</html>