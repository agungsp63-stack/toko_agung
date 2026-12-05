<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Tampilkan daftar barang.
     */
    public function index()
    {
        $products = Product::orderBy('id', 'desc')->get();

        return view('products.index', compact('products'));
    }

    /**
     * Simpan barang baru.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'required|string',
        ]);

        Product::create($data);

        return redirect()->route('products.index')
            ->with('success', 'Barang berhasil ditambahkan');
    }

    /**
     * Perbarui data barang (dipanggil oleh form Edit: PUT /products/{id}).
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'required|string',
        ]);

        $product = Product::findOrFail($id);
        $product->update($data);

        return redirect()->route('products.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Hapus barang (dipanggil oleh form Hapus: DELETE /products/{id}).
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Barang berhasil dihapus');
    }

    /**
     * Export daftar barang ke file PDF.
     */
    public function exportPdf()
    {
        $products = Product::orderBy('id', 'desc')->get();

        $pdf = Pdf::loadView('products.pdf', compact('products'));
        
        return $pdf->download('daftar-barang-toko-agung-' . date('Y-m-d') . '.pdf');
        
    }
}
