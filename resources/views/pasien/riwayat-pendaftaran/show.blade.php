<x-layouts.app title="Detail Riwayat Pendaftaran">
    @php
    $periksa = $pendaftaran->periksas->first();
    $jadwal = $pendaftaran->jadwalPeriksa;
    @endphp

    <div class="mb-6 flex items-center gap-3">
        <a href="{{ route('pasien.riwayat-pendaftaran.index') }}"
            class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200">
            <i class="fas fa-arrow-left text-sm"></i>
        </a>
        <h2 class="text-2xl font-bold text-slate-800">Detail Riwayat Pendaftaran</h2>
    </div>

    <div class="flex flex-col gap-5">
        <section class="card border border-slate-200 bg-base-100 shadow-sm">
            <div class="border-b border-slate-200 px-6 py-4">
                <h3 class="font-bold text-slate-800">Informasi Pendaftaran dan Pemeriksaan</h3>
            </div>
            <div class="space-y-3 px-6 py-5 text-sm">
                <p><span class="inline-block w-36 font-medium text-slate-500">Poli</span>{{ $jadwal?->dokter?->poli?->nama_poli ?? '-' }}</p>
                <p><span class="inline-block w-36 font-medium text-slate-500">Dokter</span>{{ $jadwal?->dokter?->nama ?? '-' }}</p>
                <p><span class="inline-block w-36 font-medium text-slate-500">Tanggal Jadwal</span>{{ $pendaftaran->tanggal_jadwal ? \Carbon\Carbon::parse($pendaftaran->tanggal_jadwal)->format('d/m/Y') : 'Belum ditentukan' }}</p>
                <p><span class="inline-block w-36 font-medium text-slate-500">No. Antrian</span>{{ $pendaftaran->no_antrian }}</p>
                <p><span class="inline-block w-36 font-medium text-slate-500">Keluhan</span>{{ $pendaftaran->keluhan ?: '-' }}</p>
                <p><span class="inline-block w-36 font-medium text-slate-500">Tanggal Periksa</span>{{ \Carbon\Carbon::parse($periksa->tgl_periksa)->format('d/m/Y H:i') }}</p>
                <p><span class="inline-block w-36 font-medium text-slate-500">Catatan Dokter</span>{{ $periksa->catatan ?: 'Tidak ada catatan' }}</p>
            </div>
        </section>

        <section class="card overflow-hidden border border-slate-200 bg-base-100 shadow-sm">
            <div class="border-b border-slate-200 px-6 py-4">
                <h3 class="font-bold text-slate-800">Obat yang Diresepkan</h3>
            </div>
            @if($periksa->detailPeriksas->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead class="bg-slate-100 text-xs uppercase tracking-wider text-slate-500">
                        <tr><th>Nama Obat</th><th>Harga</th></tr>
                    </thead>
                    <tbody>
                        @foreach($periksa->detailPeriksas as $detail)
                        <tr>
                            <td>{{ $detail->obat?->nama_obat ?? '-' }}</td>
                            <td>Rp {{ number_format($detail->obat?->harga ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="px-6 py-5 text-sm text-slate-400">Tidak ada obat yang diresepkan.</p>
            @endif
        </section>

        <section class="card border border-slate-200 bg-base-100 shadow-sm">
            <div class="flex items-center justify-between px-6 py-5">
                <span class="font-bold text-slate-700">Total Biaya Periksa</span>
                <span class="text-xl font-bold text-[#2d4499]">Rp {{ number_format($periksa->biaya_periksa, 0, ',', '.') }}</span>
            </div>
        </section>
    </div>
</x-layouts.app>
