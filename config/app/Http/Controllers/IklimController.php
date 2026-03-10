<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Iklim;
use Illuminate\Support\Facades\DB;

class IklimController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil input filter dari user
        $kabupaten = $request->kabupaten ?? 'Semua Wilayah';
        $kabupaten2 = $request->kabupaten2 ?? 'None';
        $tahun = $request->tahun ?? '2023';
        $parameter = $request->parameter ?? 'curah_hujan'; // Tab aktif di frontend

        // 2. Ambil data unik untuk dropdown filter
        $daftarKabupaten = Iklim::select('kabupaten')->distinct()->orderBy('kabupaten')->get();
        $daftarTahun = Iklim::selectRaw('YEAR(tanggal) as tahun')->distinct()->orderBy('tahun', 'desc')->get();

        // 3. Query Data Bulanan - SEMUA 3 PARAMETER sekaligus (Kabupaten Utama)
        $query = Iklim::selectRaw("MONTH(tanggal) as bulan, SUM(curah_hujan) as curah_hujan, AVG(suhu) as suhu, AVG(kelembapan) as kelembapan")
            ->whereYear('tanggal', $tahun);
        if ($kabupaten !== 'Semua Wilayah') {
            $query->where('kabupaten', $kabupaten);
        }
        $dataRaw = $query->groupBy('bulan')->orderBy('bulan')->get();

        // 4. Query Data Pembanding - SEMUA 3 PARAMETER (Kabupaten Kedua)
        $dataPembanding = collect();
        if ($kabupaten2 !== 'None') {
            $queryCompare = Iklim::selectRaw("MONTH(tanggal) as bulan, SUM(curah_hujan) as curah_hujan, AVG(suhu) as suhu, AVG(kelembapan) as kelembapan")
                ->whereYear('tanggal', $tahun);
            if ($kabupaten2 !== 'Semua Wilayah') {
                $queryCompare->where('kabupaten', $kabupaten2);
            }
            $dataPembanding = $queryCompare->groupBy('bulan')->orderBy('bulan')->get();
        }

        // 5. Query Baseline Normal (2015-2025) - SEMUA 3 PARAMETER
        // SUM curah_hujan per bulan per tahun → lalu AVG antar tahun
        // AVG suhu & kelembapan per bulan per tahun → lalu AVG antar tahun
        $subQuery = Iklim::selectRaw("YEAR(tanggal) as thn, MONTH(tanggal) as bln, SUM(curah_hujan) as total_hujan, AVG(suhu) as avg_suhu, AVG(kelembapan) as avg_kelembapan")
            ->whereBetween(DB::raw('YEAR(tanggal)'), [2015, 2025]);
        if ($kabupaten !== 'Semua Wilayah') {
            $subQuery->where('kabupaten', $kabupaten);
        }
        $dataNormal = DB::table(DB::raw("({$subQuery->groupBy('thn', 'bln')->toSql()}) as sub"))
            ->mergeBindings($subQuery->getQuery())
            ->selectRaw("bln as bulan, AVG(total_hujan) as normal_hujan, AVG(avg_suhu) as normal_suhu, AVG(avg_kelembapan) as normal_kelembapan")
            ->groupBy('bln')
            ->orderBy('bln')
            ->get();

        // 6. Logika Lokasi Peta - Utama
        if ($kabupaten === 'Semua Wilayah') {
            $lokasiTerpilih = (object)['lat' => 2.1154, 'lng' => 99.5451];
        } else {
            $lokasiTerpilih = Iklim::where('kabupaten', $kabupaten)->whereNotNull('lat')->first()
                              ?? (object)['lat' => 2.1154, 'lng' => 99.5451];
        }

        // 7. Logika Lokasi Peta - Pembanding
        $lokasiPembanding = null;
        if ($kabupaten2 !== 'None') {
            if ($kabupaten2 === 'Semua Wilayah') {
                $lokasiPembanding = (object)['lat' => 2.1154, 'lng' => 99.5451];
            } else {
                $lokasiPembanding = Iklim::where('kabupaten', $kabupaten2)->whereNotNull('lat')->first();
            }
        }

        // 8. Kirim semua data ke view
        return view('dashboard', compact(
            'dataRaw',
            'dataPembanding',
            'dataNormal',
            'daftarKabupaten',
            'daftarTahun',
            'kabupaten',
            'kabupaten2',
            'tahun',
            'parameter',
            'lokasiTerpilih',
            'lokasiPembanding'
        ));
    }
}
