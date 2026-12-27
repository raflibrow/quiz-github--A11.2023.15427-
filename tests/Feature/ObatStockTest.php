<?php

namespace Tests\Feature;

use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Obat;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ObatStockTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_obat_with_stock(): void
    {
        $admin = User::create([
            'nama' => 'Admin',
            'email' => 'admin-stock@example.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->post(route('obat.store'), [
            'nama_obat' => 'Paracetamol',
            'kemasan' => 'strip',
            'harga' => 5000,
            'stok' => 12,
        ]);

        $response->assertRedirect(route('obat.index'));
        $this->assertDatabaseHas('obat', [
            'nama_obat' => 'Paracetamol',
            'stok' => 12,
        ]);
    }

    public function test_examining_patient_reduces_obat_stock(): void
    {
        $poli = Poli::create(['nama_poli' => 'Umum', 'keterangan' => 'Pemeriksaan umum']);
        $dokter = User::create([
            'nama' => 'Dokter',
            'email' => 'dokter-stock@example.test',
            'password' => Hash::make('password'),
            'role' => 'dokter',
            'id_poli' => $poli->id,
        ]);
        $pasien = User::create([
            'nama' => 'Pasien',
            'email' => 'pasien-stock@example.test',
            'password' => Hash::make('password'),
            'role' => 'pasien',
        ]);
        $obat = Obat::create([
            'nama_obat' => 'Amoxicillin',
            'kemasan' => 'strip',
            'harga' => 8000,
            'stok' => 5,
        ]);
        $jadwal = JadwalPeriksa::create([
            'id_dokter' => $dokter->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '12:00',
            'status' => 'Aktif',
        ]);
        $daftar = DaftarPoli::create([
            'id_pasien' => $pasien->id,
            'id_jadwal' => $jadwal->id,
            'keluhan' => 'Demam',
            'no_antrian' => 1,
        ]);

        $response = $this->actingAs($dokter)->post(route('periksa-pasien.store'), [
            'id_daftar_poli' => $daftar->id,
            'obat_json' => json_encode([$obat->id]),
            'catatan' => 'Istirahat cukup',
            'biaya_periksa' => 8000,
        ]);

        $response->assertRedirect(route('periksa-pasien.index'));
        $this->assertDatabaseHas('obat', [
            'id' => $obat->id,
            'stok' => 4,
        ]);
        $this->assertDatabaseHas('detail_periksa', [
            'id_obat' => $obat->id,
        ]);
    }

    public function test_examining_patient_rejects_obat_with_empty_stock(): void
    {
        $poli = Poli::create(['nama_poli' => 'Umum', 'keterangan' => 'Pemeriksaan umum']);
        $dokter = User::create([
            'nama' => 'Dokter',
            'email' => 'dokter-empty-stock@example.test',
            'password' => Hash::make('password'),
            'role' => 'dokter',
            'id_poli' => $poli->id,
        ]);
        $pasien = User::create([
            'nama' => 'Pasien',
            'email' => 'pasien-empty-stock@example.test',
            'password' => Hash::make('password'),
            'role' => 'pasien',
        ]);
        $obat = Obat::create([
            'nama_obat' => 'Vitamin',
            'kemasan' => 'botol',
            'harga' => 3000,
            'stok' => 0,
        ]);
        $jadwal = JadwalPeriksa::create([
            'id_dokter' => $dokter->id,
            'hari' => 'Selasa',
            'jam_mulai' => '08:00',
            'jam_selesai' => '12:00',
            'status' => 'Aktif',
        ]);
        $daftar = DaftarPoli::create([
            'id_pasien' => $pasien->id,
            'id_jadwal' => $jadwal->id,
            'keluhan' => 'Lemas',
            'no_antrian' => 1,
        ]);

        $response = $this->from(route('periksa-pasien.create', $daftar->id))
            ->actingAs($dokter)
            ->post(route('periksa-pasien.store'), [
                'id_daftar_poli' => $daftar->id,
                'obat_json' => json_encode([$obat->id]),
                'catatan' => null,
                'biaya_periksa' => 3000,
            ]);

        $response->assertSessionHasErrors('obat_json');
        $this->assertDatabaseMissing('periksa', ['id_daftar_poli' => $daftar->id]);
    }
}
