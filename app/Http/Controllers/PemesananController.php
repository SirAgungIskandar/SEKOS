<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PemesananController extends Controller
{
    public function create(Request $request)
    {
        $kamars = Kamar::orderBy('lantai')->orderBy('nomor_kamar')->get();

        $selectedKamarId = $request->query('kamar');
        $kamar = $selectedKamarId
            ? $kamars->firstWhere('id', (int) $selectedKamarId)
            : $kamars->first();

        $hargaBulanan = $kamar?->harga_bulanan ?? 1250000;
        $biayaLayanan = 25000;

        $user = Auth::user();

        return view('pemesanan', [
            'kamars' => $kamars,
            'kamar' => $kamar,
            'hargaBulanan' => $hargaBulanan,
            'biayaLayanan' => $biayaLayanan,
            'user' => $user,
            'defaultTanggal' => now()->addDays(1)->format('Y-m-d'),
            'defaultDurasi' => 1,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kamar_id' => ['nullable', 'exists:kamars,id'],
            'tanggal_mulai' => ['required', 'date'],
            'durasi_bulan' => ['required', 'integer', 'min:1', 'max:24'],
            'nama_lengkap' => ['required', 'string', 'max:120'],
            'nomor_whatsapp' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:150'],
        ]);

        $kamar = !empty($validated['kamar_id'])
            ? Kamar::find($validated['kamar_id'])
            : Kamar::first();

        $hargaBulanan = $kamar?->harga_bulanan ?? 1250000;
        $durasi = (int) $validated['durasi_bulan'];
        $biayaLayanan = 25000;
        $subtotal = $hargaBulanan * $durasi;
        $totalBayar = $subtotal + $biayaLayanan;

        $request->session()->put('pemesanan_draft', [
            'kamar_id' => $kamar?->id,
            'nomor_kamar' => $kamar?->nomor_kamar ?? 'A-101',
            'lantai' => $kamar?->lantai ?? 'Lantai 1',
            'harga_bulanan' => $hargaBulanan,
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'durasi_bulan' => $durasi,
            'nama_lengkap' => $validated['nama_lengkap'],
            'nomor_whatsapp' => $validated['nomor_whatsapp'],
            'email' => $validated['email'],
            'subtotal' => $subtotal,
            'biaya_layanan' => $biayaLayanan,
            'total_bayar' => $totalBayar,
        ]);

        return redirect()->route('pembayaran.index');
    }
}
