<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog; // Tambahkan import ini
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Tambahkan import ini

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('id', 'desc')->get();
        return view('products.index', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'required|string',
        ]);

        $product = Product::create($data);

        // Catat ke Riwayat
        ActivityLog::create([
            'user_name'   => Auth::user()->name ?? 'Admin',
            'aksi'        => 'Tambah',
            'nama_barang' => $product->nama_barang,
            'keterangan'  => "Menambahkan barang baru (Stok: {$product->stok}, Harga: Rp " . number_format($product->harga, 0, ',', '.') . ")",
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Barang berhasil ditambahkan');
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'required|string',
        ]);

        $product = Product::findOrFail($id);
        $stokLama = $product->stok;
        $hargaLama = $product->harga;

        $product->update($data);

        // Catat ke Riwayat
        ActivityLog::create([
            'user_name'   => Auth::user()->name ?? 'Admin',
            'aksi'        => 'Edit',
            'nama_barang' => $product->nama_barang,
            'keterangan'  => "Mengubah data (Stok: {$stokLama} -> {$product->stok}, Harga: Rp " . number_format($hargaLama, 0, ',', '.') . " -> Rp " . number_format($product->harga, 0, ',', '.') . ")",
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $namaBarang = $product->nama_barang;
        $product->delete();

        // Catat ke Riwayat
        ActivityLog::create([
            'user_name'   => Auth::user()->name ?? 'Admin',
            'aksi'        => 'Hapus',
            'nama_barang' => $namaBarang,
            'keterangan'  => "Menghapus barang '{$namaBarang}' dari daftar.",
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Barang berhasil dihapus');
    }

    public function exportPdf()
    {
        $products = Product::orderBy('id', 'desc')->get();
        $pdf = Pdf::loadView('products.pdf', compact('products'));
        return $pdf->download('daftar-barang-toko-agung-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Tampilkan halaman riwayat aktivitas.
     */
    public function riwayat()
    {
        $logs = ActivityLog::orderBy('id', 'desc')->get();
        return view('products.riwayat', compact('logs'));
    }
}
