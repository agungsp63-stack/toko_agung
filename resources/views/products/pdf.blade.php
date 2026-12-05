<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Daftar Barang Toko Agung</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            font-size: 20px;
            color: #1e3a8a;
        }
        .header p {
            margin: 5px 0 0;
            font-size: 11px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
        }
        th {
            background-color: #2563eb;
            color: #ffffff;
            text-align: center;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 25px;
            text-align: right;
            font-size: 11px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>DAFTAR BARANG TOKO AGUNG</h2>
        <p>Laporan Data Stok & Harga Barang | Dicetak pada: {{ date('d-m-Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="25%">Nama Barang</th>
                <th width="18%">Harga</th>
                <th width="10%">Stok</th>
                <th width="42%">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td><strong>{{ $product->nama_barang }}</strong></td>
                    <td class="text-right">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $product->stok }}</td>
                    <td>{{ $product->deskripsi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data barang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total Jenis Barang: <strong>{{ $products->count() }}</strong> item
    </div>
</body>
</html>
