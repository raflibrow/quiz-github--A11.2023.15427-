<?php

namespace App\Http\Controllers\Admin;

use App\Exports\AdminDataExport;
use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;

class DataExportController extends Controller
{
    public function excel(string $dataset)
    {
        [$title, $headers, $rows] = $this->exportData($dataset);

        return Excel::download(
            new AdminDataExport($headers, $rows),
            str($dataset)->slug() . '.xlsx'
        );
    }

    public function pdf(string $dataset): Response
    {
        [$title, $headers, $rows] = $this->exportData($dataset);

        return Pdf::loadView('admin.exports.pdf', compact('title', 'headers', 'rows'))
            ->setPaper('a4', 'landscape')
            ->download(str($dataset)->slug() . '.pdf');
    }

    private function exportData(string $dataset): array
    {
        return match ($dataset) {
            'dokter' => [
                'Data Dokter',
                ['Nama Dokter', 'Email', 'No. KTP', 'No. HP', 'Alamat', 'Poli'],
                User::where('role', 'dokter')->with('poli')->orderBy('nama')->get()
                    ->map(fn (User $dokter) => [
                        $dokter->nama,
                        $dokter->email,
                        $dokter->no_ktp,
                        $dokter->no_hp,
                        $dokter->alamat,
                        $dokter->poli?->nama_poli,
                    ])->all(),
            ],
            'pasien' => [
                'Data Pasien',
                ['Nama Pasien', 'No. Rekam Medis', 'Email', 'No. KTP', 'No. HP', 'Alamat'],
                User::where('role', 'pasien')->orderBy('nama')->get()
                    ->map(fn (User $pasien) => [
                        $pasien->nama,
                        $pasien->no_rm,
                        $pasien->email,
                        $pasien->no_ktp,
                        $pasien->no_hp,
                        $pasien->alamat,
                    ])->all(),
            ],
            'obat' => [
                'Data Obat',
                ['Nama Obat', 'Kemasan', 'Harga (Rp)', 'Stok'],
                Obat::orderBy('nama_obat')->get()
                    ->map(fn (Obat $obat) => [
                        $obat->nama_obat,
                        $obat->kemasan,
                        $obat->harga,
                        $obat->stok,
                    ])->all(),
            ],
            default => abort(404),
        };
    }
}
