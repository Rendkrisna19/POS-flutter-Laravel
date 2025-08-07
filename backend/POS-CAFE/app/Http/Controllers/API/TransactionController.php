<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi data yang dikirim dari Flutter
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric',
            'total_amount' => 'required|numeric',
            'payment_method' => 'required|string|in:cash,midtrans',
        ]);

        // Gunakan DB Transaction untuk memastikan semua data tersimpan atau tidak sama sekali
        DB::beginTransaction();
        try {
            // 2. Buat entri baru di tabel 'transactions'
            $transaction = Transaction::create([
                'invoice_number' => 'INV-' . time() . '-' . Auth::id(),
                'user_id' => Auth::id(), // ID Kasir yang sedang login
                'total_amount' => $validated['total_amount'],
                'payment_method' => $validated['payment_method'],
                'status' => 'pending', // Status awal
            ]);

            // 3. Simpan setiap item di keranjang ke tabel 'transaction_details'
            foreach ($validated['items'] as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'menu_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }

            // 4. Logika berdasarkan Metode Pembayaran
            if ($validated['payment_method'] === 'cash') {
                // Jika pembayaran tunai, langsung anggap lunas
                $transaction->update(['status' => 'paid']);
                DB::commit();

                // **INI BAGIAN YANG DIPERBAIKI**
                // Kembalikan respons yang benar untuk pembayaran tunai
                return response()->json([
                    'message' => 'Transaksi tunai berhasil disimpan.',
                    'transaction' => $transaction->load('details.menu') // Muat detail untuk struk
                ], 201);
            } else if ($validated['payment_method'] === 'midtrans') {
                // Konfigurasi Midtrans

                Config::$serverKey = 'SB-Mid-server-vnvOUjIHzPHTCYdvypYcWmwp';
                Config::$isProduction = false;
                Config::$isSanitized = true;
                Config::$is3ds = true;

                // Buat parameter untuk Midtrans Snap
                $params = [
                    'transaction_details' => [
                        'order_id' => $transaction->invoice_number,
                        'gross_amount' => (int) $transaction->total_amount,
                    ],
                    'customer_details' => [
                        'first_name' => Auth::user()->name,
                        'email' => Auth::user()->email,
                    ],
                ];

                // Dapatkan Snap Token dari Midtrans
                $snapToken = Snap::getSnapToken($params);

                // Simpan snap token ke transaksi
                $transaction->update(['midtrans_snap_token' => $snapToken]);
                DB::commit();

                // Kembalikan respons yang berisi Snap Token DAN data transaksi
                return response()->json([
                    'message' => 'Token Midtrans berhasil dibuat.',
                    'snap_token' => $snapToken,
                    'transaction' => $transaction->load('details.menu')
                ], 201);
            }
        } catch (\Exception $e) {
            // Jika terjadi error, batalkan semua proses database
            DB::rollBack();
            return response()->json(['message' => 'Terjadi kesalahan saat membuat transaksi.', 'error' => $e->getMessage()], 500);
        }
    }
}
