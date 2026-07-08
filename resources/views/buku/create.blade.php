@extends('layout.app')

@section('title','Tambah Buku')

@section('content')

<style>
body{
    background:linear-gradient(135deg,#f5f3ff,#ede9fe,#ddd6fe);
}

.main-card{
    background:#fff;
    border:none;
    border-radius:24px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(124,58,237,.18);
}

.top-header{
    background:linear-gradient(135deg,#5b21b6,#7c3aed,#9333ea);
    color:#fff;
    padding:40px;
}

.top-header h2{
    margin:0;
    font-size:34px;
    font-weight:800;
}

.top-header p{
    margin-top:8px;
    color:#ede9fe;
    font-size:16px;
}

label{
    font-weight:600;
    color:#4b5563;
    margin-bottom:8px;
}

.form-control{
    border:2px solid #e9d5ff;
    border-radius:14px;
    padding:12px 15px;
    transition:.3s;
    box-shadow:none;
}

.form-control:focus{
    border-color:#7c3aed;
    box-shadow:0 0 0 .2rem rgba(124,58,237,.2);
}

textarea.form-control{
    resize:none;
}

.btn-save{
    background:linear-gradient(135deg,#7c3aed,#9333ea);
    color:#fff;
    border:none;
    border-radius:12px;
    padding:10px 24px;
    font-weight:600;
    transition:.3s;
}

.btn-save:hover{
    background:linear-gradient(135deg,#6d28d9,#7e22ce);
    color:#fff;
    transform:translateY(-2px);
}

.btn-secondary{
    border:none;
    border-radius:12px;
    padding:10px 24px;
    font-weight:600;
    background:#6b7280;
}

.btn-secondary:hover{
    background:#4b5563;
}

input[type=file]{
    padding:10px;
}

.invalid-feedback{
    font-size:14px;
}

@media(max-width:768px){

    .top-header{
        padding:30px;
    }

    .top-header h2{
        font-size:28px;
    }

}
</style>

<div class="main-card">

    <div class="top-header">

        <h2>Tambah Buku</h2>

        <p class="mb-0">
            Lengkapi data buku berikut.
        </p>

    </div>

    <div class="p-4">

        <form action="{{ url('/buku/store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">

                <label>Judul Buku</label>

                <input
                    type="text"
                    name="judul"
                    value="{{ old('judul') }}"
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
                    value="{{ old('pengarang') }}"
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
                    value="{{ old('tahun_terbit') }}"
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
                    value="{{ old('stok',1) }}"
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
                    class="form-control @error('sinopsis') is-invalid @enderror">{{ old('sinopsis') }}</textarea>

                @error('sinopsis')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="mb-4">

                <label>Sampul Buku</label>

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
                class="btn btn-save">

                Simpan Buku

            </button>

            <a href="{{ url('/buku') }}"
               class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection