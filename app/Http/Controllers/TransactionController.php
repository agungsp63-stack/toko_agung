<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('product')->orderBy('id', 'desc')->get();
        $products = Product::orderBy('nama_barang', 'asc')->get();

        return view('transactions.index', compact('transactions', 'products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'jenis'      => 'required|in:masuk,keluar',
            'jumlah'     => 'required|integer|min:1',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $product = Product::findOrFail($data['product_id']);

        // Cek jika transaksi keluar/penjualan melebihi stok yang tersedia
        if ($data['jenis'] === 'keluar' && $product->stok < $data['jumlah']) {
            return back()->withErrors([
                'jumlah' => "Stok {$product->nama_barang} tidak mencukupi! Sisa stok saat ini: {$product->stok}."
            ])->withInput();
        }

        DB::transaction(function () use ($data, $product) {
            // 1. Simpan riwayat transaksi
            Transaction::create([
                'product_id' => $product->id,
                'jenis'      => $data['jenis'],
                'jumlah'     => $data['jumlah'],
                'keterangan' => $data['keterangan'],
                'user_name'  => Auth::user()->name ?? 'Admin',
            ]);

            // 2. Update stok pada tabel products
            if ($data['jenis'] === 'masuk') {
                $product->increment('stok', $data['jumlah']);
            } else {
                $product->decrement('stok', $data['jumlah']);
            }
        });

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dicatat dan stok barang telah diperbarui.');
    }
}
