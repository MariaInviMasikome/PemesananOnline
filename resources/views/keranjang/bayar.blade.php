@php
    $adaDitolak = $items->contains(fn($i) => $i->item_status === 'rejected');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Status Pesanan</title>
    @if(in_array($trx->status, ['pending', 'confirmed']))
        <meta http-equiv="refresh" content="5">
    @endif
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f8f7f4">
<div class="container py-4" style="max-width:520px">

    <h4 class="mb-1">Pesanan #{{ $trx->invoice_number }}</h4>
    <div class="text-muted small mb-3">{{ $trx->customer }}</div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <div class="fw-semibold mb-2">Isi pesanan</div>

            @foreach($items as $it)
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        @if($it->item_status === 'rejected')
                            <span class="text-decoration-line-through text-muted">{{ $it->name }} x {{ $it->quantity }}</span>
                            <div class="small text-danger">{{ $it->reject_reason ?: 'Stok habis' }}</div>
                        @else
                            <span>{{ $it->name }} x {{ $it->quantity }}</span>
                            @if($it->item_status === 'pending')
                                <div class="small text-warning">Menunggu kasir</div>
                            @else
                                <div class="small text-success">Diterima</div>
                            @endif
                        @endif
                    </div>

                    @if($trx->status === 'confirmed' && $it->item_status === 'accepted')
                        <span>Rp {{ number_format($it->price * $it->quantity, 0, ',', '.') }}</span>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    @if($adaDitolak)
        <div class="alert alert-warning">
            <div class="fw-semibold mb-1">Ada menu yang stoknya habis</div>
            <div class="small mb-2">
                Kamu bisa memesan menu lain sebagai pengganti. Menu pengganti akan menjadi
                pesanan baru dan dikonfirmasi kasir sendiri. Pesanan ini tetap bisa dibayar
                untuk menu yang sudah diterima.
            </div>
            <a href="/menu" class="btn btn-warning btn-sm">Pesan menu lain</a>
        </div>
    @endif

    @if($trx->status === 'pending')

        <div class="alert alert-warning text-center">
            <div class="spinner-border spinner-border-sm"></div>
            Pesanan terkirim. Menunggu konfirmasi kasir...
            <div class="small mt-1">Halaman ini diperbarui otomatis.</div>
        </div>

    @elseif($trx->status === 'confirmed')

        <div class="alert alert-success text-center">Pesanan dikonfirmasi kasir.</div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-semibold">Total yang harus dibayar</span>
                    <h4 class="mb-0 text-success">Rp {{ number_format($trx->final_total_amount, 0, ',', '.') }}</h4>
                </div>

                <form method="POST" action="/bayar/{{ $trx->id }}">
                    @csrf
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="metode" id="cash" value="cash" checked>
                        <label class="form-check-label" for="cash">Cash</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="radio" name="metode" id="qris" value="qris">
                        <label class="form-check-label" for="qris">QRIS</label>
                    </div>
                    <button class="btn btn-success w-100 py-2">Bayar Sekarang</button>
                </form>
            </div>
        </div>

    @elseif($trx->status === 'rejected')

        <div class="alert alert-danger text-center">
            Maaf, semua menu yang dipesan sedang stok habis.
        </div>
        <a href="/menu" class="btn btn-primary w-100">Pesan menu lain</a>

    @endif

</div>
</body>
</html>