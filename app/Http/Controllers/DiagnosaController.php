<?php

namespace App\Http\Controllers;

use App\Models\FiturKasusCbr;
use App\Models\Gejala;
use App\Models\GejalaKasusCf;
use App\Models\HasilDiagnosisCbr;
use App\Models\HasilDiagnosisCf;
use App\Models\KasusCbr;
use App\Models\KasusCf;
use App\Services\DiagnosaEngine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DiagnosaController extends Controller
{
    /** Jumlah gejala minimum yang wajib dipilih untuk diagnosis. */
    private const MIN_GEJALA = 2;

    /** Jumlah gejala maksimum yang boleh dipilih untuk diagnosis. */
    private const MAX_GEJALA = 4;

    /* ================= FORM GABUNGAN ================= */
    public function form()
    {
        $gejala = Gejala::orderBy('kode_gejala')->get();

        return view('diagnosa.index', compact('gejala'));
    }

    public function clearSession(Request $request)
    {
        $request->session()->forget(['hasil_cbr', 'hasil_cf']);

        return redirect()
            ->route('diagnosa.form')
            ->with('success', 'Riwayat hasil diagnosa sesi berhasil dibersihkan.');
    }

    /* ================= PROSES GABUNGAN (CBR + CF) ================= */
    public function proses(Request $request)
    {
        $request->validate([
            'gejala'   => 'required|array',
            'gejala.*' => 'exists:gejala,id',
        ]);

        // Diagnosis minimal 2 gejala (akurasi kurang baik) dan maksimal 4 gejala.
        $jumlahGejala = count($request->gejala);

        if ($jumlahGejala < self::MIN_GEJALA || $jumlahGejala > self::MAX_GEJALA) {
            return redirect()
                ->route('diagnosa.form')
                ->withInput()
                ->with(
                    'error',
                    'Diagnosa membutuhkan minimal ' . self::MIN_GEJALA . ' dan maksimal '
                    . self::MAX_GEJALA . ' gejala. Anda memilih ' . $jumlahGejala . ' gejala.'
                    . ' Catatan: akurasi hasil kurang baik jika hanya memilih 2 gejala.'
                );
        }

        try {
            return DB::transaction(function () use ($request) {
                // ---------- PROSES CBR ----------
                $kasusCbr = KasusCbr::create([
                    'user_id'       => auth()->id() ?? 1,
                    'tanggal'       => now(),
                    'status_retain' => 'baru',
                ]);

                foreach ($request->gejala as $gejalaId) {
                    FiturKasusCbr::create([
                        'kasus_cbr_id' => $kasusCbr->id,
                        'gejala_id'    => $gejalaId,
                        'nilai'        => 1,
                    ]);
                }

                $hasilCbr = $this->hitungCbr($kasusCbr);
                if ($hasilCbr) {
                    $hasilCbr->load(['kasus.fitur.gejala', 'penyakit']);
                }

                // ---------- PROSES CF ----------
                $kasusCf = KasusCf::create([
                    'user_id' => auth()->id() ?? 1,
                    'tanggal' => now(),
                ]);

                foreach ($request->gejala as $gejalaId) {
                    GejalaKasusCf::create([
                        'kasus_cf_id'   => $kasusCf->id,
                        'gejala_id'     => $gejalaId,
                        // Nilai keyakinan user di-default-kan 1.0 (Sangat Yakin)
                        'nilai_cf_user' => DiagnosaEngine::NILAI_CF_USER,
                    ]);
                }

                $hasilCf = $this->hitungCf($kasusCf->id);
                if ($hasilCf) {
                    $hasilCf->load(['penyakit', 'kasus.gejala.gejala']);
                }

                if (!$hasilCbr && !$hasilCf) {
                    throw new \RuntimeException('NO_MATCH');
                }

                return redirect()
                    ->route('diagnosa.form')
                    ->with('hasil_cbr', $hasilCbr)
                    ->with('hasil_cf', $hasilCf);
            });
        } catch (\RuntimeException $e) {
            if ($e->getMessage() === 'NO_MATCH') {
                return redirect()
                    ->route('diagnosa.form')
                    ->with('error', 'Tidak ada penyakit yang cocok dengan gejala yang dipilih. Silakan pilih gejala lain atau tambahkan gejala.');
            }
            throw $e;
        }
    }

    /* ================= RIWAYAT GABUNGAN (BASIS KASUS CBR + HASIL CF) ================= */
    public function riwayat(Request $request)
    {
        $metode = $request->get('metode'); // CBR | CF | null
        $search = $request->get('search');
        $perPage = (int) $request->get('perPage', 10);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10;

        $rows = collect();

        // Data CBR
        if (!$metode || $metode === 'CBR') {
            $kasusCbr = KasusCbr::with(['fitur.gejala', 'hasil.penyakit'])->get();
            foreach ($kasusCbr as $k) {
                $rows->push([
                    'metode'        => 'CBR',
                    'id'            => $k->id,
                    'tanggal'       => $k->tanggal,
                    'jumlah_gejala' => $k->fitur->count(),
                    'gejala'        => $k->fitur->map(fn ($f) => $f->gejala->nama_gejala ?? '-')->all(),
                    'penyakit'      => optional($k->hasil)->penyakit->nama_penyakit ?? null,
                    'nilai'         => optional($k->hasil)->similarity_final,
                    'status'        => $k->status_retain,
                ]);
            }
        }

        // Data CF
        if (!$metode || $metode === 'CF') {
            $hasilCf = HasilDiagnosisCf::with(['penyakit', 'kasus.gejala.gejala'])->get();
            foreach ($hasilCf as $h) {
                $rows->push([
                    'metode'        => 'CF',
                    'id'            => $h->kasus_cf_id,
                    'tanggal'       => optional($h->kasus)->tanggal,
                    'jumlah_gejala' => optional($h->kasus)->gejala ? $h->kasus->gejala->count() : 0,
                    'gejala'        => optional($h->kasus)->gejala
                        ? $h->kasus->gejala->map(fn ($g) => $g->gejala->nama_gejala ?? '-')->all()
                        : [],
                    'penyakit'      => optional($h->penyakit)->nama_penyakit,
                    'nilai'         => $h->cf_final,
                    'status'        => '-',
                ]);
            }
        }

        // Filter pencarian (penyakit / id)
        if ($search) {
            $rows = $rows->filter(function ($r) use ($search) {
                return str_contains(strtolower((string) $r['penyakit']), strtolower($search))
                    || str_contains((string) $r['id'], $search);
            });
        }

        // Urutkan tanggal terbaru
        $rows = $rows->sortByDesc('tanggal')->values();

        // Pagination manual
        $page = $request->get('page', 1);
        $riwayat = new \Illuminate\Pagination\LengthAwarePaginator(
            $rows->forPage($page, $perPage),
            $rows->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('riwayat.index', compact('riwayat', 'metode'));
    }

    /* ================= HITUNG CBR ================= */
    private function hitungCbr($kasus): ?HasilDiagnosisCbr
    {
        $gejalaBaru = FiturKasusCbr::where('kasus_cbr_id', $kasus->id)->pluck('gejala_id')->toArray();

        $hasil = app(DiagnosaEngine::class)->cbr($gejalaBaru);

        if (! $hasil) {
            return null;
        }

        return HasilDiagnosisCbr::create(array_merge($hasil, [
            'kasus_cbr_id' => $kasus->id,
        ]));
    }

    /* ================= HITUNG CF ================= */
    private function hitungCf($kasusId): ?HasilDiagnosisCf
    {
        $gejalaUser = GejalaKasusCf::where('kasus_cf_id', $kasusId)->get();

        $hasil = app(DiagnosaEngine::class)->cf($gejalaUser->pluck('gejala_id')->all());

        if (! $hasil) {
            return null;
        }

        return HasilDiagnosisCf::create(array_merge($hasil, [
            'kasus_cf_id' => $kasusId,
        ]));
    }
}
