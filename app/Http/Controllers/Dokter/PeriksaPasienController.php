<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PeriksaPasienController extends Controller
{
    public function index()
    {
        $dokterId = Auth::id();

        $daftarPasien = DaftarPoli::with(['pasien', 'jadwalPeriksa', 'periksas'])
            ->whereHas('jadwalPeriksa', function ($query) use ($dokterId) {
                $query->where('id_dokter', $dokterId);
            })
            ->orderBy('no_antrian')
            ->get();

        return view('dokter.periksa-pasien.index', compact('daftarPasien'));
    }

    public function create($id)
    {
        $obats = Obat::where('stok', '>', 0)->orderBy('nama_obat')->get();
        return view('dokter.periksa-pasien.create', compact('obats', 'id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_daftar_poli' => ['required', 'integer', 'exists:daftar_poli,id'],
            'obat_json' => ['required', 'string'],
            'catatan' => 'nullable|string',
            'biaya_periksa' => ['required', 'integer', 'min:0'],
        ]);

        $obatIds = json_decode($request->obat_json, true);

        if (!is_array($obatIds) || count($obatIds) < 1) {
            throw ValidationException::withMessages([
                'obat_json' => 'Pilih minimal satu obat.',
            ]);
        }

        $obatIds = array_values(array_unique(array_map('intval', $obatIds)));

        return DB::transaction(function () use ($request, $obatIds) {
            $daftarPoli = DaftarPoli::whereKey($request->id_daftar_poli)
                ->whereHas('jadwalPeriksa', function ($query) {
                    $query->where('id_dokter', Auth::id());
                })
                ->lockForUpdate()
                ->first();

            if (!$daftarPoli) {
                throw ValidationException::withMessages([
                    'id_daftar_poli' => 'Pasien tidak ditemukan atau tidak berada dalam jadwal Anda.',
                ]);
            }

            $obats = Obat::whereIn('id', $obatIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($obatIds as $idObat) {
                if (!$obats->has($idObat)) {
                    throw ValidationException::withMessages([
                        'obat_json' => 'Obat yang dipilih tidak tersedia.',
                    ]);
                }
            }

            foreach ($obats as $obat) {
                if ($obat->stok < 1) {
                    throw ValidationException::withMessages([
                        'obat_json' => "Stok obat {$obat->nama_obat} sudah habis.",
                    ]);
                }
            }

            $periksa = Periksa::create([
                'id_daftar_poli' => $daftarPoli->id,
                'tgl_periksa' => now(),
                'catatan' => $request->catatan,
                'biaya_periksa' => $request->biaya_periksa + 150000,
            ]);

            foreach ($obatIds as $idObat) {
                DetailPeriksa::create([
                    'id_periksa' => $periksa->id,
                    'id_obat' => $idObat,
                ]);

                $obats[$idObat]->decrement('stok');
            }

            return redirect()
                ->route('periksa-pasien.index')
                ->with('success', 'Data periksa berhasil disimpan dan stok obat diperbarui.');
        });
    }
}