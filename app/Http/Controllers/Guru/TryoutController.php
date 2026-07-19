<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Tryout;
use App\Models\Question;
use App\Models\StudentResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class TryoutController extends Controller
{
    /**
     * DASHBOARD GURU: Hitung statistik ringkas (Global)
     */
    public function dashboard(\Illuminate\Http\Request $request)
    {
        // 1. STATISTIK KARTU DASAR GABUNGAN (1 QUERY)
        $tryoutCounts = Tryout::selectRaw("
            SUM(CASE WHEN status = 'published' THEN 1 ELSE 0 END) as uploaded,
            SUM(CASE WHEN status = 'draft' THEN 1 ELSE 0 END) as draft
        ")->first();

        $uploaded = $tryoutCounts->uploaded ?? 0;
        $draft = $tryoutCounts->draft ?? 0;
        
        $now = Carbon::now();
        // Hitung Tryout Berjalan langsung via SQL
        $ongoing = Tryout::where('status', 'published')
            ->where('schedule', '<=', $now)
            ->whereRaw("DATE_ADD(schedule, INTERVAL duration MINUTE) >= ?", [$now])
            ->count();


        // 2. AMBIL FILTER (Berdasarkan dropdown form di dashboard)
        $classFilter = $request->input('class', 'Semua');
        $subjectFilter = $request->input('subject', 'Semua');

        // Ambil daftar kelas dari tabel users (khusus siswa) untuk dropdown (Direct SQL sort)
        $classes = \App\Models\User::where('role', 'siswa')
                    ->whereNotNull('class')
                    ->distinct()
                    ->orderBy('class')
                    ->pluck('class');


        // 3. QUERY DATA HASIL UJIAN SISWA
        $query = StudentResult::with(['user', 'tryout']);

        // Terapkan Filter Kelas
        if ($classFilter !== 'Semua') {
            $query->whereHas('user', function($q) use ($classFilter) {
                $q->where('class', $classFilter);
            });
        }

        // Terapkan Filter Mapel
        if ($subjectFilter !== 'Semua') {
            $query->whereHas('tryout', function($q) use ($subjectFilter) {
                $q->where('subject', $subjectFilter);
            });
        }

        $results = $query->get();

        // 4. HITUNG RATA-RATA KESELURUHAN (Untuk Card)
        $avg = $results->count() > 0 ? number_format($results->avg('score'), 1) : '-';


        // 5. SIAPKAN DATA GRAFIK (Rata-rata Kelas per Tryout)
        $chartLabels = [];
        $chartScores = [];

        // Kelompokkan hasil berdasarkan ID Tryout
        $groupedResults = $results->groupBy('tryout_id');

        // Ambil data Tryout-nya & urutkan berdasarkan jadwal (tanggal paling lama ke baru)
        $tryoutsForChart = Tryout::whereIn('id', $groupedResults->keys())
                            ->orderBy('schedule', 'asc')
                            ->get();

        // Ekstrak data untuk Chart.js
        foreach ($tryoutsForChart as $tryout) {
            $tryoutResults = $groupedResults[$tryout->id];
            
            $chartLabels[] = $tryout->title;
            $chartScores[] = round($tryoutResults->avg('score'), 1);
        }

        return view('guru.dashboard', compact(
            'uploaded', 'ongoing', 'draft', 'avg', 
            'classes', 'chartLabels', 'chartScores'
        ));
    }

    /**
     * INDEX: Membagi tryout ke 3 Tab (Berjalan, Management, Histori)
     */
    public function index()
    {
        $now = Carbon::now();

        // 1. Tryout Berjalan (Direct SQL)
        $tryoutsBerjalan = Tryout::with('creator')->where('status', 'published')
            ->where('schedule', '<=', $now)
            ->whereRaw("DATE_ADD(schedule, INTERVAL duration MINUTE) >= ?", [$now])
            ->latest('schedule')
            ->get();

        // 2. Draft & Mendatang
        $tryoutsManagement = Tryout::with('creator')->where('status', 'draft')
            ->orWhere(function($q) use ($now) {
                $q->where('status', 'published')
                  ->where('schedule', '>', $now);
            })
            ->latest()
            ->get();

        // 3. Histori (Direct SQL)
        $tryoutsHistori = Tryout::with('creator')->where('status', 'published')
            ->whereRaw("DATE_ADD(schedule, INTERVAL duration MINUTE) < ?", [$now])
            ->orderByDesc('schedule')
            ->get();

        return view('guru.tryout.index', compact('tryoutsBerjalan', 'tryoutsManagement', 'tryoutsHistori'));
    }

    public function create() 
    { 
        return view('guru.tryout.create'); 
    }

    /**
     * STORE: Membuat Tryout Baru dengan Validasi Waktu
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'date' => 'required|date|after_or_equal:today',
            'time' => [
                'required',
                function ($attribute, $value, $fail) use ($request) {
                    $selectedDateTime = Carbon::parse($request->date . ' ' . $value);
                    if ($selectedDateTime->isPast()) {
                        $fail('Waktu mulai tidak boleh jam yang sudah lewat.');
                    }
                },
            ],
            'duration' => 'required|integer|min:45',
            'subject' => 'required',
        ]);

        $last = Tryout::latest()->first();
        $number = $last ? ((int) substr($last->code, 2)) + 1 : 1;
        
        $tryout = Tryout::create([
            'title' => $request->title,
            'code' => 'TO' . str_pad($number, 3, '0', STR_PAD_LEFT),
            'token' => $request->token,
            'schedule' => $request->date . ' ' . $request->time,
            'duration' => $request->duration,
            'subject' => $request->subject,
            'anti_cheat' => $request->has('anti_cheat') ? (bool)$request->anti_cheat : true,
            'created_by' => auth()->id(),
            'status' => 'draft'
        ]);

        return $request->action === 'save' 
            ? redirect()->route('guru.tryout.index')->with('success', 'Draft berhasil dibuat')
            : redirect()->route('guru.tryout.questions', $tryout->id);
    }

    public function edit($id)
    {
        $tryout = Tryout::findOrFail($id);
        
        $start = Carbon::parse($tryout->schedule);
        $end = $start->copy()->addMinutes($tryout->duration);
        if ($tryout->status === 'published' && now()->between($start, $end)) {
            return back()->withErrors(['msg' => 'Tryout sedang berjalan tidak bisa diedit!']);
        }

        return view('guru.tryout.edit', compact('tryout'));
    }

    /**
     * UPDATE: Update Informasi dengan AJAX Support & Validasi Waktu
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date|after_or_equal:today',
            'time' => [
                'required',
                function ($attribute, $value, $fail) use ($request) {
                    $selectedDateTime = \Carbon\Carbon::parse($request->date . ' ' . $value);
                    if ($selectedDateTime->isPast()) {
                        $fail('Waktu mulai tidak boleh jam yang sudah lewat.');
                    }
                },
            ],
            'duration' => 'required|integer|min:45',
            'subject' => 'required|in:Bahasa Indonesia,MTK,Matematika', // Toleransi perubahan mapel sebelumnya
        ]);

        $tryout = Tryout::findOrFail($id);

        $start = Carbon::parse($tryout->schedule);
        $end = $start->copy()->addMinutes($tryout->duration);
        
        if ($tryout->status === 'published' && now()->between($start, $end)) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Tryout sedang berjalan tidak bisa diubah!'], 403);
            }
            return redirect()->route('guru.tryout.index')->withErrors(['msg' => 'Akses ditolak: Tryout sedang berjalan!']);
        }

        $schedule = $request->date . ' ' . $request->time . ':00';

        $tryout->update([
            'title' => $request->title,
            'schedule' => $schedule,
            'duration' => $request->duration,
            'subject' => $request->subject,
            'token' => $request->token,
            'anti_cheat' => $request->has('anti_cheat') ? (bool)$request->anti_cheat : false,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Informasi tryout berhasil diperbarui!'
            ]);
        }

        return redirect()->route('guru.tryout.questions', $tryout->id);
    }

    /**
     * KELOLA SOAL (Questions)
     */
    public function questions($id)
    {
        $tryout = Tryout::findOrFail($id);
        // 🔥 FIX: Hapus with('options')
        $questions = Question::where('tryout_id', $id)->orderBy('order')->get();
        return view('guru.tryout.questions', compact('tryout', 'questions'));
    }

    /**
     * 🔥 STORE QUESTION: Logika Simpan Soal Dinamis (Multiple Types)
     */
    public function storeQuestion(Request $request, $id)
    {
        $request->validate([
            'question' => 'required',
            'explanation' => 'required',
            'type' => 'required|in:pilihan_ganda,ganda_kompleks,benar_salah',
        ]);

        $type = $request->type;
        $jumlahOpsi = ($type === 'pilihan_ganda') ? 4 : (int) $request->jumlah_opsi;
        $letters = ['a', 'b', 'c', 'd', 'e'];

        // Cek apakah mode update
        $q = $request->question_id ? Question::findOrFail($request->question_id) : new Question();
        
        // Ambil path gambar lama dari JSON 'options' jika ada
        $oldOptions = $q->options ?? [];

        // 1. PERSIAPKAN DATA OPTIONS (Menggabungkan Teks dan Gambar jadi JSON)
        $optionsArray = [];

        for ($i = 0; $i < $jumlahOpsi; $i++) {
            $opt = $letters[$i];
            
            // Urusan Gambar Opsi
            $imagePath = $oldOptions[$opt]['image'] ?? null;
            if ($request->has("remove_image_$opt") && $request->input("remove_image_$opt") == "1") {
                if ($imagePath) Storage::disk('public')->delete($imagePath);
                $imagePath = null;
            }
            if ($request->hasFile("image_$opt")) {
                if ($imagePath) Storage::disk('public')->delete($imagePath); // Hapus file lama jika ada upload baru
                $imagePath = $request->file("image_$opt")->store('options', 'public');
            }

            // Simpan ke array
            $optionsArray[$opt] = [
                'text'  => $request->input("opt_$opt") ?? '',
                'image' => $imagePath
            ];
        }

        // 2. PERSIAPKAN DATA KUNCI JAWABAN
        $correctAnswer = null;

        if ($type === 'pilihan_ganda') {
            $correctAnswer = $request->correct_pg; // 'A'
        } 
        elseif ($type === 'ganda_kompleks') {
            $correctAnswer = [];
            for ($i = 0; $i < $jumlahOpsi; $i++) {
                $opt = $letters[$i];
                if ($request->has("correct_pgk_$opt")) {
                    $correctAnswer[] = strtoupper($opt); // ['A', 'C']
                }
            }
        } 
        elseif ($type === 'benar_salah') {
            $correctAnswer = [];
            for ($i = 0; $i < $jumlahOpsi; $i++) {
                $opt = $letters[$i];
                $ans = $request->input("correct_bs_$opt");
                if ($ans) {
                    $correctAnswer[strtoupper($opt)] = $ans; // ['A' => 'benar', 'B' => 'salah']
                }
            }
        }

        // 3. URUSAN GAMBAR SOAL & PEMBAHASAN UTAMA
        $qImagePath = $q->question_image;
        if ($request->remove_question_image == "1") {
            if ($qImagePath) Storage::disk('public')->delete($qImagePath);
            $qImagePath = null;
        }
        if ($request->hasFile('question_image')) {
            if ($qImagePath) Storage::disk('public')->delete($qImagePath);
            $qImagePath = $request->file('question_image')->store('questions', 'public');
        }

        $exImagePath = $q->explanation_image;
        if ($request->remove_explanation_image == "1") {
            if ($exImagePath) Storage::disk('public')->delete($exImagePath);
            $exImagePath = null;
        }
        if ($request->hasFile('explanation_image')) {
            if ($exImagePath) Storage::disk('public')->delete($exImagePath);
            $exImagePath = $request->file('explanation_image')->store('explanations', 'public');
        }

        // 4. SIMPAN KE DATABASE
        $q->tryout_id = $id;
        $q->type = $type;
        $q->question = $request->question;
        $q->explanation = $request->explanation;
        $q->options = $optionsArray; // Disimpan sebagai JSON Array
        $q->correct_answer = $correctAnswer; // Disimpan sebagai JSON Array/String
        $q->question_image = $qImagePath;
        $q->explanation_image = $exImagePath;
        
        if (!$q->exists) {
            $lastOrder = Question::where('tryout_id', $id)->max('order') ?? 0;
            $q->order = $lastOrder + 1;
        }

        $q->save();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Draft soal berhasil disimpan',
                'question_id' => $q->id
            ]);
        }

        return back()->with('success', 'Soal berhasil disimpan')->with('active_question_id', $q->id);
    }

    public function reorderQuestions(Request $request)
    {
        foreach ($request->orders as $index => $qId) {
            Question::where('id', $qId)->update(['order' => $index + 1]);
        }
        return response()->json(['success' => true]);
    }

    public function destroyQuestion($id, $questionId)
    {
        try {
            $question = Question::findOrFail($questionId);
            
            // Hapus gambar soal & penjelasan
            if ($question->question_image) Storage::disk('public')->delete($question->question_image);
            if ($question->explanation_image) Storage::disk('public')->delete($question->explanation_image);
            
            // Hapus gambar opsi di dalam array JSON (A, B, C, D, E)
            if ($question->options) {
                foreach ($question->options as $opt) {
                    if (isset($opt['image']) && $opt['image']) {
                        Storage::disk('public')->delete($opt['image']);
                    }
                }
            }

            $question->delete();

            return redirect()->back()->with('success', 'Soal berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Gagal menghapus: ' . $e->getMessage()]);
        }
    }

    /**
     * PREVIEW & PUBLISH
     */
    public function preview($id)
    {
        $tryout = Tryout::findOrFail($id);
        // 🔥 FIX: Hapus with('options')
        $questions = Question::where('tryout_id', $id)->orderBy('order')->get();
        return view('guru.tryout.preview', compact('tryout', 'questions'));
    }

    public function publish($id)
    {
        Tryout::findOrFail($id)->update(['status' => 'published']);
        return redirect()->route('guru.tryout.index')->with('success', 'Tryout berhasil diterbitkan!');
    }

    public function stopExam($id)
    {
        $tryout = Tryout::findOrFail($id);
        $startTime = Carbon::parse($tryout->schedule);
        
        // Hitung selisih menit dari waktu ujian mulai hingga saat tombol ini ditekan
        $elapsedMinutes = $startTime->diffInMinutes(now());

        // Potong 1 menit agar sistem langsung menganggapnya sudah lewat
        $finalDuration = max(0, $elapsedMinutes - 1);

        // Jaga-jaga jika logika waktu berjalan negatif (sebelum mulai tapi ditekan)
        if (now()->lessThan($startTime)) {
            $finalDuration = 0;
        }

        // Paksa ubah durasinya
        $tryout->update([
            'duration' => $finalDuration
        ]);

        return redirect()->route('guru.tryout.index')->with('success', 'Tryout berhasil dihentikan secara paksa!');
    }

    public function destroy($id)
    {
        Tryout::findOrFail($id)->delete();
        return redirect()->route('guru.tryout.index')->with('success', 'Tryout berhasil dihapus');
    }

    /**
     * DOWNLOAD PDF
     */
    public function download($id)
    {
        // 🔥 FIX: Hapus '.options' karena tabel options sudah dihapus/tidak dipakai
        $tryout = Tryout::with(['questions'])->findOrFail($id);
        $data = [
            'tryout' => $tryout,
            'date' => Carbon::parse($tryout->schedule)->translatedFormat('d F Y'),
        ];

        $pdf = Pdf::loadView('guru.tryout.pdf', $data);
        return $pdf->download('Soal_' . str_replace(' ', '_', $tryout->title) . '.pdf');
    }

    /**
     * HALAMAN MONITORING SISWA (Guru POV)
     */
    public function monitoring(Request $request)
    {
        $tryoutFilter = $request->input('tryout_id', 'Semua');
        $subjectFilter = $request->input('subject', 'Semua');
        $classFilter   = $request->input('class', 'Semua');

        $query = StudentResult::with(['user', 'tryout']);

        if ($tryoutFilter !== 'Semua') {
            $query->where('tryout_id', $tryoutFilter);
        }
        if ($subjectFilter !== 'Semua') {
            $query->whereHas('tryout', function($q) use ($subjectFilter) {
                $q->where('subject', $subjectFilter);
            });
        }
        if ($classFilter !== 'Semua') {
            $query->whereHas('user', function($q) use ($classFilter) {
                $q->where('class', $classFilter);
            });
        }

        $results = $query->latest('updated_at')->get();

        $avgScore = $results->avg('score') ?? 0;
        $totalParticipants = $results->unique('user_id')->count();
        $totalSubmissions = $results->count();

        $tryouts = Tryout::where('status', 'published')->latest()->get();
        $classes = \App\Models\User::where('role', 'siswa')
                    ->whereNotNull('class')
                    ->distinct()
                    ->pluck('class')
                    ->sort();

        return view('guru.monitoring.index', compact(
            'results', 'tryouts', 'classes', 'tryoutFilter', 'subjectFilter', 'classFilter',
            'avgScore', 'totalParticipants', 'totalSubmissions'
        ));
    }
    
    /**
     * DETAIL HASIL SISWA (Guru POV) + FILTER MAPEL
     */
    public function studentDetail(Request $request, $id)
    {
        $student = \App\Models\User::where('role', 'siswa')->findOrFail($id);
        $subjectFilter = $request->input('subject', 'Semua');

        $query = StudentResult::with('tryout')->where('user_id', $id);
        if ($subjectFilter !== 'Semua') {
            $query->whereHas('tryout', function($q) use ($subjectFilter) {
                $q->where('subject', $subjectFilter);
            });
        }

        $results = $query->latest()->get();

        $stats = [
            'total_tryout' => $results->count(),
            'avg_score'    => number_format($results->avg('score') ?? 0, 1),
            'high_score'   => $results->max('score') ?? 0,
        ];

        return view('guru.monitoring.student-detail', compact('student', 'results', 'stats', 'subjectFilter'));
    }

    public function saveOverallComment(Request $request, $id)
    {
        $student = \App\Models\User::findOrFail($id);
        $student->update(['overall_comment' => $request->comment]);

        return back()->with('success', 'Catatan evaluasi keseluruhan berhasil diperbarui!');
    }

    public function saveResultComment(Request $request, $id)
    {
        $result = StudentResult::findOrFail($id);
        $result->update(['teacher_comment' => $request->comment]);

        return back()->with('success', 'Komentar untuk tryout ini berhasil disimpan!');
    }

    /**
     * LIHAT PEMBAHASAN & JAWABAN SISWA (Guru POV)
     */
    public function studentResult($id)
    {
        $result = StudentResult::with(['user', 'tryout.questions'])->findOrFail($id);
        $tryout = $result->tryout;
        $answersData = json_decode($result->answers_data, true) ?? [];

        return view('siswa.tryout.result', compact('tryout', 'result', 'answersData'));
    }

    /**
     * UNDUH PDF HASIL & PEMBAHASAN SISWA (Guru POV)
     */
    public function downloadStudentResult($id)
    {
        $result = StudentResult::with(['user', 'tryout.questions'])->findOrFail($id);
        $tryout = $result->tryout;
        $student = $result->user;
        $answersData = json_decode($result->answers_data, true) ?? [];

        $data = [
            'tryout'      => $tryout,
            'result'      => $result,
            'answersData' => $answersData,
            'user'        => $student,
            'date'        => Carbon::parse($result->updated_at)->translatedFormat('d F Y, H:i'),
        ];

        $pdf = Pdf::loadView('siswa.tryout.pdf-result', $data);
        $fileName = 'Hasil_' . str_replace(' ', '_', $student->name ?? 'Siswa') . '_' . str_replace(' ', '_', $tryout->title) . '.pdf';

        return $pdf->download($fileName);
    }

    /**
     * DUPLICATE: Duplikat Tryout Beserta Seluruh Soalnya
     */
    public function duplicate($id)
    {
        try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($id) {
                $original = Tryout::with('questions')->findOrFail($id);

                $last = Tryout::latest()->first();
                $number = $last ? ((int) substr($last->code, 2)) + 1 : 1;
                $newCode = 'TO' . str_pad($number, 3, '0', STR_PAD_LEFT);

                // Buat copy Tryout sebagai Draft
                $newTryout = Tryout::create([
                    'title'      => $original->title . ' (Salinan)',
                    'code'       => $newCode,
                    'token'      => $original->token ?? strtoupper(Str::random(5)),
                    'schedule'   => $original->schedule,
                    'duration'   => $original->duration,
                    'subject'    => $original->subject,
                    'anti_cheat' => $original->anti_cheat ?? true,
                    'created_by' => auth()->id(),
                    'status'     => 'draft',
                ]);

                // Duplikat semua soal dari tryout asli
                foreach ($original->questions as $q) {
                    Question::create([
                        'tryout_id'         => $newTryout->id,
                        'question'          => $q->question,
                        'explanation'       => $q->explanation,
                        'order'             => $q->order,
                        'question_image'    => $q->question_image,
                        'explanation_image' => $q->explanation_image,
                        'type'              => $q->type,
                        'options'           => $q->options,
                        'correct_answer'    => $q->correct_answer,
                    ]);
                }
            });

            return redirect()->route('guru.tryout.index')->with('success', 'Tryout berhasil diduplikasi ke dalam Draft!');
        } catch (\Exception $e) {
            return redirect()->route('guru.tryout.index')->withErrors(['error' => 'Gagal menduplikasi Tryout: ' . $e->getMessage()]);
        }
    }
}