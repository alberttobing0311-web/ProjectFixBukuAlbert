<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Laravel 12</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI',sans-serif;
        }

        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#2563eb,#7c3aed);
            padding:30px;
        }

        .main-card{
            width:100%;
            max-width:900px;
            background:#fff;
            border-radius:25px;
            padding:45px;
            text-align:center;
            box-shadow:0 20px 50px rgba(0,0,0,.2);
        }

        .title{
            font-size:48px;
            color:#1e293b;
            margin-bottom:10px;
            font-weight:700;
        }

        .subtitle{
            color:#64748b;
            font-size:18px;
            margin-bottom:35px;
        }

        .student-box{
            background:#f8fafc;
            border-left:6px solid #2563eb;
            border-radius:15px;
            padding:25px;
            margin-bottom:35px;
            text-align:left;
        }

        .student-box p{
            font-size:22px;
            margin:15px 0;
            color:#334155;
        }

        .student-box strong{
            color:#0f172a;
        }

        .row{
            display:flex;
            gap:20px;
            justify-content:center;
            flex-wrap:wrap;
        }

        .col-md-6{
            flex:1;
            min-width:260px;
        }

        .btn-menu{
            display:block;
            text-decoration:none;
            color:#fff;
            font-size:22px;
            font-weight:600;
            padding:18px;
            border-radius:12px;
            transition:.3s;
        }

        .btn-buku{
            background:#2563eb;
        }

        .btn-buku:hover{
            background:#1d4ed8;
            transform:translateY(-4px);
        }

        .btn-produk{
            background:#16a34a;
        }

        .btn-produk:hover{
            background:#15803d;
            transform:translateY(-4px);
        }

        .footer{
            margin-top:40px;
            color:#64748b;
            font-size:16px;
        }

        @media(max-width:768px){
            .title{
                font-size:36px;
            }

            .student-box p{
                font-size:18px;
            }

            .btn-menu{
                font-size:18px;
            }
        }
    </style>

</head>

<body>

    <div class="main-card">

        <h1 class="title">
            Laravel 12 Dashboard
        </h1>

        <p class="subtitle">
            Pilih aplikasi yang ingin digunakan
        </p>

        <div class="student-box">
            <p><strong>Nama :</strong> Albert Pratama Lumban Tobing</p>
            <p><strong>NPM :</strong> 224520024</p>
            <p><strong>Universitas :</strong> Universitas Methodist Indonesia</p>
        </div>

        <div class="row">

            <div class="col-md-6">
                <a href="{{ route('login.buku') }}"
                    class="btn-menu btn-buku">
                    📚 Login Katalog Buku
                </a>
            </div>

            <div class="col-md-6">
                <a href="{{ route('login.produk') }}"
                    class="btn-menu btn-produk">
                    🛒 Login TokoKita
                </a>
            </div>

        </div>

        <div class="footer">
            © {{ date('Y') }} - Pemrograman Web Laravel 12
        </div>

    </div>

</body>

</html>