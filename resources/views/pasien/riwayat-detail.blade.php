<x-layouts.app title="Detail Riwayat Pendaftaran">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('pasien.riwayat') }}"
            class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 transition">
            <i class="fas fa-arrow-left text-sm"></i>
        </a>
        <h2 class="text-2xl font-bold text-slate-800">Detail Pemeriksaan</h2>
    </div>

    <div class="flex flex-col gap-5">
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="font-bold text-slate-800">Informasi Pendaftaran</h3>
            </div>
            <div class="px-6 py-5 grid gap-3 text-sm">
                <div><span class="inline-block w-36 text-slate-500">Nama Poli</span><strong>{{ $pendaftaran->jadwalPeriksa->dokter->poli->nama_poli ?? '-' }}</strong></div>
                <div><span class="inline-block w-36 text-slate-500">Nama Dokter</span><strong>{{ $pendaftaran->jadwalPeriksa->dokter->nama }}</strong></div>
                <div><span class="inline-block w-36 text-slate-500">Jadwal</span><strong>{{ $pendaftaran->jadwalPeriksa->hari }}, {{ \Carbon\Carbon::parse($pendaftaran->jadwalPeriksa->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($pendaftaran->jadwalPeriksa->jam_selesai)->format('H:i') }}</strong></div>
                <div><span class="inline-block w-36 text-slate-500">Nomor Antrian</span><strong>{{ $pendaftaran->no_antrian }}</strong></div>
                <div><span class="inline-block w-36 text-slate-500">Tanggal Periksa</span><strong>{{ \Carbon\Carbon::parse($periksa->tgl_periksa)->format('d/m/Y H:i') }}</strong></div>
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="font-bold text-slate-800">Catatan Dokter</h3>
            </div>
            <div class="px-6 py-5 text-sm text-slate-600">
                {{ $periksa->catatan ?: 'Tidak ada catatan' }}
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="font-bold text-slate-800">Daftar Obat</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead class="bg-slate-100 text-slate-500 text-xs">
                        <tr><th class="px-6 py-4">Nama Obat</th><th class="px-6 py-4">Harga</th></tr>
                    </thead>
                    <tbody>
                        @forelse($periksa->detailPeriksas as $detail)
                            <tr>
                                <td class="px-6 py-4 font-semibold">{{ $detail->obat->nama_obat }}</td>
                                <td class="px-6 py-4">Rp {{ number_format($detail->obat->harga, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="px-6 py-5 text-slate-400">Tidak ada obat yang diresepkan</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="px-6 py-5 flex items-center justify-between">
                <span class="font-bold text-slate-700">Total Biaya</span>
                <span class="text-2xl font-bold text-[#2d4499]">Rp {{ number_format($periksa->biaya_periksa, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</x-layouts.app>
