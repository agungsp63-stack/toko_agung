<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Transaksi - Toko Agung</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    @include('layouts.navbar')

    <div class="max-w-6xl mx-auto px-6 py-10">
        <!-- JUDUL -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Riwayat Transaksi Stok</h1>
            <p class="text-gray-500 mt-2">Catat penjualan (stok keluar) dan penambahan barang (stok masuk)</p>
        </div>

        {{-- Pesan sukses --}}
        @if (session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-5">
                {{ session('success') }}
            </div>
        @endif

        {{-- Pesan error --}}
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded-lg mb-5">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- BARIS TOMBOL & PENCARIAN -->
        <div class="bg-white p-5 rounded-lg shadow-sm mb-5 flex flex-col md:flex-row gap-4 md:items-center md:justify-between">
            <button type="button" onclick="toggleModalTransaksi()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-center">
                + Catat Transaksi (Masuk / Keluar)
            </button>

            <input type="text" id="search" placeholder="Cari barang atau keterangan..."
                class="border border-gray-300 rounded-lg px-4 py-2 w-full md:w-72 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- TABEL RIWAYAT TRANSAKSI -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-blue-600 text-white">
                        <tr>
                            <th class="px-5 py-4 border text-center">No</th>
                            <th class="px-5 py-4 border text-center">Tanggal & Jam</th>
                            <th class="px-5 py-4 border text-center">Nama Barang</th>
                            <th class="px-5 py-4 border text-center">Jenis</th>
                            <th class="px-5 py-4 border text-center">Jumlah</th>
                            <th class="px-5 py-4 border text-center">Keterangan</th>
                            <th class="px-5 py-4 border text-center">Admin</th>
                        </tr>
                    </thead>
                    <tbody id="transactionTable" class="divide-y">
                        @forelse ($transactions as $trx)
                            <tr class="hover:bg-blue-50">
                                <td class="px-5 py-4 text-center">{{ $loop->iteration }}</td>
                                <td class="px-5 py-4 text-sm text-gray-600 whitespace-nowrap">
                                    {{ $trx->created_at->format('d M Y, H:i') }}
                                </td>
                                <td class="px-5 py-4 font-semibold text-gray-800">
                                    {{ $trx->product->nama_barang }}
                                </td>
                                <td class="px-5 py-4 text-center">
                                    @if ($trx->jenis === 'masuk')
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                                            Stok Masuk (+)
                                        </span>
                                    @else
                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">
                                            Penjualan / Keluar (-)
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-center font-bold">
                                    {{ $trx->jenis === 'masuk' ? '+' : '-' }}{{ $trx->jumlah }}
                                </td>
                                <td class="px-5 py-4 text-gray-600">
                                    {{ $trx->keterangan ?? '-' }}
                                </td>
                                <td class="px-5 py-4 text-center text-sm text-gray-600">
                                    {{ $trx->user_name }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-10 text-center text-gray-500">
                                    Belum ada riwayat transaksi. Klik tombol "+ Catat Transaksi" untuk memulai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Modal Catat Transaksi --}}
        <div id="modalTransaksi" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
            <div class="bg-white p-6 rounded-2xl shadow-lg w-96">
                <h2 class="text-lg font-bold mb-4">Catat Transaksi Stok</h2>
                <form action="{{ route('transactions.store') }}" method="POST">
                    @csrf

                    <label for="product_id" class="text-sm font-medium">Pilih Barang</label>
                    <select id="product_id" name="product_id" class="w-full border p-2 mb-3 rounded bg-white" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">
                                {{ $product->nama_barang }} (Sisa Stok: {{ $product->stok }})
                            </option>
                        @endforeach
                    </select>

                    <label for="jenis" class="text-sm font-medium">Jenis Transaksi</label>
                    <select id="jenis" name="jenis" class="w-full border p-2 mb-3 rounded bg-white" required>
                        <option value="keluar">Penjualan / Barang Keluar (-)</option>
                        <option value="masuk">Restock / Barang Masuk (+)</option>
                    </select>

                    <label for="jumlah" class="text-sm font-medium">Jumlah</label>
                    <input type="number" id="jumlah" name="jumlah" min="1" class="w-full border p-2 mb-3 rounded" required>

                    <label for="keterangan" class="text-sm font-medium">Keterangan (Opsional)</label>
                    <input type="text" id="keterangan" name="keterangan" placeholder="Contoh: Terjual ke pelanggan / Kulakan" class="w-full border p-2 mb-3 rounded">

                    <div class="flex justify-end gap-3 mt-2">
                        <button type="button" onclick="toggleModalTransaksi()"
                            class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg">
                            Batal
                        </button>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script>
        function toggleModalTransaksi() {
            const modal = document.getElementById('modalTransaksi');
            modal.classList.toggle('hidden');
            modal.classList.toggle('flex');
        }

        document.getElementById('search').addEventListener('keyup', function () {
            const keyword = this.value.toLowerCase();
            document.querySelectorAll('#transactionTable tr').forEach(function (row) {
                row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
            });
        });
    </script>
</body>
</html>
