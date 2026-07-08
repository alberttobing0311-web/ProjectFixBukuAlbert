@extends('layout.app')

@section('title','Edit Buku')

@section('content')

<style>

.main-card{
    background:white;
    border-radius:24px;
    overflow:hidden;
    box-shadow:0 20px 45px rgba(0,0,0,.08);
}

.top-header{
    background:linear-gradient(135deg,#7c3aed,#4f46e5,#2563eb);
    color:white;
    padding:35px;
}

.top-header h2{
    margin:0;
    font-size:30px;
    font-weight:800;
}

.form-control{
    border-radius:12px;
}

.preview{
    width:180px;
    border-radius:12px;
    border:1px solid #ddd;
}

.btn-update{
    background:#2563eb;
    color:white;
}

.btn-update:hover{
    color:white;
}

</style>

<div class="main-card">

    <div class="top-header">

        <h2>Edit Buku</h2>

        <p class="mb-0">

            Perbarui data buku.

        </p>

    </div>

    <div class="p-4">

        <form
            action="{{ url('/buku/'.$buku->id) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label>Judul Buku</label>

                <input
                    type="text"
                    name="judul"
                    value="{{ old('judul',$buku->judul) }}"
                    class="form-control @error('judul') is-invalid @enderror">

                @error('judul')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="mb-3">

                <label>Pengarang</label>

                <input
                    type="text"
                    name="pengarang"
                    value="{{ old('pengarang',$buku->pengarang) }}"
                    class="form-control @error('pengarang') is-invalid @enderror">

                @error('pengarang')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="mb-3">

                <label>Tahun Terbit</label>

                <input
                    type="number"
                    name="tahun_terbit"
                    value="{{ old('tahun_terbit',$buku->tahun_terbit) }}"
                    class="form-control @error('tahun_terbit') is-invalid @enderror">

                @error('tahun_terbit')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="mb-3">

                <label>Stok Buku</label>

                <input
                    type="number"
                    name="stok"
                    value="{{ old('stok',$buku->stok) }}"
                    min="0"
                    class="form-control @error('stok') is-invalid @enderror">

                @error('stok')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="mb-3">

                <label>Sinopsis</label>

                <textarea
                    name="sinopsis"
                    rows="5"
                    class="form-control @error('sinopsis') is-invalid @enderror">{{ old('sinopsis',$buku->sinopsis) }}</textarea>

                @error('sinopsis')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="mb-3">

                <label>Sampul Saat Ini</label>

                <br>

                @if($buku->sampul_buku)

                    <img
                        src="{{ asset('storage/'.$buku->sampul_buku) }}"
                        class="preview">

                @else

                    <p class="text-muted">

                        Belum ada gambar.

                    </p>

                @endif

            </div>

            <div class="mb-4">

                <label>Ganti Sampul</label>

                <input
                    type="file"
                    name="sampul_buku"
                    class="form-control @error('sampul_buku') is-invalid @enderror">

                @error('sampul_buku')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <button
                class="btn btn-update">

                Update Buku

            </button>

            <a href="{{ url('/buku') }}"
               class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection