<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Selamat Datang di Kedabar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #d0cdbf 0%, #b08f5f 60%, #944c2b 100%);
        }
        .kartu {
            border: 0;
            border-radius: 24px;
            box-shadow: 0 12px 30px rgba(0,0,0,.25);
            max-width: 420px;
            width: 100%;
        }
        .logo { width: 70px; max-width: 20%; }
        .judul { font-weight: 800; color: #111; }
        .input-group-text { background: #dbd7c5; border: 0; color: #111; }
        .form-control { border: 2px solid #ffd400; }
        .form-control:focus { border-color: #e63946; box-shadow: 0 0 0 .2rem rgba(230,57,70,.2); }
        .tombol {
            background: #111; color: #e3b706; font-weight: 700;
            border-radius: 12px; padding: 12px; border: 0;
        }
        .tombol:hover { background: #e63946; color: #fff; }
    </style>
</head>
<body>
<div class="container d-flex align-items-center justify-content-center" style="min-height:100vh;">
    <div class="card kartu p-4 text-center">

        <img src="images/logoKDR.png" alt="Logo Kedabar" class="logo mx-auto">

        <h4 class="judul mt-2 mb-0">Selamat Datang di Kedabar</h4>
        <p class="text-muted">Isi data berikut untuk mulai memesan</p>

        <form action="/masuk" method="POST" class="text-start">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                    <input type="text" name="nama" value="{{ old('nama') }}"
                           class="form-control @error('nama') is-invalid @enderror"
                           placeholder="Contoh: Kedabar">
                </div>
                @error('nama')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Nomor Meja</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-grid-3x3-gap-fill"></i></span>
                    <input type="number" name="nomor_meja" value="{{ old('nomor_meja') }}"
                           class="form-control @error('nomor_meja') is-invalid @enderror"
                           placeholder="Contoh: 4">
                </div>
                @error('nomor_meja')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn tombol w-100">
                <i class="bi bi-cup-hot-fill me-1"></i> Mulai Pesan
            </button>
        </form>

        <p class="small text-muted mt-3 mb-0">Kedai Dadar Barenda</p>
    </div>
</div>
</body>
</html>