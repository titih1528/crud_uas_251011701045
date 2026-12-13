<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | LintasRel</title>
    <link rel="stylesheet" href="{{ asset('Bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('img/style.css') }}">
</head>
<body class="hero justify-content-center align-items-center p-3">
    <form method="POST" action="{{ route('login') }}" class="kotak text-dark w-100" style="max-width:380px">
        @csrf
        <h3 class="text-center">Lintas<span class="amber">Rel</span></h3>
        <p class="text-center text-muted">Masuk sebagai pengelola</p>
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
        <label class="form-label">Email</label>
        <input name="username" value="{{ old('username') }}" class="form-control mb-3" placeholder="Masukkan Username" autofocus>
        <label class="form-label">Password</label>
        <div class="input-group mb-3">
            <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan Password">
            <button type="button" id="mata" class="btn btn-outline-secondary" aria-label="Tampilkan password">&#128065;</button>
        </div>
        <p class="small text-muted">LintasRel: <b>lintasrel@admin.com</b>/<b>rel#12345</b></p>
        <button class="btn btn-amber w-100">Login</button>
        <p class="text-center mt-3 mb-0"><a href="{{ route('beranda') }}">&larr; Kembali ke website</a></p>
    </form>
<script>
    const mata = document.getElementById('mata'), kolom = document.getElementById('password');
    mata.addEventListener('click', () => {
        const tampil = kolom.type === 'password';
        kolom.type = tampil ? 'text' : 'password';
        mata.innerHTML = tampil ? '&#128584;' : '&#128065;';
        mata.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
    });
</script>
</body>
</html>
