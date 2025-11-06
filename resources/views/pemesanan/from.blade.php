<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BUS AKAP</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">

    {{-- Navbar dari partials --}}
    @include('partials.navbar')

    <div class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow mt-10">
        <h2 class="text-xl font-semibold mb-4 text-center text-blue-700">Form Pemesanan Tiket Bus</h2>

        <form action="{{ route('pemesanan.store') }}" method="POST" id="formPemesanan">
            @csrf
            <div class="mb-3">
                <label class="block font-medium text-gray-700">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="border p-2 w-full rounded" required>
            </div>

            <div class="mb-3">
                <label class="block font-medium text-gray-700">Nomor Identitas (KTP)</label>
                <input type="text" name="nomor_identitas" maxlength="16" class="border p-2 w-full rounded" required>
            </div>

            <div class="mb-3">
                <label class="block font-medium text-gray-700">No. HP</label>
                <input type="text" name="no_hp" class="border p-2 w-full rounded" required>
            </div>

            <div class="mb-3">
                <label class="block font-medium text-gray-700">Kelas Penumpang</label>
                <select name="kelas_penumpang" class="border p-2 w-full rounded">
                    @foreach($kelas as $k)
                        <option value="{{ $k }}">{{ $k }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="block font-medium text-gray-700">Tanggal Keberangkatan</label>
                <input type="date" name="tanggal_keberangkatan" class="border p-2 w-full rounded" required>
            </div>

            <div class="mb-3">
                <label class="block font-medium text-gray-700">Jumlah Penumpang</label>
                <input type="number" name="jumlah_penumpang" max="5" class="border p-2 w-full rounded" required>
            </div>

            <div class="mb-3">
                <label class="block font-medium text-gray-700">Jumlah Penumpang Lansia</label>
                <input type="number" name="jumlah_lansia" max="5" class="border p-2 w-full rounded" required>
            </div>

            <div class="mb-3 flex justify-between">
                <button type="button" id="btnHitung" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded transition">
                    Hitung Total Bayar
                </button>
            </div>

            <div class="mb-3">
                <label class="block font-medium text-gray-700">Total Bayar (Rp)</label>
                <input type="text" name="total_bayar" id="totalBayar" readonly class="border p-2 w-full bg-gray-100 rounded">
            </div>

            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded w-full transition">
                Pesan Tiket
            </button>
        </form>

        @if(session('success'))
            <div class="mt-4 bg-green-100 text-green-700 p-3 rounded">
                {{ session('success') }}
            </div>
        @endif
    </div>

    {{-- Script Hitung Total --}}
    <script>
    document.getElementById('btnHitung').addEventListener('click', async () => {
        const data = {
            kelas: document.querySelector('[name="kelas_penumpang"]').value,
            jumlah_penumpang: document.querySelector('[name="jumlah_penumpang"]').value,
            jumlah_lansia: document.querySelector('[name="jumlah_lansia"]').value,
        };

        const res = await fetch("{{ route('pemesanan.hitungTotal') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify(data)
        });

        const json = await res.json();
        document.getElementById('totalBayar').value = json.total.toLocaleString('id-ID');
    });
    </script>

</body>
</html>
