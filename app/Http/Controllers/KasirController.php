<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class KasirController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        return view('kasir.index', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $itemsJson = $request->input('items');
        $items = json_decode($itemsJson, true); 

        // Validasi manual setelah decode
        if (!$items || !is_array($items) || count($items) == 0) {
            return back()->with('error', 'Keranjang masih kosong!');
        }

        DB::beginTransaction(); 
    
        try {
            $subtotal = 0;
            $itemsToSave = []; // Array baru untuk simpan data yang bersih
            
            foreach ($items as $item) {
                $product = Product::findOrFail($item['product_id']);
                
                // Cek stok
                if ($product->stok < $item['qty']) {
                    throw new \Exception("Stok {$product->nama_item} tidak mencukupi!");
                }
                
                $subtotalItem = $item['harga'] * $item['qty'];
                $subtotal += $subtotalItem;
                
                // Masukkan ke array bersih untuk disimpan ke DB
                $itemsToSave[] = [
                    'product_id' => $product->id,
                    'qty' => $item['qty'],
                    'harga' => $item['harga'],
                    'subtotal' => $subtotalItem
                ];
            }

            // Hitung diskon & total
            $diskonPercent = $request->diskon ?? 0;
            $diskon = ($subtotal * $diskonPercent) / 100;
            $total = $subtotal - $diskon;
            $uangDiterima = $request->uang_diterima;
            $kembalian = $uangDiterima - $total;

            // Simpan Transaksi (Header)
            $transaction = Transaction::create([
                'kode_transaksi' => 'TRX' . now()->format('YmdHis'),
                'user_id' => auth()->id(),
                'subtotal' => $subtotal,
                'diskon' => $diskon,
                'total' => $total,
                'uang_diterima' => $uangDiterima,
                'kembalian' => $kembalian,
                'payment_method' => $request->payment_method,
            ]);

            // Simpan Detail Item & Update Stok
            foreach ($itemsToSave as $item) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['product_id'],
                    'qty' => $item['qty'],
                    'harga' => $item['harga'],
                    'subtotal' => $item['subtotal'],
                ]);

            // Kurangi stok produk
            $product = Product::find($item['product_id']);
            $product->stok -= $item['qty'];
            $product->save();
        }

        DB::commit();
        
        // REDIRECT KE HALAMAN PRINT (HANYA INI YANG DIPAKAI)
        return redirect()->route('kasir.print', $transaction->id);
        
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Transaksi gagal: ' . $e->getMessage())->withInput();
        }
    }
    public function print($id)
    {
        $transaction = Transaction::with(['user', 'items.product'])->findOrFail($id);
        return view('kasir.print', compact('transaction'));
    }

    /**
     * Methods below are unused for POS, redirect to index
     */
    public function create() { return redirect()->route('kasir.index'); }
    public function show(string $id) { return redirect()->route('kasir.index'); }
    public function edit(string $id) { return redirect()->route('kasir.index'); }
    public function update(Request $request, string $id) { return redirect()->route('kasir.index'); }
    public function destroy(string $id) { return redirect()->route('kasir.index'); }
}
