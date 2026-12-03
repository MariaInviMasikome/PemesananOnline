<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bayar Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ config('midtrans.client_key') }}"></script>
</head>
<body class="bg-light">
<div class="container py-5 text-center" style="max-width:500px;">
    <div class="card shadow-sm p-4">
        <h4>Bayar Online</h4>
        <p class="mb-1">Pesanan <strong>#{{ $trx->invoice_number }}</strong></p>
        <h3 class="my-3">Rp {{ number_format($trx->final_total_amount, 0, ',', '.') }}</h3>
        <button id="tombol-bayar" class="btn btn-success w-100">Bayar Sekarang</button>
    </div>
</div>

<script>
document.getElementById('tombol-bayar').addEventListener('click', function () {
    snap.pay('{{ $snapToken }}', {
        onSuccess: function () { window.location = '/sukses/{{ $trx->id }}'; },
        onPending: function () { window.location = '/sukses/{{ $trx->id }}'; },
        onError:   function () { alert('Pembayaran gagal, coba lagi.'); }
    });
});
</script>
</body>
</html>