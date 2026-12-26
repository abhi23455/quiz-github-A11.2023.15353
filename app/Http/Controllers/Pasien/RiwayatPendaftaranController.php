<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RiwayatPendaftaranController extends Controller
{
    public function index(): View
    {
        $pendaftarans = DaftarPoli::where('id_pasien', Auth::id())
            ->with([
                'jadwalPeriksa.dokter.poli',
                'periksas',
            ])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('pasien.riwayat-pendaftaran.index', compact('pendaftarans'));
    }

    public function show(int $id): View
    {
        $pendaftaran = DaftarPoli::where('id_pasien', Auth::id())
            ->with([
                'jadwalPeriksa.dokter.poli',
                'periksas' => fn ($query) => $query->latest('tgl_periksa'),
                'periksas.detailPeriksas.obat',
            ])
            ->findOrFail($id);

        abort_if($pendaftaran->periksas->isEmpty(), 404);

        return view('pasien.riwayat-pendaftaran.show', compact('pendaftaran'));
    }
}
