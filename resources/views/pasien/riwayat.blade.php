<x-layouts.app title="Riwayat Pendaftaran Poli">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Riwayat Pendaftaran Poli</h2>
    </div>

    <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Nama Poli</th>
                            <th class="px-6 py-4">Nama Dokter</th>
                            <th class="px-6 py-4">Jadwal</th>
                            <th class="px-6 py-4">Nomor Antrian</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayat as $pendaftaran)
                            @php
                                $dokter = $pendaftaran->jadwalPeriksa->dokter;
                                $sudahDiperiksa = $pendaftaran->periksas->isNotEmpty();
                            @endphp
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4 font-semibold text-slate-800">
                                    {{ $dokter->poli->nama_poli ?? '-' }}
                                </td>
                                <td class="px-6 py-4">{{ $dokter->nama }}</td>
                                <td class="px-6 py-4">
                                    {{ $pendaftaran->jadwalPeriksa->hari }},
                                    {{ \Carbon\Carbon::parse($pendaftaran->jadwalPeriksa->jam_mulai)->format('H:i') }}
                                    -
                                    {{ \Carbon\Carbon::parse($pendaftaran->jadwalPeriksa->jam_selesai)->format('H:i') }}
                                </td>
                                <td class="px-6 py-4">{{ $pendaftaran->no_antrian }}</td>
                                <td class="px-6 py-4">
                                    @if($sudahDiperiksa)
                                        <span class="badge badge-success badge-sm">Sudah diperiksa</span>
                                    @else
                                        <span class="badge badge-warning badge-sm">Menunggu</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if($sudahDiperiksa)
                                        <a href="{{ route('pasien.riwayat.detail', $pendaftaran->id) }}"
                                            class="btn btn-sm bg-blue-500 hover:bg-blue-600 text-white border-none rounded-lg px-4">
                                            <i class="fas fa-eye"></i>
                                            Detail
                                        </a>
                                    @else
                                        <span class="text-slate-400 text-sm">Belum tersedia</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-14 text-slate-400">
                                    Belum ada riwayat pendaftaran poli
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>
