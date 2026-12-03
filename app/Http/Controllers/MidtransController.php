<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransController extends Controller
{
    public function token(Request $request, $id)
    {
        $request->validate([
            'metode' => 'required|in:qris,transfer',
        ]);

        $trx = Transaction::findOrFail($id);

        if ((int) $trx->final_total_amount <= 0) {
            return response()->json([
                'message' => 'Total transaksi tidak valid.',
            ], 422);
        }

        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        if (empty(Config::$serverKey)) {
            return response()->json([
                'message' => 'Server Key Midtrans belum dikonfigurasi.',
            ], 500);
        }

        $orderId = 'KDB-' . $trx->invoice_number . '-' . $trx->id;

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) $trx->final_total_amount,
            ],
            'customer_details' => [
                'first_name' => $trx->customer ?: 'Pelanggan KEDABAR',
            ],
            'enabled_payments' => $request->metode === 'qris'
                ? ['qris']
                : ['bank_transfer'],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);

            return response()->json([
                'token' => $snapToken,
            ]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'message' => 'Gagal membuat pembayaran. Periksa konfigurasi Midtrans.',
            ], 500);
        }
    }
}
