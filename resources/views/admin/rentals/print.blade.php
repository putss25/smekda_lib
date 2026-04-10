<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman - E-Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print { body { -webkit-print-color-adjust: exact; } }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f3f4f6; }
    </style>
</head>
<body class="bg-white p-10 font-sans text-gray-900">

    <div class="flex items-center justify-between border-b-4 border-black pb-4 mb-6">
        <div class="text-center flex-1 px-4">
            <h1 class="text-2xl font-bold uppercase">SMK NEGERI 2 PURWAKARTA</h1>
            <h2 class="text-lg font-semibold">LAPORAN SIRKULASI (PEMINJAMAN)</h2>
        </div>
    </div>

    <div class="text-center mb-6">
        <h3 class="text-xl font-bold underline">DATA PEMINJAMAN BUKU</h3>
        <p class="text-sm text-gray-500 mt-1">Dicetak pada: {{ date('d F Y, H:i') }}</p>
    </div>

    <table class="w-full text-sm mb-8">
        <thead>
            <tr>
                <th class="text-center w-10">No</th>
                <th>Nama Peminjam</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rentals as $rental)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="font-bold uppercase">{{ $rental->user->name ?? 'User Dihapus' }}</td>
                <td>{{ $rental->book->title ?? 'Buku Dihapus' }}</td>
                <td>{{ \Carbon\Carbon::parse($rental->loan_date)->format('d/m/Y') }}</td>
                <td>
                    @if($rental->return_date)
                        {{ \Carbon\Carbon::parse($rental->return_date)->format('d/m/Y') }}
                    @else
                        -
                    @endif
                </td>
                <td class="text-center">
                    @if($rental->return_date)
                        <span class="font-bold text-green-600">Dikembalikan</span>
                    @else
                        <span class="font-bold text-yellow-600">Dipinjam</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center py-4">Belum ada transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="flex justify-end mt-16">
        <div class="text-center mr-10">
            <p class="mb-20">Purwakarta, {{ date('d F Y') }}<br>Kepala Perpustakaan,</p>
            <p class="font-bold underline">( ............................................ )</p>
        </div>
    </div>

    <script>window.onload = function() { window.print(); }</script>
</body>
</html>