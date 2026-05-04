<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use App\Models\Keluhan;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ❌ LOGIN CHECK DIHAPUS TOTAL (dashboard jadi public)

        // TOTAL DATA
        $totalPeserta = Peserta::count();
        $totalKeluhan = Keluhan::count();

        // STATUS KELUHAN
        $statusCount = Keluhan::select(
                'status_keluhan',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('status_keluhan')
            ->pluck('total', 'status_keluhan');

        $menunggu = $statusCount[0] ?? 0;
        $diproses = $statusCount[1] ?? 0;
        $selesai  = $statusCount[2] ?? 0;

        // DATA TERBARU
        $keluhanTerbaru = Keluhan::with('peserta')
            ->latest('created_at')
            ->take(5)
            ->get();

        // CHART STATUS
        $dataChart = [
            'menunggu' => $menunggu,
            'diproses' => $diproses,
            'selesai'  => $selesai,
        ];

        // CHART PER BULAN
        $keluhanPerBulan = Keluhan::select(
                DB::raw('MONTH(created_at) as bulan'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('created_at', date('Y'))
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->pluck('total', 'bulan');

        $chartBulanLabel = [];
        $chartBulanData  = [];

        for ($i = 1; $i <= 12; $i++) {
            $chartBulanLabel[] = date('M', mktime(0, 0, 0, $i, 1));
            $chartBulanData[]  = $keluhanPerBulan[$i] ?? 0;
        }

        // INSIGHT BULAN TERBANYAK
        $bulanTerbanyak = Keluhan::select(
                DB::raw('MONTH(created_at) as bulan'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('bulan')
            ->orderByDesc('total')
            ->first();

        $namaBulan = [
            1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
            5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
            9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
        ];

        $insightBulan = ($bulanTerbanyak && isset($namaBulan[$bulanTerbanyak->bulan]))
            ? $namaBulan[$bulanTerbanyak->bulan] . ' (' . $bulanTerbanyak->total . ')'
            : 'Tidak ada data';

        // INSIGHT STATUS DOMINAN
        $statusDominan = Keluhan::select(
                'status_keluhan',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('status_keluhan')
            ->orderByDesc('total')
            ->first();

        $statusLabel = match($statusDominan->status_keluhan ?? null) {
            0 => 'Menunggu',
            1 => 'Diproses',
            2 => 'Selesai',
            default => '-'
        };

        $insightStatus = $statusDominan
            ? $statusLabel . ' (' . $statusDominan->total . ')'
            : 'Tidak ada data';

        // ✅ RETURN NORMAL (tanpa auth, tanpa session, tanpa middleware)
        return view('home.dashboard', compact(
            'totalPeserta',
            'totalKeluhan',
            'menunggu',
            'diproses',
            'selesai',
            'keluhanTerbaru',
            'dataChart',
            'chartBulanLabel',
            'chartBulanData',
            'insightBulan',
            'insightStatus'
        ));
    }
}