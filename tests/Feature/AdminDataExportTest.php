<?php

namespace Tests\Feature;

use App\Models\Obat;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDataExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_export_all_required_datasets_as_excel_and_pdf(): void
    {
        $admin = User::create([
            'nama' => 'Admin',
            'email' => 'admin-export@example.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
        $poli = Poli::create(['nama_poli' => 'Umum', 'keterangan' => 'Pemeriksaan umum']);
        User::create([
            'nama' => 'Dokter Export',
            'email' => 'dokter-export@example.test',
            'password' => Hash::make('password'),
            'role' => 'dokter',
            'id_poli' => $poli->id,
        ]);
        User::create([
            'nama' => 'Pasien Export',
            'email' => 'pasien-export@example.test',
            'password' => Hash::make('password'),
            'role' => 'pasien',
            'no_rm' => '202612-001',
        ]);
        Obat::create([
            'nama_obat' => 'Obat Export',
            'kemasan' => 'strip',
            'harga' => 5000,
            'stok' => 7,
        ]);

        $this->actingAs($admin);

        foreach (['dokter', 'pasien', 'obat'] as $dataset) {
            $this->get(route('admin.exports.excel', $dataset))
                ->assertDownload("{$dataset}.xlsx");

            $this->get(route('admin.exports.pdf', $dataset))
                ->assertDownload("{$dataset}.pdf");
        }
    }

    public function test_non_admin_cannot_export_admin_data(): void
    {
        $pasien = User::create([
            'nama' => 'Pasien',
            'email' => 'pasien-export-role@example.test',
            'password' => Hash::make('password'),
            'role' => 'pasien',
        ]);

        $this->actingAs($pasien)
            ->get(route('admin.exports.excel', 'pasien'))
            ->assertForbidden();
    }
}
