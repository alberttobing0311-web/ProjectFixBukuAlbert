<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #eef2f7, #dce7f7, #f8fafc);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 450px;
            border: none;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 45px rgba(0, 0, 0, .08);
        }

        .card-header-custom {
            background: linear-gradient(135deg, #0b1f4d, #163b85, #0d6efd);
            color: white;
            padding: 35px;
            text-align: center;
        }

        .card-header-custom h2 {
            margin: 0;
            font-weight: 800;
        }

        .card-header-custom p {
            margin-top: 8px;
            margin-bottom: 0;
            opacity: .9;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px;
        }

        .btn-login {
            background: linear-gradient(135deg, #16a34a, #15803d);
            color: white;
            border: none;
            padding: 12px;
            font-weight: bold;
            border-radius: 12px;
        }

        .btn-login:hover {
            color: white;
        }

        .btn-register {
            border-radius: 12px;
            padding: 12px;
            font-weight: bold;
        }

        .divider {
            text-align: center;
            color: #6b7280;
            margin: 20px 0;
        }
    </style>

</head>

<body>

    <div class="card login-card">

        <div class="card-header-custom">

            <h2>📚 Login Perpustakaan</h2>

            <p>Sistem Informasi Perpustakaan Laravel 12</p>

        </div>

        <div class="card-body p-4">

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

                    Login

                </button>

            </form>

            <div class="divider">

                Belum punya akun?

            </div>

            <a
                href="{{ route('register') }}"
                class="btn btn-outline-primary btn-register w-100">

                Daftar Sebagai Anggota

            </a>

        </div>

    </div>

</body>

</html> 