<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peminjaman Buku</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #eef2f7, #dce7f7, #f8fafc);
            min-height: 100vh;
        }

        .main-card {
            border: none;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, .08);
        }

        .top-header {
            background: linear-gradient(135deg, #7c3aed, #4f46e5, #2563eb);
            color: white;
            padding: 35px;
        }

        .top-header h2 {
            font-size: 30px;
            font-weight: 800;
            margin: 0;
        }

        .top-header p {
            margin-top: 8px;
            opacity: .9;
        }

        .badge-edit {
            background: #eef2ff;
            color: #4338ca;
            padding: 8px 15px;
            border-radius: 12px;
            font-weight: 700;
        }

        label {
            font-weight: 700;
            color: #111827;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            border-radius: 14px;
            padding: 12px 15px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 .18rem rgba(79, 70, 229, .15);
        }

        .btn-update {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 12px 25px;
            font-weight: 700;
        }

        .btn-update:hover {
            color: white;
        }

        .btn-back {
            background: #6b7280;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 12px 25px;
            font-weight: 700;
        }

        .btn-back:hover {
            background: #4b5563;
            color: white;
        }

        .footer {
            color: #6b7280;
            font-size: 14px;
        }
    </style>

</head>

<body>

    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-lg-8">

                <div class="card main-card">

                    <div class="top-header">

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                            <div>
                                <h2>Edit Data Peminjaman</h2>
                                <p>Perbarui data peminjaman buku.</p>
                            </div>

                            <div class="badge-edit">
                                ID : {{ $peminjaman->id }}
                            </div>

                        </div>

                    </div>

                    <div class="card-body p-4 p-md-5">

                        <form action="/peminjaman/{{ $peminjaman->id }}" method="POST">

                            @csrf
                            @method('PUT')

                            <div class="mb-4">

                                <label>Nama Peminjam</label>

                                <select
                                    name="user_id"
                                    class="form-select @error('user_id') is-invalid @enderror">

                                    @foreach($users as $user)

                                    <option
                                        value="{{ $user->id }}"
                                        {{ old('user_id',$peminjaman->user_id)==$user->id ? 'selected' : '' }}>

                                        {{ $user->name }}

                                    </option>

                                    @endforeach

                                </select>

                                @error('user_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>

                            <div class="mb-4">

                                <label>Buku</label>

                                <select
                                    name="buku_id"
                                    class="form-select @error('buku_id') is-invalid @enderror">

                                    @foreach($bukus as $buku)

                                    <option
                                        value="{{ $buku->id }}"
                                        {{ old('buku_id',$peminjaman->buku_id)==$buku->id ? 'selected' : '' }}>

                                        {{ $buku->judul }}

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

                                <label>Durasi Peminjaman (Hari)</label>

                                <input
                                    type="number"
                                    name="durasi"
                                    value="{{ old('durasi',$peminjaman->durasi) }}"
                                    class="form-control @error('durasi') is-invalid @enderror">

                                @error('durasi')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>

                            <div class="mb-4">

                                <label>Biaya (Otomatis)</label>

                                <input
                                    type="number"
                                    class="form-control"
                                    value="{{ $peminjaman->biaya }}"
                                    readonly>

                                <small class="text-muted">
                                    Biaya akan dihitung otomatis saat data diperbarui.
                                </small>

                            </div>

                            <div class="mb-4">

                                <label>Status</label>

                                <select
                                    name="status"
                                    class="form-select @error('status') is-invalid @enderror">

                                    <option value="Menunggu Konfirmasi"
                                        {{ $peminjaman->status=='Menunggu Konfirmasi' ? 'selected':'' }}>
                                        Menunggu Konfirmasi
                                    </option>

                                    <option value="Sedang Dipinjam"
                                        {{ $peminjaman->status=='Sedang Dipinjam' ? 'selected':'' }}>
                                        Sedang Dipinjam
                                    </option>

                                    <option value="Sudah Dikembalikan"
                                        {{ $peminjaman->status=='Sudah Dikembalikan' ? 'selected':'' }}>
                                        Sudah Dikembalikan
                                    </option>

                                </select>

                                @error('status')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>

                            <div class="d-flex gap-3 flex-wrap">

                                <button type="submit" class="btn btn-update">
                                    💾 Update Peminjaman
                                </button>

                                <a href="/peminjaman" class="btn btn-back">
                                    ← Kembali
                                </a>

                            </div>

                        </form>

                        <hr class="my-4">

                        <div class="text-center footer">
                            UNIVERSITAS METHODIST INDONESIA • Sistem Informasi Perpustakaan Laravel 12
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>

</html>