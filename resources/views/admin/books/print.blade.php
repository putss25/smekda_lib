<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Buku - Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* CSS Khusus Cetak agar tabel rapi */
        @media print {
            body { -webkit-print-color-adjust: exact; }
        }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid black !important; padding: 8px; text-align: left; }
        th { background-color: #f3f4f6 !important; }
    </style>
</head>
<body class="bg-white p-10 font-sans text-gray-900">

    <div class="flex items-center justify-between border-b-4 border-black pb-4 mb-6">
        <div class="w-24 h-24 flex items-center justify-center bg-gray-200 border border-gray-400 text-xs text-center font-bold">
            LOGO<br>SEKOLAH
        </div>

        <div class="text-center flex-1 px-4">
            <h1 class="text-2xl font-bold uppercase tracking-wide">SMK NEGERI 2 PURWAKARTA</h1>
            <h2 class="text-lg font-semibold">PERPUSTAKAAN DIGITAL (E-LIBRARY)</h2>
            <p class="text-sm text-gray-600">Jl. Jend. A. Yani No. 123, Purwakarta, Jawa Barat</p>
            <p class="text-sm text-gray-600">Telp: (0264) 123456 | Email: info@smkn2purwakarta.sch.id</p>
        </div>
    </div>

    <div class="text-center mb-6">
        <h3 class="text-xl font-bold underline decoration-2 underline-offset-4">LAPORAN DATA BUKU</h3>
        <p class="text-sm text-gray-500 mt-1">Dicetak pada: {{ date('d F Y, H:i') }}</p>
    </div>

    <table class="w-full text-sm mb-8">
        <thead>
            <tr>
                <th class="w-10 text-center">No</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Kategori</th>
                <th class="text-center">Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse($books as $book)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="font-bold">{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->publisher }}</td>
                {{-- PERBAIKAN: Memanggil ->name agar tidak muncul JSON --}}
                <td>{{ $book->category->name ?? '-' }}</td>
                <td class="text-center">{{ $book->stock }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-4">Tidak ada data buku.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="flex justify-end mt-16">
        <div class="text-center mr-10">
            <p class="mb-20">Purwakarta, {{ date('d F Y') }}<br>Kepala Perpustakaan,</p>
            <p class="font-bold underline">( ............................................ )</p>
            <p>NIP. 19850101 201001 1 001</p>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
