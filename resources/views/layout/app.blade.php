<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title','Sistem Informasi Perpustakaan')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <<style>
*{
    font-family:'Poppins',sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    flex-direction:column;
    background:#f5f3ff;
}

/* ================= NAVBAR ================= */

.navbar{
    background:linear-gradient(135deg,#5b21b6,#7c3aed,#9333ea);
    padding:16px 0;
    box-shadow:0 8px 25px rgba(124,58,237,.25);
}

.navbar-brand{
    font-size:30px;
    font-weight:800;
    color:#fff !important;
}

.nav-link{
    color:#fff !important;
    font-weight:600;
    padding:10px 20px !important;
    margin:0 6px;
    border-radius:12px;
    transition:.3s;
}

.nav-link:hover{
    background:rgba(255,255,255,.18);
}

.nav-link.active{
    background:#fff;
    color:#6d28d9 !important;
    font-weight:700;
}

/* ================= CONTENT ================= */

.page-content{
    flex:1;
    padding:35px 0;
}

/* ================= CARD ================= */

.card{
    border:none;
    border-radius:22px;
    box-shadow:0 12px 35px rgba(124,58,237,.12);
}

/* ================= TABLE ================= */

.table{
    border-radius:18px;
    overflow:hidden;
}

.table thead{
    background:#6d28d9;
    color:#fff;
}

.table td,
.table th{
    vertical-align:middle;
}

.table tbody tr:hover{
    background:#f3e8ff;
}

/* ================= BUTTON ================= */

.btn{
    border:none;
    border-radius:12px;
    font-weight:600;
    transition:.3s;
}

.btn-primary{
    background:#7c3aed;
}

.btn-primary:hover{
    background:#6d28d9;
}

.btn-success{
    background:#22c55e;
}

.btn-success:hover{
    background:#16a34a;
}

.btn-danger{
    background:#ef4444;
}

.btn-danger:hover{
    background:#dc2626;
}

.btn-warning{
    background:#f59e0b;
    color:#fff;
}

.btn-warning:hover{
    background:#d97706;
    color:#fff;
}

/* ================= PROFILE ================= */

.profile-box{
    display:flex;
    align-items:center;
    gap:12px;
    color:#fff;
    margin-right:18px;
}

.avatar{
    width:52px;
    height:52px;
    border-radius:50%;
    background:#fff;
    color:#6d28d9;
    font-size:20px;
    font-weight:bold;
    display:flex;
    justify-content:center;
    align-items:center;
}

.role-badge{
    background:#facc15;
    color:#111827;
    padding:5px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:700;
}

/* ================= ALERT ================= */

.alert{
    border:none;
    border-radius:14px;
}

/* ================= FOOTER ================= */

footer{
    background:#fff;
    border-top:1px solid #e9d5ff;
    padding:20px;
    text-align:center;
    color:#6b7280;
    box-shadow:0 -3px 12px rgba(124,58,237,.08);
}
</style>

</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark">

        <div class="container">

            <a class="navbar-brand" href="/dashboard">

                📚 Perpustakaan Digital

            </a>

            <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse"
                id="menu">

                @auth

                <ul class="navbar-nav me-auto">

                    <li class="nav-item">

                        <a class="nav-link {{ request()->is('dashboard')?'active':'' }}"
                            href="/dashboard">

                            Dashboard

                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="nav-link {{ request()->is('buku*')?'active':'' }}"
                            href="/buku">

                            Buku

                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="nav-link {{ request()->is('peminjaman*')?'active':'' }}"
                            href="/peminjaman">

                            Peminjaman

                        </a>

                    </li>

                </ul>

                <div class="profile-box">

                    <div class="avatar">

                        {{ strtoupper(substr(Auth::user()->name,0,1)) }}

                    </div>

                    <div>

                        <div style="font-weight:600">

                            {{ Auth::user()->name }}

                        </div>

                        <span class="role-badge">

                            {{ ucfirst(Auth::user()->role) }}

                        </span>

                    </div>

                </div>

                <form action="{{ route('logout') }}"
                    method="POST">

                    @csrf

                    <button class="btn btn-danger">

                        Logout

                    </button>

                </form>

                @else

                <a href="/login"
                    class="btn btn-light">

                    Login

                </a>

                @endauth

            </div>

        </div>

    </nav>

    <div class="container page-content">

        @if(session('success'))

        <div class="alert alert-success shadow-sm">

            {{ session('success') }}

        </div>

        @endif

        @yield('content')

    </div>

    <footer>

        © {{ date('Y') }}

        <strong>Sistem Informasi Perpustakaan Digital</strong>

        • Laravel 12

        • Universitas Methodist Indonesia

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>