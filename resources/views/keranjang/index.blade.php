<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Keranjang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width:800px;">
    <h3 class="mb-1">Keranjang</h3>
    <p class="text-muted">
        Atas nama <strong>{{ session('pelanggan.nama') }}</strong>,
        Meja {{ session('pelanggan.nomor_meja') }}
    </p>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(count($keranjang) === 0)
        <div class="alert alert-info">Keranjang masih kosong.</div>
        <a href="/menu" class="btn btn-primary">Kembali ke menu</a>
    @else
        <div class="table-responsive">
        <table class="table bg-white align-middle">
            <thead>
                <tr>
                    <th>Menu</th>
                    <th>Harga</th>
                    <th class="text-center">Jumlah</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @foreach($keranjang as $id => $item)
                <tr>
                    <td>{{ $item['nama'] }}</td>
                    <td>{{ number_format($item['harga'], 0, ',', '.') }}</td>
                    <td class="text-center">
                        <div class="d-inline-flex align-items-center gap-2">
                            <form action="/keranjang/kurang/{{ $id }}" method="POST">
                                @csrf
                                <button class="btn btn-sm btn-outline-secondary">-</button>
                            </form>
                            <strong>{{ $item['qty'] }}</strong>
                            <form action="/keranjang/tambah/{{ $id }}" method="POST">
                                @csrf
                                <button class="btn btn-sm btn-outline-secondary">+</button>
                            </form>
                        </div>
                    </td>
                    <td>{{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}</td>
                    <td>
                        <form action="/keranjang/hapus/{{ $id }}" method="POST">
                            @csrf
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-end">Total</th>
                    <th colspan="2">Rp {{ number_format($total, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>
        </div>

<form action="/pesan" method="POST" class="mt-3">
    @csrf
    <a href="/menu" class="btn btn-outline-primary">Tambah menu lagi</a>
    <button type="submit" class="btn btn-success">Pesan Sekarang</button>
</form>
    @endif
</div>
</body>
</html>