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
        if (!$child) return redirect()->back()->with('error', 'Data anak tidak ditemukan.');

        $childId = $child->id;

        // 1. Data Ringkasan Statistik
        $finishedCount = StudentResult::where('user_id', $childId)->count();
        $maxScore = StudentResult::where('user_id', $childId)->max('score') ?? 0;
        $avgScore = number_format(StudentResult::where('user_id', $childId)->avg('score') ?? 0, 1);

        // 2. Data Riwayat Singkat (Limit 5 untuk Dashboard)
        $history = StudentResult::with('tryout')
            ->where('user_id', $childId)
            ->latest()
            ->take(5)
            ->get();

        // 3. Logika Peringkat & Total Siswa
        $rankings = StudentResult::select('user_id')
            ->selectRaw('AVG(score) as average_score')
            ->groupBy('user_id')
            ->orderByDesc('average_score')
            ->get();

        $rankIndex = $rankings->search(fn($item) => $item->user_id == $childId);
        $rank = ($rankIndex !== false) ? $rankIndex + 1 : '-';
        $totalStudents = User::where('role', 'siswa')->count();

        // 4. Data Grafik Tren (Dashboard juga biasanya butuh chartLabels)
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
        if (!$child) return abort(404);

        $subjectFilter = $request->input('subject', 'Semua');

        // 1. Query Riwayat (Bisa difilter)
        $query = StudentResult::with('tryout')->where('user_id', $child->id);
        if ($subjectFilter !== 'Semua') {
            $query->whereHas('tryout', function($q) use ($subjectFilter) {
                $q->where('subject', $subjectFilter);
            });
        }
        $history = $query->get()->sortBy(fn($res) => $res->tryout->schedule);

        // 2. Data Statistik (Wajib dihitung lagi agar tidak undefined)
        $maxScore = StudentResult::where('user_id', $child->id)->max('score') ?? 0;
        $avgScore = number_format(StudentResult::where('user_id', $child->id)->avg('score') ?? 0, 1);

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
        $tryout = Tryout::with('questions.options')->findOrFail($id);
        
        // Proteksi waktu yang sama dengan siswa
        $endTime = Carbon::parse($tryout->schedule)->addMinutes($tryout->duration);
        if (now()->lessThan($endTime)) {
            return redirect()->route('ortu.dashboard')->with('error', 'Pembahasan belum bisa diakses.');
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
        $tryout = Tryout::with('questions.options')->findOrFail($id);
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