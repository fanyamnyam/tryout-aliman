<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Tryout;
use App\Models\StudentResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class SiswaController extends Controller
{
    /**
     * DASHBOARD UTAMA SISWA (Statistik Ringkas)
     */
    public function index()
    {
        $userId = auth()->id();
        
        // 1. HITUNG TRYOUT DIKERJAKAN
        $finishedCount = StudentResult::where('user_id', $userId)->count();

        // 2. SKOR TERTINGGI
        $maxScore = StudentResult::where('user_id', $userId)->max('score') ?? 0;

        // 3. RATA-RATA NILAI
        $avgScore = StudentResult::where('user_id', $userId)->avg('score') ?? 0;
        $avgScore = number_format($avgScore, 1);

        // 4. LOGIKA PERINGKAT (Berdasarkan Rata-rata Nilai)
        $rankings = StudentResult::select('user_id')
            ->selectRaw('AVG(score) as average_score')
            ->groupBy('user_id')
            ->orderByDesc('average_score')
            ->get();

        $rankIndex = $rankings->search(function ($item) use ($userId) {
            return $item->user_id == $userId;
        });

        $rank = ($rankIndex !== false) ? $rankIndex + 1 : '-';
        $totalStudents = User::where('role', 'siswa')->count();

        return view('siswa.dashboard', compact(
            'finishedCount',
            'maxScore',
            'avgScore',
            'rank',
            'totalStudents'
        ));
    }

    /**
     * DAFTAR TRYOUT (3 TAB: Tersedia, Mendatang, Histori)
     */
    public function tryoutIndex()
    {
        $now = Carbon::now();
        $thirtyMinsFromNow = $now->copy()->addMinutes(30);
        $userId = auth()->id();

        $allPublished = Tryout::where('status', 'published')->get();
        $completedTryoutIds = StudentResult::where('user_id', $userId)->pluck('tryout_id')->toArray();

        // 1. TAB TERSEDIA
        $tryoutTersedia = $allPublished->filter(function ($t) use ($now, $thirtyMinsFromNow, $completedTryoutIds) {
            $start = Carbon::parse($t->schedule);
            $end = $start->copy()->addMinutes($t->duration);
            return ($now->between($start, $end) || $start->between($now, $thirtyMinsFromNow)) && !in_array($t->id, $completedTryoutIds);
        });

        // 2. TAB MENDATANG
        $tryoutMendatang = $allPublished->filter(function ($t) use ($now) {
            return Carbon::parse($t->schedule)->greaterThan($now);
        });

        // 3. TAB HISTORI
        $tryoutHistori = StudentResult::where('user_id', $userId)
            ->with('tryout')
            ->latest()
            ->get();

        return view('siswa.tryout.index', compact('tryoutTersedia', 'tryoutMendatang', 'tryoutHistori'));
    }

    /**
     * GERBANG TOKEN & INSTRUKSI
     */
    public function start($id)
    {
        $tryout = Tryout::findOrFail($id);
        
        if ($tryout->token && !session()->has("to_valid_{$id}")) {
            return view('siswa.tryout.token', compact('tryout'));
        }

        return view('siswa.tryout.instruksi', compact('tryout'));
    }

    public function validateToken(Request $request, $id)
    {
        $tryout = Tryout::findOrFail($id);

        if ($request->token === $tryout->token) {
            session(["to_valid_{$id}" => true]);
            return redirect()->route('siswa.tryout.start', $id);
        }

        return back()->withErrors(['token' => 'Token salah']);
    }

    /**
     * HALAMAN UJIAN (EXAM)
     */
    public function exam($id)
    {
        $tryout = Tryout::with('questions')->findOrFail($id);

        // Proteksi: Jangan biarkan siswa masuk lagi kalau sudah ada hasilnya
        $alreadySubmitted = StudentResult::where('user_id', auth()->id())->where('tryout_id', $id)->exists();
        if($alreadySubmitted) {
            return redirect()->route('siswa.tryout.index')->with([
                'active_tab' => 'histori',
                'error' => 'Kamu sudah mengerjakan ujian ini.'
            ]);
        }

        return view('siswa.tryout.exam', compact('tryout'));
    }

    /**
     * PROSES SUBMIT JAWABAN (Mesin Korektor Penilaian Parsial)
     */
    public function submitExam(Request $request, $id)
    {
        $tryout = Tryout::with('questions')->findOrFail($id);
        $userAnswers = $request->input('answers') ?? [];
        
        $earnedPoints = 0; 
        $perfectCount = 0; 
        $totalQuestions = $tryout->questions->count();
        $detailedAnswers = [];

        foreach ($tryout->questions as $question) {
            $jawabanSiswa = $userAnswers[$question->id] ?? null;
            $kunciJawaban = $question->correct_answer;
            $point = 0; 

            if ($jawabanSiswa !== null) {
                $tipe = $question->type ?? 'pilihan_ganda';

                if ($tipe === 'pilihan_ganda') {
                    if (is_string($kunciJawaban) && strtoupper(trim($jawabanSiswa)) === strtoupper(trim($kunciJawaban))) {
                        $point = 1;
                    }
                } 
                elseif ($tipe === 'ganda_kompleks') {
                    if (is_array($jawabanSiswa) && is_array($kunciJawaban)) {
                        $totalKunci = count($kunciJawaban);
                        if ($totalKunci > 0) {
                            $benar = 0;
                            $salah = 0;
                            foreach ($jawabanSiswa as $jawab) {
                                if (in_array(strtoupper($jawab), array_map('strtoupper', $kunciJawaban))) {
                                    $benar++;
                                } else {
                                    $salah++;
                                }
                            }
                            $point = max(0, ($benar - $salah) / $totalKunci);
                        }
                    }
                } 
                elseif ($tipe === 'benar_salah') {
                    if (is_array($jawabanSiswa) && is_array($kunciJawaban)) {
                        $totalPernyataan = count($kunciJawaban);
                        if ($totalPernyataan > 0) {
                            $benar = 0;
                            foreach ($kunciJawaban as $key => $kunciBS) {
                                if (isset($jawabanSiswa[$key]) && strtolower($jawabanSiswa[$key]) === strtolower($kunciBS)) {
                                    $benar++;
                                }
                            }
                            $point = $benar / $totalPernyataan;
                        }
                    }
                }
            }

            $earnedPoints += $point;

            if ($point == 1) {
                $perfectCount++;
            }

            $detailedAnswers[] = [
                'question_id' => $question->id,
                'user_answer' => $jawabanSiswa,
                'is_correct'  => $point == 1,
                'point'       => round($point, 2)
            ];
        }

        $score = $totalQuestions > 0 ? round(($earnedPoints / $totalQuestions) * 100) : 0;

        StudentResult::updateOrCreate(
            ['user_id' => auth()->id(), 'tryout_id' => $id],
            [
                'score' => $score,
                'correct_answers' => $perfectCount,
                'total_questions' => $totalQuestions,
                'answers_data' => json_encode($detailedAnswers)
            ]
        );

        session()->forget("to_valid_{$id}");

        return redirect()->route('siswa.tryout.index')->with([
            'active_tab' => 'histori',
            'success' => 'Mantap! Jawabanmu berhasil dikumpulkan dan dikoreksi.'
        ]);
    }

    /**
     * HALAMAN PEMBAHASAN / RESULT (Proteksi Waktu)
     */
    public function result($id)
    {
        $tryout = Tryout::with('questions')->findOrFail($id);

        // Proteksi: Cek apakah waktu global sudah habis
        $endTime = Carbon::parse($tryout->schedule)->addMinutes($tryout->duration);
        if (now()->lessThan($endTime)) {
            return redirect()->route('siswa.tryout.index')->with([
                'active_tab' => 'histori',
                'error' => 'Pembahasan belum bisa diakses. Tunggu waktu tryout selesai secara nasional!'
            ]);
        }

        $result = StudentResult::where('user_id', auth()->id())->where('tryout_id', $id)->firstOrFail();
        $answersData = json_decode($result->answers_data, true) ?? [];

        return view('siswa.tryout.result', compact('tryout', 'result', 'answersData'));
    }

    /**
     * HALAMAN LAPORAN HASIL (Untuk Analitik Chart.js) + FILTER
     */
    public function laporanIndex(Request $request)
    {
        $userId = auth()->id();
        $subjectFilter = $request->input('subject', 'Semua');

        $query = StudentResult::with('tryout')->where('user_id', $userId);

        if ($subjectFilter !== 'Semua') {
            $query->whereHas('tryout', function($q) use ($subjectFilter) {
                $q->where('subject', $subjectFilter);
            });
        }

        $history = $query->get()->sortBy(function($res) {
            return $res->tryout->schedule;
        });

        foreach ($history as $h) {
            $endTime = Carbon::parse($h->tryout->schedule)->addMinutes($h->tryout->duration);
            $h->can_access_result = now()->greaterThanOrEqualTo($endTime);
        }

        $chartLabels = [];
        $chartScores = [];

        foreach ($history as $h) {
            $chartLabels[] = $h->tryout->title;
            $chartScores[] = $h->score;
        }

        return view('siswa.laporan.index', compact(
            'history',
            'chartLabels',
            'chartScores',
            'subjectFilter'
        ));
    }

    /**
     * UNDUH PDF HASIL & PEMBAHASAN (Siswa)
     */
    public function downloadResult($id)
    {
        // Memuat relasi questions agar tipe dan soal dapat ditampilkan di PDF
        $tryout = Tryout::with('questions')->findOrFail($id);

        $endTime = Carbon::parse($tryout->schedule)->addMinutes($tryout->duration);

        if (now()->lessThan($endTime)) {
            return redirect()
                ->route('siswa.laporan.index')
                ->with(
                    'error',
                    'Pembahasan belum tersedia. Tunggu waktu tryout selesai secara nasional!'
                );
        }

        $result = StudentResult::where('user_id', auth()->id())
            ->where('tryout_id', $id)
            ->firstOrFail();

        $answersData = json_decode($result->answers_data, true) ?? [];

        $data = [
            'tryout'      => $tryout,
            'result'      => $result,
            'answersData' => $answersData,
            'user'        => auth()->user(),
            'date'        => Carbon::parse($result->updated_at)->translatedFormat('d F Y, H:i')
        ];

        $pdf = Pdf::loadView('siswa.tryout.pdf-result', $data);

        $fileName = 'Hasil_' . auth()->user()->name . '_' . str_replace(' ', '_', $tryout->title) . '.pdf';

        return $pdf->download($fileName);
    }

    public function loadTestExam($id)
    {
        $tryout = Tryout::with('questions')->findOrFail($id);

        return view('siswa.tryout.exam', compact('tryout'));
    }
}