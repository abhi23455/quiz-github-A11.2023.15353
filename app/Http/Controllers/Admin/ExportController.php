<?php

namespace App\Http\Controllers\Admin;

use App\Exports\TableExport;
use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\User;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportController extends Controller
{
    public function excel(string $type): BinaryFileResponse
    {
        [$title, $headings, $rows] = $this->exportData($type);

        return Excel::download(
            new TableExport($headings, $rows),
            strtolower(str_replace(' ', '-', $title)).'.xlsx'
        );
    }

    public function pdf(string $type): Response
    {
        [$title, $headings, $rows] = $this->exportData($type);

        return app('dompdf.wrapper')
            ->loadView('admin.exports.pdf', compact('title', 'headings', 'rows'))
            ->download(strtolower(str_replace(' ', '-', $title)).'.pdf');
    }

    private function exportData(string $type): array
    {
        return match ($type) {
            'dokter' => [
                'Data Dokter',
                ['Nama', 'Poli', 'No. HP', 'Email'],
                User::where('role', 'dokter')->with('poli')->orderBy('nama')->get()
                    ->map(fn (User $dokter) => [
                        $dokter->nama,
                        $dokter->poli?->nama_poli ?? '-',
                        $dokter->no_hp ?? '-',
                        $dokter->email,
                    ])->all(),
            ],
            'pasien' => [
                'Data Pasien',
                ['No. RM', 'Nama', 'No. KTP', 'No. HP', 'Email', 'Alamat'],
                User::where('role', 'pasien')->orderBy('nama')->get()
                    ->map(fn (User $pasien) => [
                        $pasien->no_rm ?? '-',
                        $pasien->nama,
                        $pasien->no_ktp ?? '-',
                        $pasien->no_hp ?? '-',
                        $pasien->email,
                        $pasien->alamat ?? '-',
                    ])->all(),
            ],
            'obat' => [
                'Data Obat',
                ['Nama Obat', 'Kemasan', 'Stok', 'Harga'],
                Obat::orderBy('nama_obat')->get()
                    ->map(fn (Obat $obat) => [
                        $obat->nama_obat,
                        $obat->kemasan ?? '-',
                        $obat->stok,
                        $obat->harga,
                    ])->all(),
            ],
            default => abort(404),
        };
    }
}
