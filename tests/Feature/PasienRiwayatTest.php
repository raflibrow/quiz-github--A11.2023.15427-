<?php

namespace Tests\Feature;

use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Periksa;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasienRiwayatTest extends TestCase
{
    use RefreshDatabase;

    public function test_pasien_can_see_only_own_registration_history(): void
    {
        $poli = Poli::create(['nama_poli' => 'Umum', 'keterangan' => 'Pemeriksaan umum']);
        $dokter = User::create([
            'nama' => 'Dokter Umum',
            'email' => 'dokter-riwayat@example.test',
            'password' => Hash::make('password'),
            'role' => 'dokter',
            'id_poli' => $poli->id,
        ]);
        $pasien = User::create([
            'nama' => 'Pasien Aktif',
            'email' => 'pasien-riwayat@example.test',
            'password' => Hash::make('password'),
            'role' => 'pasien',
        ]);
        $pasienLain = User::create([
            'nama' => 'Pasien Lain',
            'email' => 'pasien-lain-riwayat@example.test',
            'password' => Hash::make('password'),
            'role' => 'pasien',
        ]);
        $jadwal = JadwalPeriksa::create([
            'id_dokter' => $dokter->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '12:00',
            'status' => 'Aktif',
        ]);
        DaftarPoli::create([
            'id_pasien' => $pasien->id,
            'id_jadwal' => $jadwal->id,
            'keluhan' => 'Demam',
            'no_antrian' => 1,
        ]);
        DaftarPoli::create([
            'id_pasien' => $pasienLain->id,
            'id_jadwal' => $jadwal->id,
            'keluhan' => 'Batuk',
            'no_antrian' => 2,
        ]);

        $response = $this->actingAs($pasien)->get(route('pasien.riwayat'));

        $response->assertOk();
        $response->assertSee('Dokter Umum');
        $response->assertSee('Menunggu');
        $response->assertDontSee('Batuk');
    }

    public function test_pasien_can_open_detail_after_examined(): void
    {
        $poli = Poli::create(['nama_poli' => 'Gigi', 'keterangan' => 'Pemeriksaan gigi']);
        $dokter = User::create([
            'nama' => 'Dokter Gigi',
            'email' => 'dokter-gigi-riwayat@example.test',
            'password' => Hash::make('password'),
            'role' => 'dokter',
            'id_poli' => $poli->id,
        ]);
        $pasien = User::create([
            'nama' => 'Pasien Gigi',
            'email' => 'pasien-gigi-riwayat@example.test',
            'password' => Hash::make('password'),
            'role' => 'pasien',
        ]);
        $jadwal = JadwalPeriksa::create([
            'id_dokter' => $dokter->id,
            'hari' => 'Rabu',
            'jam_mulai' => '09:00',
            'jam_selesai' => '13:00',
            'status' => 'Aktif',
        ]);
        $daftar = DaftarPoli::create([
            'id_pasien' => $pasien->id,
            'id_jadwal' => $jadwal->id,
            'keluhan' => 'Sakit gigi',
            'no_antrian' => 1,
        ]);
        Periksa::create([
            'id_daftar_poli' => $daftar->id,
            'tgl_periksa' => now(),
            'catatan' => 'Minum obat sesuai resep',
            'biaya_periksa' => 160000,
        ]);

        $response = $this->actingAs($pasien)->get(route('pasien.riwayat.detail', $daftar->id));

        $response->assertOk();
        $response->assertSee('Detail Pemeriksaan');
        $response->assertSee('Minum obat sesuai resep');
        $response->assertSee('Rp 160.000');
    }

    public function test_waiting_registration_detail_is_not_available(): void
    {
        $poli = Poli::create(['nama_poli' => 'Anak', 'keterangan' => 'Pemeriksaan anak']);
        $dokter = User::create([
            'nama' => 'Dokter Anak',
            'email' => 'dokter-anak-riwayat@example.test',
            'password' => Hash::make('password'),
            'role' => 'dokter',
            'id_poli' => $poli->id,
        ]);
        $pasien = User::create([
            'nama' => 'Pasien Anak',
            'email' => 'pasien-anak-riwayat@example.test',
            'password' => Hash::make('password'),
            'role' => 'pasien',
        ]);
        $jadwal = JadwalPeriksa::create([
            'id_dokter' => $dokter->id,
            'hari' => 'Kamis',
            'jam_mulai' => '10:00',
            'jam_selesai' => '14:00',
            'status' => 'Aktif',
        ]);
        $daftar = DaftarPoli::create([
            'id_pasien' => $pasien->id,
            'id_jadwal' => $jadwal->id,
            'keluhan' => 'Batuk',
            'no_antrian' => 1,
        ]);

        $this->actingAs($pasien)
            ->get(route('pasien.riwayat.detail', $daftar->id))
            ->assertNotFound();
    }
}
