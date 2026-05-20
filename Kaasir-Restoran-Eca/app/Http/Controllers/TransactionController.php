<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function checkout(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string',
            'cart' => 'required|array',
            'cart.*.id' => 'required|exists:products,id',
            'cart.*.qty' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $subtotal = 0;
            $details = [];

            foreach ($request->cart as $item) {
                $product = Product::findOrFail($item['id']);
                
                if ($product->stok < $item['qty']) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Stok ' . $product->nama_produk . ' tidak mencukupi. Sisa: ' . $product->stok
                    ], 400);
                }

                $product->stok -= $item['qty'];
                $product->save();

                $subtotal += ($product->harga * $item['qty']);
                $details[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->nama_produk,
                    'price' => $product->harga,
                    'qty' => $item['qty'],
                ];
            }

            $tax = $subtotal * 0.10;
            $total = $subtotal + $tax;

            $transaction = \App\Models\Transaction::create([
                'invoice_number' => 'TRX-' . time() . '-' . rand(100, 999),
                'customer_name' => $request->customer_name,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
            ]);

            foreach ($details as $detail) {
                $transaction->details()->create($detail);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil diproses dan stok telah dikurangi.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses transaksi: ' . $e->getMessage()
            ], 500);
        }
    }
}
