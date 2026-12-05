<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Toko Agung</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    @include('layouts.navbar')

    <div class="max-w-6xl mx-auto px-6 py-10">
        <!-- JUDUL -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Daftar Barang Toko Agung</h1>
            <p class="text-gray-500 mt-2">Data barang yang tersedia di toko</p>
        </div>

        {{-- Pesan sukses --}}
        @if (session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-5">
                {{ session('success') }}
            </div>
        @endif

        {{-- Pesan error validasi --}}
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded-lg mb-5">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white p-5 rounded-lg shadow-sm mb-5 flex flex-col md:flex-row gap-4 md:items-center md:justify-between">
            <button type="button" onclick="toggleModalTambah()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-center">
                + Tambah Barang
            </button>
            <!-- Tombol Export PDF -->
            <a href="{{ route('products.exportPdf') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-center">
                Export PDF
            </a>
            <input type="text" id="search" placeholder="Cari nama barang..."
                class="border border-gray-300 rounded-lg px-4 py-2 w-full md:w-72 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- TABEL -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-blue-600 text-white">
                        <tr>
                            <th class="px-5 py-4 border text-center">No</th>
                            <th class="px-5 py-4 border text-center">Nama Barang</th>
                            <th class="px-5 py-4 border text-center">Harga</th>
                            <th class="px-5 py-4 border text-center">Stok</th>
                            <th class="px-5 py-4 border text-center">Deskripsi</th>
                            <th class="px-5 py-4 border text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="productTable" class="divide-y">
                        @forelse ($products as $product)
                            <tr class="hover:bg-blue-50">
                                <td class="px-5 py-4 text-center">{{ $loop->iteration }}</td>
                                <td class="px-5 py-4 font-semibold text-gray-800">{{ $product->nama_barang }}</td>
                                <td class="px-5 py-4">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                                <td class="px-5 py-4 text-center">{{ $product->stok }}</td>
                                <td class="px-5 py-4 text-gray-600">{{ $product->deskripsi }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex gap-2 justify-center">
                                        <!-- Tombol Edit -->
                                        <button type="button"
                                            onclick="openEditModal({{ Js::from($product) }})"
                                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-1 rounded-2xl">
                                            Edit
                                        </button>

                                        <!-- Form Hapus -->
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-500 hover:bg-red-600 px-4 py-1 rounded-2xl text-white">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-gray-500">
                                    Belum ada data barang. Silakan klik tombol Tambah Barang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Modal Tambah --}}
        <div id="modalTambah" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
            <div class="bg-white p-6 rounded-2xl shadow-lg w-96">
                <h2 class="text-lg font-bold mb-4">Tambah Barang</h2>
                <form action="{{ route('products.store') }}" method="POST">
                    @csrf
                    <label for="nama_barang" class="text-sm font-medium">Nama Barang</label>
                    <input type="text" id="nama_barang" name="nama_barang" class="w-full border p-2 mb-3 rounded" required>

                    <label for="harga" class="text-sm font-medium">Harga Barang</label>
                    <input type="number" id="harga" name="harga" min="0" class="w-full border p-2 mb-3 rounded" required>

                    <label for="stok" class="text-sm font-medium">Stock Barang</label>
                    <input type="number" id="stok" name="stok" min="0" class="w-full border p-2 mb-3 rounded" required>

                    <label for="deskripsi" class="text-sm font-medium">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" class="w-full border p-2 mb-3 rounded" required></textarea>

                    <div class="flex justify-end gap-3 mt-2">
                        <button type="button" onclick="toggleModalTambah()"
                            class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg">
                            Cancel
                        </button>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                            Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Edit --}}
        <div id="modalEdit" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
            <div class="bg-white p-6 rounded-2xl shadow-lg w-96">
                <h2 class="text-lg font-bold mb-4">Edit Barang</h2>
                <!-- Action form diisi lewat JavaScript saat tombol Edit diklik -->
                <form id="formEdit" action="" method="POST">
                    @csrf
                    @method('PUT')

                    <label for="edit_nama_barang" class="text-sm font-medium">Nama Barang</label>
                    <input type="text" id="edit_nama_barang" name="nama_barang" class="w-full border p-2 mb-3 rounded" required>

                    <label for="edit_harga" class="text-sm font-medium">Harga Barang</label>
                    <input type="number" id="edit_harga" name="harga" min="0" class="w-full border p-2 mb-3 rounded" required>

                    <label for="edit_stok" class="text-sm font-medium">Stock Barang</label>
                    <input type="number" id="edit_stok" name="stok" min="0" class="w-full border p-2 mb-3 rounded" required>

                    <label for="edit_deskripsi" class="text-sm font-medium">Deskripsi</label>
                    <textarea id="edit_deskripsi" name="deskripsi" class="w-full border p-2 mb-3 rounded" required></textarea>

                    <div class="flex justify-end gap-3 mt-2">
                        <button type="button" onclick="closeEditModal()"
                            class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg">
                            Cancel
                        </button>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script>
        // Toggle Modal Tambah
        function toggleModalTambah() {
            const modal = document.getElementById('modalTambah');
            modal.classList.toggle('hidden');
            modal.classList.toggle('flex');
        }

        // Buka Modal Edit & isi data
        function openEditModal(product) {
            const modal = document.getElementById('modalEdit');
            const form = document.getElementById('formEdit');

            // Action mengarah ke route products.update => PUT /products/{id}
            form.action = "{{ url('products') }}/" + product.id;

            document.getElementById('edit_nama_barang').value = product.nama_barang;
            document.getElementById('edit_harga').value = parseInt(product.harga, 10);
            document.getElementById('edit_stok').value = product.stok;
            document.getElementById('edit_deskripsi').value = product.deskripsi;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        // Tutup Modal Edit
        function closeEditModal() {
            const modal = document.getElementById('modalEdit');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Pencarian tabel
        document.getElementById('search').addEventListener('keyup', function () {
            const keyword = this.value.toLowerCase();
            document.querySelectorAll('#productTable tr').forEach(function (row) {
                row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
            });
        });
    </script>
</body>
</html>
