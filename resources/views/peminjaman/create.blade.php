@extends('layout.app')

@section('title','Form Peminjaman')

@section('content')

<style>
body{
    background:linear-gradient(135deg,#f4f0ff,#efe7ff,#faf7ff);
}

.main-card{
    max-width:900px;
    margin:auto;
    background:#fff;
    border-radius:28px;
    overflow:hidden;
    border:1px solid #ede9fe;
    box-shadow:0 18px 45px rgba(124,58,237,.15);
}

.top-header{
    background:linear-gradient(135deg,#5b21b6,#7c3aed,#a855f7);
    color:#fff;
    padding:40px;
}

.top-header h2{
    font-size:38px;
    font-weight:800;
    margin-bottom:6px;
}

.top-header p{
    margin:0;
    opacity:.95;
    font-size:17px;
}

.form-body{
    padding:40px;
}

label{
    font-weight:700;
    color:#4c1d95;
    margin-bottom:8px;
}

.form-control,
.form-select{
    border:2px solid #e9d5ff;
    border-radius:14px;
    padding:13px 16px;
    transition:.3s;
    box-shadow:none;
}

.form-control:focus,
.form-select:focus{
    border-color:#8b5cf6;
    box-shadow:0 0 0 .18rem rgba(139,92,246,.18);
}

.info-box{
    background:#f5f3ff;
    border-left:5px solid #8b5cf6;
    padding:20px;
    border-radius:14px;
    margin-top:20px;
}

.info-box h5{
    color:#6d28d9;
    font-weight:700;
}

.info-box ul{
    margin:10px 0 0;
}

.btn-save{
    background:linear-gradient(135deg,#7c3aed,#9333ea);
    color:#fff;
    border:none;
    padding:12px 28px;
    border-radius:14px;
    font-weight:700;
    transition:.3s;
}

.btn-save:hover{
    background:linear-gradient(135deg,#6d28d9,#7e22ce);
    color:#fff;
    transform:translateY(-2px);
}

.btn-back{
    border-radius:14px;
    padding:12px 28px;
    font-weight:700;
}

.alert{
    border:none;
    border-radius:14px;
}
</style>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card main-card">

                <div class="top-header">

                    <h2>📚 Form Peminjaman Buku</h2>

                    <p class="mb-0">
                        Silakan isi data peminjaman.
                    </p>

                </div>

                <div class="card-body p-5">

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

                    <form action="{{ route('peminjaman.store') }}" method="POST">

                        @csrf

                        <div class="mb-4">

                            <label>Buku</label>

                            <select
                                name="buku_id"
                                class="form-select @error('buku_id') is-invalid @enderror">

                                <option value="">
                                    -- Pilih Buku --
                                </option>

                                @foreach($bukus as $buku)

                                <option
                                    value="{{ $buku->id }}"
                                    {{ old('buku_id', request('buku')) == $buku->id ? 'selected' : '' }}>

                                    {{ $buku->judul }} (Stok : {{ $buku->stok }})

                                </option>

                                @endforeach

                            </select>

                            @error('buku_id')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                            @enderror

                        </div>

                        <div class="mb-4">

                            <label>Durasi (Hari)</label>

                            <input
                                type="number"
                                name="durasi"
                                min="1"
                                value="{{ old('durasi',3) }}"
                                class="form-control @error('durasi') is-invalid @enderror">

                            @error('durasi')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                            @enderror

                        </div>

                        <div class="info-box mb-4">

                            <b>Ketentuan</b>

                            <ul class="mb-0 mt-2">

                                <li>Pinjam maksimal 3 hari gratis.</li>

                                <li>Lebih dari 3 hari dikenakan Rp2.000/hari.</li>

                                <li>Status awal otomatis Menunggu Konfirmasi.</li>

                                <li>Stok otomatis berkurang setelah berhasil dipinjam.</li>

                            </ul>

                        </div>

                        <div class="d-flex gap-3">

                            <button
                                type="submit"
                                class="btn btn-save">

                                📚 Pinjam Buku

                            </button>

                            <a
                                href="{{ route('buku.index') }}"
                                class="btn btn-back">

                                ← Kembali

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection