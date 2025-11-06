<?php

namespace App\Http\Controllers;

use App\Models\pemesanan;
use Illuminate\Http\Request;

class pemesanancontroller extends Controller
{
    public function create()
    {
        $kelas = ['Ekonomi', 'Bisnis', 'Eksekutif'];
        return view('pemesanan.from', compact('kelas'));
    }

    public function hitungTotal(Request $request)
    {
        $harga = [
            'Ekonomi' => 100000,
            'Bisnis' => 150000,
            'Eksekutif' => 300000,
        ];

        $kelas = $request->kelas;
        $jumlah = $request->jumlah_penumpang;
        $lansia = $request->jumlah_lansia;

        $totalNormal = ($jumlah - $lansia) * $harga[$kelas];
        $totalLansia = $lansia * ($harga[$kelas] * 0.9);

        return response()->json([
            'total' => $totalNormal + $totalLansia
        ]);
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'nama_lengkap' => 'required|string',
        'nomor_identitas' => 'required|string|max:16',
        'no_hp' => 'required|string|max:15',
        'kelas_penumpang' => 'required|in:Ekonomi,Bisnis,Eksekutif',
        'tanggal_keberangkatan' => 'required|date',
        'jumlah_penumpang' => 'required|integer|min:1',
        'jumlah_lansia' => 'nullable|integer|min:0',
        'total_bayar' => 'required',
    ]);

    // 🧹 Bersihkan titik pemisah ribuan sebelum simpan
    $validated['total_bayar'] = str_replace('.', '', $validated['total_bayar']);

    Pemesanan::create($validated);

    return redirect()->back()->with('success', 'Pemesanan berhasil disimpan!');
}


    public function riwayat()
    {
        $riwayat = pemesanan::latest()->get();
        return view('hasil.tabbok', compact('riwayat'));
    }
}
