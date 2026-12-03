@php
    // GANTI dengan nomor WhatsApp Kedabar: awali 62, tanpa 0, tanpa spasi atau tanda +
    // contoh: 0812 3456 7890 ditulis 6281234567890
    $noWa = '6282348152401';

    $pesanWa = "Halo Kedabar, saya sudah membayar via QRIS.\n"
             . "Nomor pesanan: #{$trx->invoice_number}\n"
             . "Atas nama: {$trx->customer}\n"
             . "Total: Rp " . number_format($trx->final_total_amount, 0, ',', '.') . "\n"
             . "Bukti bayar saya lampirkan di bawah ini.";
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesanan Berhasil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5 text-center" style="max-width:500px;">
    <div class="card shadow-sm p-4">
        <h3 class="text-success">Pesanan Berhasil!</h3>
        <p class="mb-1">Nomor pesanan: <strong>#{{ $trx->invoice_number }}</strong></p>
        <p class="mb-1">Atas nama: <strong>{{ $trx->customer }}</strong></p>
        <h4 class="my-3">Total: Rp {{ number_format($trx->final_total_amount, 0, ',', '.') }}</h4>

        <hr>

        @if($metode === 'qris')
            <h5>Bayar dengan QRIS</h5>
            <p>Scan kode di bawah, lalu masukkan nominal
                <strong>Rp {{ number_format($trx->final_total_amount, 0, ',', '.') }}</strong>.</p>

            <img src="{{ asset('images/qris.jpeg') }}" alt="QRIS"
                 class="img-fluid d-block mx-auto mb-3" style="max-width:300px;">

            <div class="d-flex justify-content-center gap-2 mb-3">
                <a href="{{ asset('images/qris.jpeg') }}" download="QRIS-Kedabar.jpeg"
                   class="btn btn-outline-success btn-sm">
                    Unduh QRIS
                </a>
                <button type="button" id="tombol-bagikan" class="btn btn-outline-primary btn-sm">
                    Bagikan
                </button>
            </div>

            <p class="small text-muted mb-2">Setelah membayar, kirim bukti bayar ke WhatsApp Kedabar.</p>

            <a href="https://wa.me/{{ $noWa }}?text={{ rawurlencode($pesanWa) }}"
               target="_blank" rel="noopener"
               class="btn btn-success w-100">
                Kirim bukti bayar via WhatsApp
            </a>
            <p class="small text-muted mt-2 mb-0">
                Setelah WhatsApp terbuka, tekan ikon lampiran dan pilih foto bukti bayar Anda.
            </p>
        @else
            <h5>Bayar Cash</h5>
            <p>Silakan lakukan pembayaran di kasir dan sebutkan nomor pesanan Anda.</p>
        @endif

        <a href="/menu" class="btn btn-primary mt-3">Kembali ke Menu</a>
    </div>
</div>

@if($metode === 'qris')
<script>
document.getElementById('tombol-bagikan').addEventListener('click', async function () {
    var url = "{{ asset('images/qris.jpeg') }}";
    try {
        var res  = await fetch(url);
        var blob = await res.blob();
        var file = new File([blob], 'QRIS-Kedabar.jpeg', { type: blob.type });

        if (navigator.canShare && navigator.canShare({ files: [file] })) {
            await navigator.share({ files: [file], title: 'QRIS Kedabar' });
        } else if (navigator.share) {
            await navigator.share({ title: 'QRIS Kedabar', url: url });
        } else {
            alert('Fitur bagikan tidak didukung. Gunakan tombol Unduh QRIS.');
        }
    } catch (e) {
        alert('Gagal membagikan. Gunakan tombol Unduh QRIS.');
    }
});
</script>
@endif
</body>
</html>