<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BUS AKAP</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-800">
    @include('partials.navbar')

    <div class="max-w-5xl mx-auto mt-10 bg-white shadow-md rounded-lg p-6">
        <h2 class="text-2xl font-semibold mb-4">Riwayat Pemesanan</h2>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <table class="w-full border-collapse border border-gray-300">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="border border-gray-300 p-2">Nama</th>
                    <th class="border border-gray-300 p-2">Kelas</th>
                    <th class="border border-gray-300 p-2">Tanggal</th>
                    <th class="border border-gray-300 p-2">Penumpang</th>
                    <th class="border border-gray-300 p-2">Lansia</th>
                    <th class="border border-gray-300 p-2">Total Bayar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayat as $r)
                <tr class="hover:bg-gray-100">
                    <td class="border border-gray-300 p-2">{{ $r->nama_lengkap }}</td>
                    <td class="border border-gray-300 p-2">{{ $r->kelas_penumpang }}</td>
                    <td class="border border-gray-300 p-2">{{ $r->tanggal_keberangkatan }}</td>
                    <td class="border border-gray-300 p-2">{{ $r->jumlah_penumpang }}</td>
                    <td class="border border-gray-300 p-2">{{ $r->jumlah_lansia }}</td>
                    <td class="border border-gray-300 p-2">Rp {{ number_format($r->total_bayar, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-gray-500 p-3">Belum ada pemesanan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
