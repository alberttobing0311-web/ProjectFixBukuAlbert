@extends('layout.app')

@section('title', 'Katalog Buku')

@section('content')

<style>
    body{
        background:linear-gradient(135deg,#f5f3ff,#ede9fe,#ddd6fe);
    }

    .main-box{
        background:#ffffff;
        border-radius:24px;
        overflow:hidden;
        box-shadow:0 15px 40px rgba(109,40,217,.15);
    }

    .top-header{
        background:linear-gradient(135deg,#5b21b6,#7c3aed,#9333ea);
        color:#fff;
        padding:35px;
    }

    .top-header h1{
        font-size:32px;
        font-weight:800;
    }

    .top-header p{
        color:#ede9fe;
    }

    .cover{
        width:80px;
        height:110px;
        object-fit:cover;
        border-radius:10px;
        border:2px solid #ddd6fe;
    }

    .badge-box{
        background:#ede9fe;
        color:#6d28d9;
        padding:10px 18px;
        border-radius:12px;
        font-weight:bold;
    }

    .table{
        border-radius:15px;
        overflow:hidden;
    }

    .table thead{
        background:#6d28d9;
        color:#fff;
    }

    .table thead th{
        background:#6d28d9 !important;
        color:#fff !important;
        border:none;
    }

    .table tbody tr:hover{
        background:#f5f3ff;
        transition:.3s;
    }

    .btn-success{
        background:#7c3aed;
        border:none;
    }

    .btn-success:hover{
        background:#6d28d9;
    }

    .btn-danger{
        background:#dc2626;
        border:none;
    }

    .btn-danger:hover{
        background:#b91c1c;
    }

    .btn-primary{
        background:#8b5cf6;
        border:none;
    }

    .btn-primary:hover{
        background:#7c3aed;
    }

    .btn-warning{
        color:#fff;
        background:#f59e0b;
        border:none;
    }

    .btn-warning:hover{
        background:#d97706;
        color:#fff;
    }

    .form-control{
        border-radius:10px;
        border:1px solid #d8b4fe;
    }

    .form-control:focus{
        border-color:#7c3aed;
        box-shadow:0 0 0 .2rem rgba(124,58,237,.2);
    }

    .alert-success{
        background:#ecfdf5;
        border:none;
        color:#065f46;
        border-radius:12px;
    }

    .badge.bg-success{
        background:#7c3aed !important;
    }

    .badge.bg-danger{
        background:#ef4444 !important;
    }
</style>

<div class="main-box">

    <div class="top-header">

        <div class="row align-items-center">

            <div class="col-md-6">

                <h1>📚 Katalog Buku</h1>

                <p class="mb-0">
                    Sistem Informasi Perpustakaan Laravel 12
                </p>

            </div>

            <div class="col-md-6 text-end">

                @can('isPustakawan')

                <a href="{{ url('/buku/create') }}" class="btn btn-success">
                    + Tambah Buku
                </a>

                <a href="{{ route('buku.pdf') }}" class="btn btn-danger">
                    📄 Cetak PDF
                </a>

                @endcan

            </div>

        </div>

    </div>

    <div class="p-4">

        @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

        @endif

        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

            <div class="badge-box">
                Total Buku : {{ $data->count() }}
            </div>

            <form action="{{ url('/buku') }}" method="GET" class="d-flex">

                <input
                    type="text"
                    name="search"
                    class="form-control me-2"
                    placeholder="Cari judul atau pengarang..."
                    value="{{ request('search') }}">

                <button class="btn btn-primary">
                    Cari
                </button>

            </form>

        </div>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark text-center">

                    <tr>

                        <th>No</th>

                        <th>Sampul</th>

                        <th>Judul</th>

                        <th>Pengarang</th>

                        <th>Tahun</th>

                        <th>Stok</th>

                        <th>Sinopsis</th>

                        <th width="180">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($data as $item)

                    <tr>

                        <td class="text-center">
                            {{ $loop->iteration }}
                        </td>

                        <td class="text-center">

                            @if($item->sampul_buku)

                            <img src="{{ asset('storage/'.$item->sampul_buku) }}" class="cover">

                            @else

                            <img src="https://via.placeholder.com/80x110?text=No+Image" class="cover">

                            @endif

                        </td>

                        <td>
                            <strong>{{ $item->judul }}</strong>
                        </td>

                        <td>
                            {{ $item->pengarang }}
                        </td>

                        <td class="text-center">
                            {{ $item->tahun_terbit }}
                        </td>

                        <td class="text-center">

                            @if($item->stok>0)

                            <span class="badge bg-success">
                                {{ $item->stok }}
                            </span>

                            @else

                            <span class="badge bg-danger">
                                Habis
                            </span>

                            @endif

                        </td>

                        <td>
                            {{ $item->sinopsis }}
                        </td>

                        <td class="text-center">

                            {{-- ================= ADMIN ================= --}}

                            @can('isPustakawan')

                            <a href="{{ url('/buku/'.$item->id.'/edit') }}"
                                class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ url('/buku/'.$item->id) }}"
                                method="POST"
                                class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus buku ini?')">

                                    Hapus

                                </button>

                            </form>

                            @endcan


                            {{-- ================= ANGGOTA ================= --}}

                            @cannot('isPustakawan')

                            @if($item->stok>0)

                            <a href="{{ route('peminjaman.create',['buku_id'=>$item->id]) }}"
                                class="btn btn-primary btn-sm">
                                📖 Pinjam
                            </a>

                            @else

                            <button
                                class="btn btn-secondary btn-sm"
                                disabled>

                                Stok Habis

                            </button>

                            @endif

                            @endcannot

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="8" class="text-center">

                            Belum ada data buku.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection