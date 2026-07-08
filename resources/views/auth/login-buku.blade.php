<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#0f172a,#1e3a8a,#2563eb);
    overflow:hidden;
    position:relative;
}

body::before{
    content:"";
    position:absolute;
    width:320px;
    height:320px;
    background:#38bdf8;
    border-radius:50%;
    top:-80px;
    left:-80px;
    filter:blur(70px);
}

body::after{
    content:"";
    position:absolute;
    width:350px;
    height:350px;
    background:#7c3aed;
    border-radius:50%;
    bottom:-120px;
    right:-100px;
    filter:blur(80px);
}

.login-card{
    width:100%;
    max-width:450px;
    background:rgba(255,255,255,.12);
    backdrop-filter:blur(18px);
    border:1px solid rgba(255,255,255,.2);
    border-radius:25px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(0,0,0,.35);
    animation:fade .6s ease;
    z-index:10;
}

@keyframes fade{
    from{
        opacity:0;
        transform:translateY(30px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

.card-header-custom{
    text-align:center;
    padding:35px;
    color:#fff;
    background:rgba(255,255,255,.08);
    border-bottom:1px solid rgba(255,255,255,.15);
}

.card-header-custom h2{
    font-weight:700;
    font-size:32px;
    margin-bottom:10px;
}

.card-header-custom p{
    margin:0;
    opacity:.85;
}

.card-body{
    padding:35px;
}

.form-label{
    color:#fff;
    font-weight:600;
}

.form-control{
    height:52px;
    border-radius:14px;
    border:none;
    background:rgba(255,255,255,.9);
    padding:15px;
}

.form-control:focus{
    box-shadow:0 0 0 .25rem rgba(59,130,246,.35);
}

.btn-login{
    height:52px;
    border:none;
    border-radius:14px;
    background:linear-gradient(135deg,#06b6d4,#2563eb);
    color:#fff;
    font-weight:bold;
    transition:.3s;
}

.btn-login:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 20px rgba(37,99,235,.4);
    color:#fff;
}

.divider{
    margin:25px 0;
    text-align:center;
    color:#fff;
    opacity:.9;
}

.btn-register{
    border-radius:14px;
    height:52px;
    font-weight:600;
    background:transparent;
    color:#fff;
    border:2px solid rgba(255,255,255,.5);
    transition:.3s;
}

.btn-register:hover{
    background:#fff;
    color:#2563eb;
    border-color:#fff;
}

.alert{
    border-radius:12px;
}
</style>

</head>

<body>

<div class="login-card">

    <div class="card-header-custom">
        <h2>📚 Login Perpustakaan</h2>
        <p>Sistem Informasi Perpustakaan Laravel 12</p>
    </div>

    <div class="card-body">

        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label class="form-label">Email</label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="Masukkan email">

                @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror

            </div>

            <div class="mb-4">

                <label class="form-label">Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Masukkan password">

                @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror

            </div>

            <button
                type="submit"
                class="btn btn-login w-100">

                🔐 Login

            </button>

        </form>

        <div class="divider">
            Belum punya akun?
        </div>

        <a
            href="{{ route('register') }}"
            class="btn btn-outline-primary btn-register w-100">

            👤 Daftar Sebagai Anggota

        </a>

    </div>

</div>

</body>

</html> 