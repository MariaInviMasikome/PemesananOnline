<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KeranjangController extends Controller
{
    public function index()
    {
        $keranjang = session('keranjang', []);
        $total = collect($keranjang)->sum(fn($i) => $i['harga'] * $i['qty']);

        return view('keranjang.index', compact('keranjang', 'total'));
    }

    public function tambah(Request $request, Menu $menu)
    {
        $keranjang = session('keranjang', []);

        if (isset($keranjang[$menu->id])) {
            $keranjang[$menu->id]['qty']++;
        } else {
            $keranjang[$menu->id] = [
                'nama'  => $menu->name,
                'harga' => $menu->price,
                'qty'   => 1,
            ];
        }

        session(['keranjang' => $keranjang]);
        return back()->with('buka', $request->has('buka'));
    }

    public function kurang(Request $request, $id)
    {
        $keranjang = session('keranjang', []);

        if (isset($keranjang[$id])) {
            $keranjang[$id]['qty']--;
            if ($keranjang[$id]['qty'] <= 0) {
                unset($keranjang[$id]);
            }
        }

        session(['keranjang' => $keranjang]);
        return back()->with('buka', $request->has('buka'));
    }

    public function hapus(Request $request, $id)
    {
        $keranjang = session('keranjang', []);
        unset($keranjang[$id]);
        session(['keranjang' => $keranjang]);
        return back()->with('buka', $request->has('buka'));
    }

    public function kosongkan()
    {
        session()->forget('keranjang');
        return back()->with('buka', true);
    }

    // ===== CHECKOUT: simpan pesanan berstatus pending =====
    public function pesan(Request $request)
    {
        $keranjang = session('keranjang', []);
        if (empty($keranjang)) {
            return redirect('/menu');
        }

        $pelanggan = session('pelanggan');
        $total     = collect($keranjang)->sum(fn($i) => $i['harga'] * $i['qty']);

        $userId = DB::table('users')->value('id');
        if (!$userId) {
            return back()->with('error', 'Tabel users masih kosong. Tambahkan 1 user dulu.');
        }

        $trx = DB::transaction(function () use ($keranjang, $pelanggan, $total, $userId) {
            $invoice = (int) DB::table('transactions')->max('invoice_number') + 1;

            $trx = Transaction::create([
                'invoice_number'     => $invoice,
                'user_id'            => $userId,
                'customer'           => $pelanggan['nama'] . ' - Meja ' . $pelanggan['nomor_meja'],
                'payment_method'     => 'Cash',
                'total_amount'       => $total,
                'final_total_amount' => $total,
                'paid'               => 0,
                'status'             => 'pending',
            ]);

            $kolom = Schema::getColumnListing('transactions_detail');

            foreach ($keranjang as $menuId => $item) {
                $baris = [];
                $isi = function (array $kandidat, $nilai) use (&$baris, $kolom) {
                    foreach ($kandidat as $k) {
                        if (in_array($k, $kolom)) {
                            $baris[$k] = $nilai;
                            break;
                        }
                    }
                };

                $isi(['transaction_id', 'transactions_id', 'trans_id'], $trx->id);
                $isi(['invoice_number'], $trx->invoice_number);
                $isi(['menu_id'], $menuId);
                $isi(['menu_name', 'name'], $item['nama']);
                $isi(['quantity', 'qty', 'amount'], $item['qty']);
                $isi(['price', 'menu_price', 'unit_price'], $item['harga']);
                $isi(['subtotal', 'sub_total', 'total_price', 'total'], $item['harga'] * $item['qty']);

                if (in_array('created_at', $kolom)) { $baris['created_at'] = now(); }
                if (in_array('updated_at', $kolom)) { $baris['updated_at'] = now(); }

                // menunggu keputusan kasir per menu
                $baris['item_status'] = 'pending';

                DB::table('transactions_detail')->insert($baris);
            }

            return $trx;
        });

        session()->forget('keranjang');

        // simpan id pesanan di sesi, supaya hanya pemesan ini yang bisa membukanya
        $saya = session('pesanan_saya', []);
        $saya[] = $trx->id;
        session(['pesanan_saya' => $saya]);

        return redirect('/bayar/' . $trx->id);
    }

    // pelanggan hanya boleh membuka pesanannya sendiri
    private function milikSaya($id): void
    {
        abort_unless(in_array((int) $id, session('pesanan_saya', [])), 403);
    }

    // ===== Halaman status pesanan =====
    public function bayar($id)
    {
        $this->milikSaya($id);

        $trx = Transaction::findOrFail($id);

        if ($trx->status === 'paid') {
            return redirect('/sukses/' . $trx->id);
        }

        $items = DB::table('transactions_detail as d')
            ->leftJoin('menu as m', 'm.id', '=', 'd.menu_id')
            ->where('d.invoice_number', $trx->invoice_number)
            ->select('m.name', 'd.quantity', 'd.price', 'd.item_status', 'd.reject_reason')
            ->get();

        return view('keranjang.bayar', compact('trx', 'items'));
    }

    // ===== Bayar: hanya boleh kalau sudah dikonfirmasi kasir =====
    public function prosesBayar(Request $request, $id)
    {
        $this->milikSaya($id);
        $request->validate(['metode' => 'required|in:cash,qris']);

        $trx = Transaction::findOrFail($id);
        abort_if($trx->status !== 'confirmed', 403, 'Pesanan belum dikonfirmasi kasir.');

        $metode = $request->metode;

        $trx->update([
            'payment_method' => $metode === 'cash' ? 'Cash' : 'E-Wallet',
            'e_wallet_type'  => $metode === 'cash' ? null : 'QRIS',
            'paid'           => $trx->final_total_amount,
            'money_change'   => 0,
            'status'         => 'paid',
            'paid_at'        => now(),
        ]);

        return redirect('/sukses/' . $trx->id);
    }

    public function sukses($id)
    {
        $this->milikSaya($id);

        $trx = Transaction::findOrFail($id);
        if ($trx->status !== 'paid') {
            return redirect('/bayar/' . $trx->id);
        }

        $metode = strtolower($trx->e_wallet_type ?? 'cash');

        return view('keranjang.sukses', compact('trx', 'metode'));
    }
}