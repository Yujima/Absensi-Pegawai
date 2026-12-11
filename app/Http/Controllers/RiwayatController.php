<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Pegawai;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        
        $request->merge([
            'dari'   => $request->query('dari') ?: today()->subDays(6)->toDateString(),
            'sampai' => $request->query('sampai') ?: today()->toDateString(),
        ]);

        $validated = $request->validate([
            'dari'       => 'required|date_format:Y-m-d',
            'sampai'     => 'required|date_format:Y-m-d|after_or_equal:dari',
            'pegawai_id' => 'nullable|integer|exists:pegawais,id',
        ]);

        $pegawaiId = $validated['pegawai_id'] ?? null;

        $riwayat = Absensi::query()
            ->join('pegawais', 'pegawais.id', '=', 'absensis.pegawai_id')
            ->select('absensis.*')
            ->with('pegawai')
            ->whereBetween('absensis.tanggal', [$validated['dari'], $validated['sampai']])
            ->when($pegawaiId, fn ($q, $id) => $q->where('absensis.pegawai_id', $id))
            ->orderByDesc('absensis.tanggal')
            ->orderBy('pegawais.nama_pegawai')
            ->paginate(10)
            ->withQueryString();

        return view('riwayat', [
            'riwayat'       => $riwayat,
            'dari'          => $validated['dari'],
            'sampai'        => $validated['sampai'],
            'pegawaiId'     => $pegawaiId,
            'daftarPegawai' => Pegawai::orderBy('nama_pegawai')->get(['id', 'nama_pegawai']),
        ]);
    }
}
