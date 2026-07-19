<?php

namespace App\Http\Controllers\Orangtua;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Tryout;
use App\Models\StudentResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class OrangTuaController extends Controller
{
    /**
     * DASHBOARD: Menampilkan ringkasan statistik & 5 riwayat terakhir
     */
    public function index()
    {
        $child = auth()->user()->student;
        if (!$child) {
            return view('ortu.dashboard', [
                'child' => (object)[
                    'name' => 'Belum Terhubung',
                    'username' => '-',
                    'overall_comment' => null,
                ],
                'finishedCount' => 0,
                'maxScore' => 0,
                'avgScore' => 0,
                'rank' => '-',
                'totalStudents' => User::where('role', 'siswa')->count(),
                'history' => collect(),
                'chartLabels' => [],
                'chartScores' => []
            ]);
        }

        $childId = $child->id;

        // 1. Data Ringkasan Statistik Gabungan
        $stats = StudentResult::where('user_id', $childId)
            ->selectRaw('COUNT(*) as finished_count, MAX(score) as max_score, AVG(score) as avg_score')
            ->first();

        $finishedCount = $stats->finished_count ?? 0;
        $maxScore = $stats->max_score ?? 0;
        $rawAvgScore = $stats->avg_score;
        $avgScore = number_format($rawAvgScore ?? 0, 1);

        // 2. Data Riwayat Singkat (Limit 5 untuk Dashboard)
        $history = StudentResult::with('tryout')
            ->where('user_id', $childId)
            ->latest()
            ->take(5)
            ->get();

        // 3. Logika Peringkat & Total Siswa (Optimal)
        if ($finishedCount > 0 && $rawAvgScore !== null) {
            $higherStudentsCount = StudentResult::select('user_id')
                ->groupBy('user_id')
                ->havingRaw('AVG(score) > ?', [$rawAvgScore])
                ->get()
                ->count();
            $rank = $higherStudentsCount + 1;
        } else {
            $rank = '-';
        }
        $totalStudents = User::where('role', 'siswa')->count();

        // 4. Data Grafik Tren
        $allHistory = StudentResult::with('tryout')
            ->where('user_id', $childId)
            ->get()
            ->sortBy(fn($res) => $res->tryout->schedule);

        $chartLabels = $allHistory->map(fn($h) => $h->tryout->title)->toArray();
        $chartScores = $allHistory->map(fn($h) => $h->score)->toArray();

        return view('ortu.dashboard', compact(
            'child', 'finishedCount', 'maxScore', 'avgScore', 
            'rank', 'totalStudents', 'history', 'chartLabels', 'chartScores'
        ));
    }

    /**
     * LAPORAN HASIL: Menampilkan filter, grafik lengkap, dan tabel riwayat
     */
    public function laporanIndex(Request $request)
    {
        $child = auth()->user()->student;
        if (!$child) {
            return view('ortu.laporan.index', [
                'child' => (object)[
                    'id' => 0,
                    'name' => 'Belum Terhubung',
                    'overall_comment' => null,
                ],
                'history' => collect(),
                'chartLabels' => [],
                'chartScores' => [],
                'subjectFilter' => 'Semua',
                'maxScore' => 0,
                'avgScore' => 0,
            ]);
        }

        $subjectFilter = $request->input('subject', 'Semua');

        // 1. Query Riwayat (Bisa difilter)
        $query = StudentResult::with('tryout')->where('user_id', $child->id);
        if ($subjectFilter !== 'Semua') {
            $query->whereHas('tryout', function($q) use ($subjectFilter) {
                $q->where('subject', $subjectFilter);
            });
        }
        $history = $query->get()->sortBy(fn($res) => $res->tryout->schedule);

        // 2. Data Statistik Gabungan
        $stats = StudentResult::where('user_id', $child->id)
            ->selectRaw('MAX(score) as max_score, AVG(score) as avg_score')
            ->first();

        $maxScore = $stats->max_score ?? 0;
        $avgScore = number_format($stats->avg_score ?? 0, 1);

        // 3. Data Grafik
        $chartLabels = $history->map(fn($h) => $h->tryout->title)->toArray();
        $chartScores = $history->map(fn($h) => $h->score)->toArray();

        return view('ortu.laporan.index', compact(
            'child', 'history', 'chartLabels', 'chartScores', 
            'subjectFilter', 'maxScore', 'avgScore'
        ));
    }

    /**
     * LIHAT PEMBAHASAN ANAK
     */
    public function result($id)
    {
        $child = auth()->user()->student;
        if (!$child) return redirect()->route('orang_tua.dashboard')->with('error', 'Data anak tidak ditemukan.');

        $tryout = Tryout::with('questions')->findOrFail($id);
        
        // Proteksi waktu yang sama dengan siswa
        $endTime = Carbon::parse($tryout->schedule)->addMinutes($tryout->duration);
        if (now()->lessThan($endTime)) {
            return redirect()->route('orang_tua.dashboard')->with('error', 'Pembahasan belum bisa diakses.');
        }

        $result = StudentResult::where('user_id', $child->id)->where('tryout_id', $id)->firstOrFail();
        $answersData = json_decode($result->answers_data, true) ?? [];

        return view('siswa.tryout.result', compact('tryout', 'result', 'answersData'));
    }

    /**
     * UNDUH PDF HASIL ANAK
     */
    public function downloadResult($id)
    {
        $child = auth()->user()->student;
        if (!$child) return redirect()->route('orang_tua.dashboard')->with('error', 'Data anak tidak ditemukan.');

        $tryout = Tryout::with('questions')->findOrFail($id);
        $result = StudentResult::where('user_id', $child->id)->where('tryout_id', $id)->firstOrFail();
        $answersData = json_decode($result->answers_data, true) ?? [];

        $data = [
            'tryout' => $tryout,
            'result' => $result,
            'answersData' => $answersData,
            'user' => $child, // Mengirim data anak ke PDF
            'date' => Carbon::parse($result->updated_at)->translatedFormat('d F Y, H:i')
        ];

        $pdf = Pdf::loadView('siswa.tryout.pdf-result', $data);
        $fileName = 'Hasil_Anak_' . $child->name . '_' . str_replace(' ', '_', $tryout->title) . '.pdf';
        
        return $pdf->download($fileName);
    }
}