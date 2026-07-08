@extends('layout.app')

@section('title','Dashboard')

@section('content')

<style>
    body {
        background: linear-gradient(135deg, #eef2f7, #dce7f7, #f8fafc);
    }

    .top-header {
        background: linear-gradient(135deg, #7c3aed, #4f46e5, #2563eb);
        color: #fff;
        border-radius: 22px;
        padding: 35px;
        margin-bottom: 30px;
        box-shadow: 0 20px 45px rgba(0, 0, 0, .08);
    }

    .card-stat {
        border: none;
        border-radius: 18px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, .08);
        transition: .3s;
    }

    .card-stat:hover {
        transform: translateY(-5px);
    }

    .number {
        font-size: 34px;
        font-weight: 800;
    }

    .table-card {
        border: none;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0, 0, 0, .08);
    }
</style>

<div class="top-header">

    <h2>Dashboard Perpustakaan</h2>

    <p class="mb-0">
        Selamat datang,
        <strong>{{ Auth::user()->name }}</strong>
    </p>

</div>

<div class="row g-4">

    <div class="col-md-3">

        <div class="card card-stat text-center p-4">

            <h5>📚 Total Buku</h5>

            <div class="number text-primary">

                {{ $totalBuku }}

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card card-stat text-center p-4">

            <h5>👥 Total User</h5>

            <div class="number text-success">

                {{ $totalUser }}

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card card-stat text-center p-4">

            <h5>📖 Dipinjam</h5>

            <div class="number text-warning">

                {{ $dipinjam }}

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card card-stat text-center p-4">

            <h5>✅ Dikembalikan</h5>

            <div class="number text-info">

                {{ $dikembalikan }}

            </div>

        </div>

    </div>

</div>

<div class="row mt-4">

    <div class="col-md-12">

        <div class="card card-stat text-center p-4">

            <h5>💰 Total Denda</h5>

            <div class="number text-danger">

                Rp {{ number_format($totalDenda,0,',','.') }}

            </div>

        </div>

    </div>

</div>

<div class="card table-card mt-5">

    <div class="card-header bg-primary text-white fw-bold">

        5 Data Peminjaman Terbaru

    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover align-middle">

            <thead class="table-dark">

                <tr>

                    <th>No</th>
                    <th>Peminjam</th>
                    <th>Buku</th>
                    <th>Durasi</th>
                    <th>Biaya</th>
                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

                @forelse($terbaru as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $item->user->name }}</td>

                    <td>{{ $item->buku->judul }}</td>

                    <td>{{ $item->durasi }} Hari</td>

                    <td>
                        Rp {{ number_format($item->biaya,0,',','.') }}
                    </td>

                    <td>

                        @if($item->status=="Menunggu Konfirmasi")

                        <span class="badge bg-warning">
                            {{ $item->status }}
                        </span>

                        @elseif($item->status=="Sedang Dipinjam")

                        <span class="badge bg-primary">
                            {{ $item->status }}
                        </span>

                        @else

                        <span class="badge bg-success">
                            {{ $item->status }}
                        </span>

                        @endif

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6" class="text-center">

                        Belum ada data.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection