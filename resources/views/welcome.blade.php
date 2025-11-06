<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus AKAP</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-800">
    {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Section Home --}}
    <section class="text-center py-20 bg-blue-600 text-white">
        <h1 class="text-5xl font-bold mb-4">Selamat Datang di Layanan Bus AKAP</h1>
        <p class="text-lg mb-6">Perjalanan nyaman dan aman dari Bogor ke Bandung bersama kami!</p>
        <a href="/pemesanan" class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-blue-100 transition">Pesan Tiket Sekarang</a>
    </section>

    {{-- Section Daftar Kelas --}}
    <section id="kelas" class="py-20 bg-white">
        <div class="max-w-6xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-10 text-blue-700">Kelas Bus Kami</h2>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Kelas Ekonomi -->
                <div class="bg-gray-50 rounded-xl shadow hover:shadow-lg transition">
                    <img src="https://i.ibb.co/9rTgLr3/bus-ekonomi.jpg" alt="Bus Ekonomi" class="rounded-t-xl h-52 w-full object-cover">
                    <div class="p-5 text-center">
                        <h3 class="text-xl font-semibold mb-2 text-blue-600">Kelas Ekonomi</h3>
                        <p class="text-gray-600 mb-4">Fasilitas standar dengan harga terjangkau untuk perjalanan hemat.</p>
                        <a href="/pemesanan" class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Pilih Kelas Ini</a>
                    </div>
                </div>

                <!-- Kelas Bisnis -->
                <div class="bg-gray-50 rounded-xl shadow hover:shadow-lg transition">
                    <img src="https://i.ibb.co/2cjKQpX/bus-bisnis.jpg" alt="Bus Bisnis" class="rounded-t-xl h-52 w-full object-cover">
                    <div class="p-5 text-center">
                        <h3 class="text-xl font-semibold mb-2 text-blue-600">Kelas Bisnis</h3>
                        <p class="text-gray-600 mb-4">Kursi lebih lega dan nyaman untuk pengalaman perjalanan lebih baik.</p>
                        <a href="/pemesanan" class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Pilih Kelas Ini</a>
                    </div>
                </div>

                <!-- Kelas Eksekutif -->
                <div class="bg-gray-50 rounded-xl shadow hover:shadow-lg transition">
                    <img src="https://i.ibb.co/R6GmjMJ/bus-eksekutif.jpg" alt="Bus Eksekutif" class="rounded-t-xl h-52 w-full object-cover">
                    <div class="p-5 text-center">
                        <h3 class="text-xl font-semibold mb-2 text-blue-600">Kelas Eksekutif</h3>
                        <p class="text-gray-600 mb-4">Reclining seat dan AC full untuk kenyamanan maksimal.</p>
                        <a href="/pemesanan" class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Pilih Kelas Ini</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section Daftar Harga --}}
    <section id="harga" class="py-20 bg-gray-100">
        <div class="max-w-4xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-8 text-blue-700">Daftar Harga Tiket</h2>

            <div class="overflow-x-auto bg-white rounded-xl shadow">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-blue-600 text-white">
                        <tr>
                            <th class="p-4">No</th>
                            <th class="p-4">Kelas</th>
                            <th class="p-4">Harga</th>
                            <th class="p-4">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700">
                        <tr class="border-t hover:bg-gray-50">
                            <td class="p-4">1</td>
                            <td class="p-4 font-semibold">Ekonomi</td>
                            <td class="p-4">Rp 100.000</td>
                            <td class="p-4">Tanpa AC, kursi standar</td>
                        </tr>
                        <tr class="border-t hover:bg-gray-50">
                            <td class="p-4">2</td>
                            <td class="p-4 font-semibold">Bisnis</td>
                            <td class="p-4">Rp 150.000</td>
                            <td class="p-4">Dengan AC dan kursi nyaman</td>
                        </tr>
                        <tr class="border-t hover:bg-gray-50">
                            <td class="p-4">3</td>
                            <td class="p-4 font-semibold">Eksekutif</td>
                            <td class="p-4">Rp 200.000</td>
                            <td class="p-4">Reclining seat dan fasilitas lengkap</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

</body>
</html>
