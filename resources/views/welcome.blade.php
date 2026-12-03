<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Selamat Datang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container d-flex align-items-center justify-content-center" style="min-height:100vh;">
        <div class="card shadow-sm p-4" style="max-width:400px; width:100%;">
            <h3 class="text-center mb-1">Selamat Datang</h3>
            <p class="text-center text-muted">Isi data berikut untuk mulai memesan</p>

            <form action="/masuk" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" value="{{ old('nama') }}"
                           class="form-control @error('nama') is-invalid @enderror"
                           placeholder="Contoh: Budi">
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor Meja</label>
                    <input type="number" name="nomor_meja" value="{{ old('nomor_meja') }}"
                           class="form-control @error('nomor_meja') is-invalid @enderror"
                           placeholder="Contoh: 5">
                    @error('nomor_meja')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary w-100">Mulai Pesan</button>
            </form>
        </div>
    </div>
</body>
</html>