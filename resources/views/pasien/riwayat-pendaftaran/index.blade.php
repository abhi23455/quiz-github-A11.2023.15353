<x-layouts.app title="Riwayat Pendaftaran Poli">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Riwayat Pendaftaran Poli</h2>
        <p class="mt-1 text-sm text-slate-500">Daftar pendaftaran Anda, dimulai dari yang terbaru.</p>
    </div>

    <div class="card overflow-hidden border border-slate-200 bg-base-100 shadow-sm">
        <div class="overflow-x-auto">
            <table class="table table-zebra w-full">
                <thead class="bg-slate-100 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th>Tanggal Jadwal</th>
                        <th>Poli</th>
                        <th>Dokter</th>
                        <th>Jadwal</th>
                        <th>No. Antrian</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendaftarans as $pendaftaran)
                    @php
                    $jadwal = $pendaftaran->jadwalPeriksa;
                    $sudahDiperiksa = $pendaftaran->periksas->isNotEmpty();
                    @endphp
                    <tr>
                        <td>{{ $pendaftaran->tanggal_jadwal ? \Carbon\Carbon::parse($pendaftaran->tanggal_jadwal)->format('d/m/Y') : 'Belum ditentukan' }}</td>
                        <td>{{ $jadwal?->dokter?->poli?->nama_poli ?? '-' }}</td>
                        <td>{{ $jadwal?->dokter?->nama ?? '-' }}</td>
                        <td>{{ $jadwal ? $jadwal->hari . ' ' . substr($jadwal->jam_mulai, 0, 5) . '–' . substr($jadwal->jam_selesai, 0, 5) : '-' }}</td>
                        <td class="font-semibold">{{ $pendaftaran->no_antrian }}</td>
                        <td>
                            <span class="badge {{ $sudahDiperiksa ? 'badge-success' : 'badge-warning' }}">
                                {{ $sudahDiperiksa ? 'Sudah diperiksa' : 'Menunggu pemeriksaan' }}
                            </span>
                        </td>
                        <td class="text-right">
                            @if($sudahDiperiksa)
                            <a href="{{ route('pasien.riwayat-pendaftaran.show', $pendaftaran->id) }}"
                                class="btn btn-sm border-none bg-[#2d4499] text-white hover:bg-[#1e2d6b]">
                                Detail
                            </a>
                            @else
                            <span class="text-sm text-slate-400">Belum tersedia</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-400">
                            Belum ada riwayat pendaftaran poli.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>
