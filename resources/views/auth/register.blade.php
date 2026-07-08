<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Anggota</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg,#eef2f7,#dce7f7,#f8fafc);
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            font-family:'Segoe UI',sans-serif;
        }

        .register-card{
            width:100%;
            max-width:500px;
            border:none;
            border-radius:24px;
            overflow:hidden;
            box-shadow:0 20px 45px rgba(0,0,0,.08);
        }

        .card-header-custom{
            background:linear-gradient(135deg,#0b1f4d,#163b85,#0d6efd);
            color:white;
            padding:30px;
            text-align:center;
        }

        .card-header-custom h2{
            margin:0;
            font-weight:800;
        }

        .form-control{
            border-radius:12px;
            padding:12px;
        }

        .btn-register{
            background:linear-gradient(135deg,#16a34a,#15803d);
            color:white;
            border:none;
            padding:12px;
            font-weight:bold;
            border-radius:12px;
        }

        .btn-register:hover{
            color:white;
        }
    </style>

</head>

<body>

<div class="card register-card">

    <div class="card-header-custom">

        <h2>Daftar Anggota</h2>

        <p class="mb-0">
            Sistem Informasi Perpustakaan Laravel 12
        </p>

    </div>

    <div class="card-body p-4">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <form action="{{ route('register') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label>Nama Lengkap</label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control">

            </div>

            <div class="mb-4">

                <label>Konfirmasi Password</label>

                <input
                    type="password"
                    name="password_confirmation"
                    class="form-control">

            </div>

            <button
                type="submit"
                class="btn btn-register w-100">

                Daftar Sebagai Anggota

            </button>

        </form>

        <hr>

        <div class="text-center">

            Sudah memiliki akun?

            <a href="{{ route('login') }}">

                Login di sini

            </a>

        </div>

    </div>

</div>

</body>

</html>