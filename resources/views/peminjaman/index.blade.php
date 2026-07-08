@extends('layout.app')

@section('title','Data Peminjaman Buku')

@section('content')

<style>
body{
    background:linear-gradient(135deg,#f4f0ff,#ede9fe,#faf7ff);
}

.main-box{
    background:#fff;
    border-radius:28px;
    overflow:hidden;
    border:1px solid #ece5ff;
    box-shadow:0 18px 45px rgba(124,58,237,.15);
}

.top-header{
    background:linear-gradient(135deg,#5b21b6,#7c3aed,#a855f7);
    color:#fff;
    padding:38px;
}

.top-header h1{
    font-size:34px;
    font-weight:800;
    margin-bottom:6px;
}

.top-header p{
    margin:0;
    opacity:.95;
}

.btn-add{
    background:#22c55e;
    color:#fff;
    border:none;
    padding:12px 24px;
    border-radius:14px;
    font-weight:700;
    transition:.3s;
}

.btn-add:hover{
    background:#16a34a;
    color:#fff;
    transform:translateY(-2px);
}

.alert-success{
    background:#ecfdf5;
    border:none;
    color:#166534;
    border-radius:15px;
}

.table{
    border-radius:18px;
    overflow:hidden;
}

.table thead{
    background:linear-gradient(135deg,#5b21b6,#7c3aed);
    color:#fff;
}

.table thead th{
    background:transparent!important;
    border:none;
    text-align:center;
    padding:16px;
}

.table tbody td{
    vertical-align:middle;
    padding:16px;
}

.table tbody tr{
    transition:.25s;
}

.table tbody tr:hover{
    background:#f5f3ff;
}

.badge-status{
    padding:9px 16px;
    border-radius:30px;
    font-size:13px;
    font-weight:700;
}

.btn-warning{
    border:none;
    border-radius:10px;
    font-weight:600;
}

.btn-danger{
    border:none;
    border-radius:10px;
    font-weight:600;
}

.total-data{
    display:inline-block;
    background:#ede9fe;
    color:#6d28d9;
    padding:12px 22px;
    border-radius:14px;
    font-weight:700;
    margin-bottom:20px;
}

.table-responsive{
    border-radius:18px;
    overflow:hidden;
}
</style>

<div class="main-box">

    <div class="top-header">

        <div class="d-flex justify-content-between align-items-center">

            <div>

                <h1>📚 Data Peminjaman Buku</h1>

                <p class="mb-0">
                    Sistem Informasi Perpustakaan Laravel 12
                </p>

            </div>

            @can('isAnggota')

            <a href="{{ url('/peminjaman/create') }}"
                class="btn btn-add">

                + Tambah Peminjaman

            </a>

            @endcan

        </div>

    </div>

    <div class="p-4">

        @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            {{ session('success') }}

            <button class="btn-close" data-bs-dismiss="alert"></button>

        </div>

        @endif

        <div class="mb-3">

            <strong>Total Data :</strong>

            {{ $data->count() }}

        </div>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-dark text-center">

                    <tr>

                        <th width="60">No</th>

                        <th>Nama Anggota</th>

                        <th>Judul Buku</th>

                        <th width="90">Durasi</th>

                        <th width="120">Biaya</th>

                        <th width="180">Status</th>

                        @can('isPustakawan')
                        <th width="170">Aksi</th>
                        @endcan

                    </tr>

                </thead>

                <tbody>

                    @forelse($data as $item)

                    <tr>

                        <td class="text-center">

                            {{ $loop->iteration }}

                        </td>

                        <td>

                            {{ $item->user->name }}

                        </td>

                        <td>

                            {{ $item->buku->judul }}

                        </td>

                        <td class="text-center">

                            {{ $item->durasi }} Hari

                        </td>

                        <td>

                            Rp {{ number_format($item->biaya,0,',','.') }}

                        </td>

                        <td class="text-center">

                            @if($item->status=='Menunggu Konfirmasi')

                            <span class="badge bg-warning text-dark badge-status">

                                Menunggu Konfirmasi

                            </span>

                            @elseif($item->status=='Sedang Dipinjam')

                            <span class="badge bg-primary badge-status">

                                Sedang Dipinjam

                            </span>

                            @else

                            <span class="badge bg-success badge-status">

                                Sudah Dikembalikan

                            </span>

                            @endif

                        </td>

                        @can('isPustakawan')

                        <td>

                            <div class="d-flex justify-content-center gap-2">

                                <a href="{{ url('/peminjaman/'.$item->id.'/edit') }}"
                                    class="btn btn-warning btn-sm">

                                    Edit

                                </a>

                                <form
                                    action="{{ url('/peminjaman/'.$item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm">

                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </td>

                        @endcan

                    </tr>

                    @empty

                    <tr>

                        @can('isPustakawan')
                        <td colspan="7" class="text-center py-4">
                        @else
                        <td colspan="6" class="text-center py-4">
                        @endcan

                            Belum ada data peminjaman.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection