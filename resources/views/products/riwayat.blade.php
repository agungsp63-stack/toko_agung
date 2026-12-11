<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Aktivitas - Toko Agung</title>
    <script src="https://tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    @include('layouts.navbar')

    <div class="max-w-6xl mx-auto px-6 py-10">
        <!-- JUDUL -->
        <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Riwayat Aktivitas Barang</h1>
                <p class="text-gray-500 mt-2">Catatan penambahan, perubahan, dan penghapusan data barang</p>
            </div>
            <a href="{{ route('products.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-center">
                &larr; Kembali ke Daftar Barang
            </a>
        </div>

        <!-- TABEL RIWAYAT -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-blue-600 text-white">
                        <tr>
                            <th class="px-5 py-4 border text-center">No</th>
                            <th class="px-5 py-4 border text-center">Waktu</th>
                            <th class="px-5 py-4 border text-center">Admin / User</th>
                            <th class="px-5 py-4 border text-center">Aksi</th>
                            <th class="px-5 py-4 border text-center">Nama Barang</th>
                            <th class="px-5 py-4 border text-center">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($logs as $log)
                            <tr class="hover:bg-blue-50">
                                <td class="px-5 py-4 text-center">{{ $loop->iteration }}</td>
                                <td class="px-5 py-4 text-sm text-gray-600 whitespace-nowrap">
                                    {{ $log->created_at->format('d M Y, H:i') }}
                                </td>
                                <td class="px-5 py-4 font-medium text-gray-800 text-center">
                                    {{ $log->user_name }}
                                </td>
                                <td class="px-5 py-4 text-center">
                                    @if ($log->aksi == 'Tambah')
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">Tambah</span>
                                    @elseif ($log->aksi == 'Edit')
                                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-semibold">Edit</span>
                                    @else
                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">Hapus</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 font-semibold text-gray-800">{{ $log->nama_barang }}</td>
                                <td class="px-5 py-4 text-gray-600 text-sm">{{ $log->keterangan }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-gray-500">
                                    Belum ada riwayat aktivitas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
