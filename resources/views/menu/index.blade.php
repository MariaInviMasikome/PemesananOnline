@php
    $tabs = [
        'food'   => ['Food', 'bi-egg-fried'],
        'snacks' => ['Snacks', 'bi-basket'],
        'drinks' => ['Drinks', 'bi-cup-hot'],
        'add-on' => ['Add-Ons', 'bi-plus-circle'],
    ];

    $pertama = collect($tabs)->keys()->first(fn($k) => isset($menu[$k]));
    $jumlahItem = collect($keranjang)->sum('qty');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Menu KEDABAR</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        html { scroll-behavior: smooth; }
        body { background: #f8f7f4; }

        .tab-kat .nav-link {
            display: flex; flex-direction: column; align-items: center;
            color: #999; background: none; border: none; padding: 8px 20px;
        }
        .tab-kat .nav-link i { font-size: 30px; }
        .tab-kat .nav-link span { font-size: 17px; font-family: Georgia, serif; }
        .tab-kat .nav-link.active { color: #222; background: none; }
        .tab-kat .nav-link.active i { color: #8cc10a; }

        .sub {
            border-bottom: 2px solid #8cc10a; display: inline-block;
            margin: 20px 0 12px; padding-bottom: 4px; font-weight: 700;
        }
        .kartu-menu { border: none; border-radius: 14px; overflow: hidden; }
        .foto-menu { height: 145px; width: 100%; object-fit: cover; }

        .panel-keranjang {
            position: sticky; top: 20px; border: none; border-radius: 16px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, .08);
        }
        .item-keranjang { border-bottom: 1px solid #eee; padding: 14px 0; }
        .tombol-jumlah {
            width: 30px; height: 30px; padding: 0;
            display: inline-flex; align-items: center; justify-content: center;
        }

        .tombol-melayang {
            position: fixed; right: 16px; bottom: 16px; z-index: 1030;
            background: #198754; color: #fff; padding: 12px 18px;
            border-radius: 50px; font-size: 20px; text-decoration: none;
            box-shadow: 0 4px 14px rgba(0, 0, 0, .3);
        }

        @media (max-width: 991px) {
            .panel-keranjang { position: static; margin-top: 24px; }
        }
    </style>
</head>

<body>
<div class="container-fluid container-xl py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Menu KEDABAR</h4>
            <div class="text-muted small">
                Halo, <strong>{{ session('pelanggan.nama') }}</strong>
                — Meja {{ session('pelanggan.nomor_meja') }}
            </div>
        </div>
        <a href="/keluar" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Ganti
        </a>
    </div>

    @if(session('sukses'))
        <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="row g-4 align-items-start">

        {{-- KIRI: DAFTAR MENU --}}
        <div class="col-lg-8">

            <ul class="nav tab-kat justify-content-center mb-4">
                @foreach($tabs as $key => [$label, $ikon])
                    @if(isset($menu[$key]))
                        <li class="nav-item">
                            <button class="nav-link {{ $key === $pertama ? 'active' : '' }}"
                                    data-bs-toggle="tab" data-bs-target="#tab-{{ $key }}" type="button">
                                <i class="bi {{ $ikon }}"></i>
                                <span>{{ $label }}</span>
                            </button>
                        </li>
                    @endif
                @endforeach
            </ul>

            <div class="tab-content">
                @foreach($tabs as $key => [$label, $ikon])
                    @if(isset($menu[$key]))
                        <div class="tab-pane fade {{ $key === $pertama ? 'show active' : '' }}" id="tab-{{ $key }}">

                            @foreach($menu[$key]->groupBy('category') as $kategori => $daftar)
                                <h5 class="sub">{{ $kategori ?: $label }}</h5>

                                <div class="row g-3">
                                    @foreach($daftar as $m)
                                        <div class="col-6 col-md-4 col-xl-3">
                                            <div class="card kartu-menu h-100 shadow-sm">

                                                @if($m->img)
                                                    <img src="{{ asset($m->img) }}" class="foto-menu" alt="{{ $m->name }}">
                                                @elseif($m->img_small)
                                                    <img src="{{ asset($m->img_small) }}" class="foto-menu" alt="{{ $m->name }}">
                                                @else
                                                    <div class="foto-menu bg-secondary-subtle d-flex align-items-center justify-content-center text-muted small">
                                                        Tidak ada gambar
                                                    </div>
                                                @endif

                                                <div class="card-body p-3">
                                                    <h6 class="card-title">{{ $m->name }}</h6>
                                                    @if($m->description)
                                                        <p class="small text-muted mb-2">{{ $m->description }}</p>
                                                    @endif
                                                    <strong>Rp {{ number_format($m->price, 0, ',', '.') }}</strong>
                                                </div>

                                                <div class="card-footer bg-white border-0 p-3 pt-0">
                                                    <form action="/keranjang/tambah/{{ $m->id }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="btn btn-success btn-sm w-100">
                                                            <i class="bi bi-plus-lg"></i> Keranjang
                                                        </button>
                                                    </form>
                                                </div>

                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach

                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        {{-- KANAN: KERANJANG --}}
        <div class="col-lg-4">
            <div class="card panel-keranjang" id="keranjang">
                <div class="card-header bg-white border-0 p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-cart3"></i> Keranjang</h5>
                        <span class="badge text-bg-success">{{ $jumlahItem }} item</span>
                    </div>
                </div>

                <div class="card-body px-3 pt-0">

                    @if(count($keranjang) > 0)

                        @foreach($keranjang as $id => $item)
                            <div class="item-keranjang">
                                <div class="d-flex justify-content-between gap-2">
                                    <div>
                                        <div class="fw-semibold">{{ $item['nama'] }}</div>
                                        <div class="text-muted small">
                                            Rp {{ number_format($item['harga'], 0, ',', '.') }} / item
                                        </div>
                                    </div>
                                    <div class="text-end fw-semibold">
                                        Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <form action="/keranjang/kurang/{{ $id }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-secondary btn-sm tombol-jumlah">
                                                <i class="bi bi-dash"></i>
                                            </button>
                                        </form>

                                        <span class="fw-semibold">{{ $item['qty'] }}</span>

                                        <form action="/keranjang/tambah/{{ $id }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-success btn-sm tombol-jumlah">
                                                <i class="bi bi-plus"></i>
                                            </button>
                                        </form>
                                    </div>

                                    <form action="/keranjang/hapus/{{ $id }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-link text-danger btn-sm p-0">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach

                        <div class="d-flex justify-content-between align-items-center mt-3 mb-3">
                            <span class="fw-semibold">Total</span>
                            <h5 class="mb-0 text-success">Rp {{ number_format($total, 0, ',', '.') }}</h5>
                        </div>

                        <form action="/pesan" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success w-100 py-2">
                                Checkout <i class="bi bi-arrow-right"></i>
                            </button>
                        </form>

                        <p class="small text-muted text-center mt-2 mb-0">
                            Periksa pesanan sebelum melanjutkan pembayaran.
                        </p>

                    @else

                        <div class="text-center py-5">
                            <i class="bi bi-cart-x text-secondary" style="font-size: 42px;"></i>
                            <p class="fw-semibold mt-3 mb-1">Keranjang masih kosong</p>
                            <p class="text-muted small mb-0">Pilih makanan atau minuman untuk mulai memesan.</p>
                        </div>

                    @endif

                </div>
            </div>
        </div>

    </div>
</div>

{{-- TOMBOL KERANJANG MELAYANG (HANYA DI HP) --}}
<a href="#keranjang" class="tombol-melayang d-lg-none">
    <i class="bi bi-cart3"></i>
    <span class="badge text-bg-light">{{ $jumlahItem }}</span>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.querySelectorAll('[data-bs-toggle="tab"]').forEach(function (btn) {
    btn.addEventListener('shown.bs.tab', function () {
        localStorage.setItem('tab-aktif', btn.getAttribute('data-bs-target'));
    });
});

var simpan = localStorage.getItem('tab-aktif');
if (simpan) {
    var tombol = document.querySelector('[data-bs-target="' + simpan + '"]');
    if (tombol) { new bootstrap.Tab(tombol).show(); }
}
</script>

</body>
</html>