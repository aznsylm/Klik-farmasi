<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KelasMonth;
use App\Models\KelasWeek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class KurikulumKelasController extends Controller
{
    public function index()
    {
        $months = KelasMonth::withCount([
            'weeks',
            'weeks as published_weeks_count' => fn($q) => $q->where('status', 'published'),
        ])->orderBy('month_number')->get();

        return view('admin.kurikulum.index', compact('months'));
    }

    public function editMonth(KelasMonth $month)
    {
        return view('admin.kurikulum.edit-month', compact('month'));
    }

    public function updateMonth(Request $request, KelasMonth $month)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|min:3|max:150',
            'cadence' => 'required|string|min:2|max:60',
            'passing_score' => 'required|integer|min:0|max:100',
            'status' => 'required|in:draft,published',
            'version_label' => 'required|string|min:1|max:30',
            'questions' => 'nullable|array|max:20',
            'questions.*.question' => 'required|string|min:5|max:500',
            'questions.*.option_a' => 'required|string|min:1|max:300',
            'questions.*.option_b' => 'required|string|min:1|max:300',
            'questions.*.correct' => 'required|in:a,b',
            'questions.*.points' => 'required|integer|min:1|max:100',
        ], [
            'title.required' => 'Judul tema wajib diisi.',
            'title.min' => 'Judul tema minimal 3 karakter.',
            'cadence.required' => 'Ritme / jadwal wajib diisi.',
            'passing_score.required' => 'Nilai minimal lulus wajib diisi (isi 0 jika tanpa batas).',
            'passing_score.integer' => 'Nilai minimal lulus harus berupa angka bulat.',
            'passing_score.min' => 'Nilai minimal lulus minimal 0.',
            'passing_score.max' => 'Nilai minimal lulus maksimal 100.',
            'status.required' => 'Status publikasi wajib dipilih.',
            'version_label.required' => 'Label versi wajib diisi.',
            'questions.*.question.required' => 'Teks pertanyaan pada setiap soal wajib diisi.',
            'questions.*.question.min' => 'Pertanyaan minimal 5 karakter.',
            'questions.*.option_a.required' => 'Pilihan A wajib diisi.',
            'questions.*.option_b.required' => 'Pilihan B wajib diisi.',
            'questions.*.correct.required' => 'Kunci jawaban wajib dipilih.',
            'questions.*.points.required' => 'Bobot poin soal wajib diisi.',
            'questions.*.points.min' => 'Bobot poin minimal 1.',
            'questions.*.points.max' => 'Bobot poin maksimal 100.',
        ]);

        $validator->after(function ($v) use ($request) {
            $questions = array_values($request->input('questions', []));
            $passingScore = (int) $request->input('passing_score', 0);
            $totalPoints = 0;

            foreach ($questions as $idx => $q) {
                $optA = Str::lower(trim((string) ($q['option_a'] ?? '')));
                $optB = Str::lower(trim((string) ($q['option_b'] ?? '')));
                if ($optA !== '' && $optA === $optB) {
                    $v->errors()->add("questions.$idx.option_b", 'Pilihan B tidak boleh sama persis dengan Pilihan A.');
                }
                $totalPoints += (int) ($q['points'] ?? 0);
            }

            if ($passingScore > 0 && count($questions) === 0) {
                $v->errors()->add('passing_score', 'Tambahkan minimal 1 soal evaluasi jika nilai minimal lulus lebih dari 0.');
            } elseif ($passingScore > 0 && $passingScore > $totalPoints) {
                $v->errors()->add('passing_score', "Nilai minimal lulus ({$passingScore}) tidak boleh melebihi total bobot poin soal ({$totalPoints}).");
            }
        });

        $validated = $validator->validate();

        $quizQuestions = [];
        foreach (array_values($validated['questions'] ?? []) as $idx => $q) {
            $quizQuestions[] = [
                'key' => 'a' . ($idx + 1),
                'question' => trim($q['question']),
                'options' => [
                    'a' => trim($q['option_a']),
                    'b' => trim($q['option_b']),
                ],
                'correct' => $q['correct'],
                'points' => (int) $q['points'],
            ];
        }

        $month->update([
            'title' => trim($validated['title']),
            'cadence' => trim($validated['cadence']),
            'passing_score' => (int) $validated['passing_score'],
            'status' => $validated['status'],
            'version_label' => trim($validated['version_label']),
            'published_at' => $validated['status'] === 'published' ? ($month->published_at ?? now()) : null,
            'quiz_questions' => $quizQuestions,
        ]);

        return redirect()->route((auth()->user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'kurikulum.index')
            ->with('success', $month->label . ' berhasil diperbarui.');
    }

    public function toggleMonthStatus(KelasMonth $month)
    {
        $nextStatus = $month->status === 'published' ? 'draft' : 'published';
        $month->update([
            'status' => $nextStatus,
            'published_at' => $nextStatus === 'published' ? now() : null,
        ]);

        return back()->with('success', $month->label . ' diubah menjadi ' . strtoupper($nextStatus) . '.');
    }

    public function weeks(KelasMonth $month)
    {
        $weeks = $month->weeks()->orderBy('urutan')->get();

        return view('admin.kurikulum.weeks', compact('month', 'weeks'));
    }

    public function updateWeeksStepsConfig(Request $request, KelasMonth $month)
    {
        $monthWeeks = $month->weeks()->get()->keyBy('id');

        $validator = Validator::make($request->all(), [
            'weeks' => 'required|array',
            'weeks.*.order' => 'required|array|min:1',
            'weeks.*.order.*' => 'required|in:poster,article,qna,video',
            'weeks.*.enabled' => 'required|array|min:1',
            'weeks.*.enabled.*' => 'required|in:poster,article,qna,video',
        ], [
            'weeks.*.enabled.required' => 'Setiap minggu minimal harus memiliki 1 komponen materi yang aktif.',
            'weeks.*.enabled.min' => 'Setiap minggu minimal harus memiliki 1 komponen materi yang aktif.',
        ]);

        $validator->after(function ($v) use ($request, $monthWeeks) {
            foreach ($request->input('weeks', []) as $weekId => $cfg) {
                $week = $monthWeeks->get((int) $weekId);
                if (!$week) {
                    continue;
                }
                $enabledKeys = $cfg['enabled'] ?? [];
                $hasAnyContent = false;
                foreach ($enabledKeys as $k) {
                    if ($week->hasStepContent((string) $k)) {
                        $hasAnyContent = true;
                        break;
                    }
                }
                if (!$hasAnyContent) {
                    $v->errors()->add(
                        "weeks.$weekId.enabled",
                        "{$week->label}: Minimal 1 komponen yang diaktifkan harus sudah memiliki isi konten."
                    );
                }
            }
        });

        $validated = $validator->validate();

        foreach ($validated['weeks'] as $weekId => $cfg) {
            $week = $monthWeeks->get((int) $weekId);
            if (!$week) {
                continue;
            }
            $enabledSet = array_flip($cfg['enabled'] ?? []);
            $stepsConfig = [];
            foreach (array_values(array_unique($cfg['order'] ?? KelasWeek::ALL_STEPS)) as $stepKey) {
                $stepsConfig[] = [
                    'key' => $stepKey,
                    'enabled' => isset($enabledSet[$stepKey]),
                ];
            }
            $week->update(['steps_config' => $stepsConfig]);
        }

        return redirect()->route((auth()->user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'kurikulum.weeks', $month)
            ->with('success', 'Pengaturan komponen & urutan mingguan berhasil disimpan.');
    }

    public function createWeek(KelasMonth $month)
    {
        $nextUrutan = ((int) $month->weeks()->max('urutan')) + 1;
        $week = new KelasWeek([
            'kelas_month_id' => $month->id,
            'urutan' => $nextUrutan,
            'label' => 'Minggu ke-' . $nextUrutan,
            'status' => 'draft',
            'version_label' => 'v1.0',
            'is_warmup' => false,
        ]);

        return view('admin.kurikulum.week-form', [
            'month' => $month,
            'week' => $week,
            'isEdit' => false,
        ]);
    }

    public function storeWeek(Request $request, KelasMonth $month)
    {
        $data = $this->validateAndBuildWeekData($request, $month);
        $data['kelas_month_id'] = $month->id;
        $data['week_code'] = 'm' . $month->month_number . 'w' . $data['urutan'] . '_' . Str::lower(Str::random(3));

        KelasWeek::create($data);

        return redirect()->route((auth()->user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'kurikulum.weeks', $month)
            ->with('success', 'Materi minggu baru berhasil ditambahkan.');
    }

    public function editWeek(KelasWeek $week)
    {
        $week->load('month');

        return view('admin.kurikulum.week-form', [
            'month' => $week->month,
            'week' => $week,
            'isEdit' => true,
        ]);
    }

    public function updateWeek(Request $request, KelasWeek $week)
    {
        $week->load('month');
        $data = $this->validateAndBuildWeekData($request, $week->month, $week);

        $week->update($data);

        return redirect()->route((auth()->user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'kurikulum.weeks', $week->month)
            ->with('success', $week->label . ' berhasil diperbarui.');
    }

    public function destroyWeek(KelasWeek $week)
    {
        $month = $week->month;
        foreach (($week->posters ?? []) as $p) {
            if (!empty($p['image_path'])) {
                Storage::disk('public')->delete($p['image_path']);
            }
        }
        $week->delete();

        return redirect()->route((auth()->user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'kurikulum.weeks', $month)
            ->with('success', 'Materi minggu berhasil dihapus.');
    }

    private function validateAndBuildWeekData(Request $request, KelasMonth $month, ?KelasWeek $existingWeek = null): array
    {
        $uniqueUrutan = Rule::unique('kelas_weeks', 'urutan')
            ->where('kelas_month_id', $month->id);
        if ($existingWeek) {
            $uniqueUrutan->ignore($existingWeek->id);
        }

        $validator = Validator::make($request->all(), [
            'urutan' => ['required', 'integer', 'min:1', 'max:20', $uniqueUrutan],
            'label' => 'required|string|min:2|max:50',
            'title' => 'required|string|min:3|max:200',
            'is_warmup' => 'nullable|boolean',
            'status' => 'required|in:draft,published',
            'version_label' => 'required|string|min:1|max:30',
            'schedule_poster' => 'nullable|string|max:60',
            'schedule_article' => 'nullable|string|max:60',
            'schedule_qna' => 'nullable|string|max:60',
            'schedule_video' => 'nullable|string|max:60',
            'poster_title' => 'nullable|required_with:poster_msg,poster_points,poster_image|string|min:3|max:200',
            'poster_msg' => 'nullable|string|max:500',
            'poster_points' => 'nullable|string|max:1500',
            'poster_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'remove_poster_image' => 'nullable|boolean',
            'poster_2_title' => 'nullable|string|max:200',
            'poster_2_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'remove_poster_2_image' => 'nullable|boolean',
            'article_title' => 'nullable|required_with:article_text|string|max:200',
            'article_text' => 'nullable|required_with:article_title|string|max:10000',
            'qna_statement' => 'nullable|required_with:qna_fact|string|min:5|max:500',
            'qna_correct' => 'nullable|in:MITOS,FAKTA',
            'qna_fact' => 'nullable|required_with:qna_statement|string|min:5|max:1500',
            'video_title' => 'nullable|required_with:video_embed_url,video_fallback_url,video_summary|string|max:200',
            'video_duration' => ['nullable', 'string', 'max:20', 'regex:/^\d{1,2}:\d{2}$/'],
            'video_summary' => 'nullable|string|max:1000',
            'video_embed_url' => 'nullable|url|max:500',
            'video_fallback_url' => 'nullable|url|max:500',
        ], [
            'urutan.required' => 'Urutan minggu wajib diisi.',
            'urutan.unique' => 'Urutan minggu tersebut sudah dipakai di bulan ini.',
            'urutan.min' => 'Urutan minimal 1.',
            'urutan.max' => 'Urutan maksimal 20.',
            'label.required' => 'Label minggu wajib diisi.',
            'title.required' => 'Judul topik wajib diisi.',
            'status.required' => 'Status publikasi wajib dipilih.',
            'version_label.required' => 'Label versi wajib diisi.',
            'poster_title.required' => 'Judul Poster 1 wajib diisi.',
            'poster_image.image' => 'Poster 1 harus berupa file gambar (JPG, PNG, atau WEBP).',
            'poster_image.mimes' => 'Format Poster 1 hanya mendukung JPG, JPEG, PNG, atau WEBP.',
            'poster_image.max' => 'Ukuran file Poster 1 maksimal 4 MB.',
            'poster_2_image.image' => 'Poster 2 harus berupa file gambar (JPG, PNG, atau WEBP).',
            'poster_2_image.mimes' => 'Format Poster 2 hanya mendukung JPG, JPEG, PNG, atau WEBP.',
            'poster_2_image.max' => 'Ukuran file Poster 2 maksimal 4 MB.',
            'article_title.required_with' => 'Judul artikel wajib diisi jika isi artikel diisi.',
            'article_text.required_with' => 'Isi artikel wajib diisi jika judul artikel diisi.',
            'qna_statement.required' => 'Pernyataan Mitos/Fakta wajib diisi.',
            'qna_correct.required' => 'Jawaban benar Mitos/Fakta wajib dipilih.',
            'qna_fact.required' => 'Penjelasan apoteker wajib diisi.',
            'video_title.required_with' => 'Judul video wajib diisi jika URL atau ringkasan video diisi.',
            'video_duration.regex' => 'Format durasi video harus mm:ss (contoh: 03:30).',
            'video_embed_url.url' => 'URL Embed Video harus berupa tautan yang valid (diawali https://).',
            'video_fallback_url.url' => 'Tautan Cadangan harus berupa tautan yang valid (diawali https://).',
        ]);

        $validator->after(function ($v) use ($request, $existingWeek) {
            $hasVideoTitle = trim((string) $request->input('video_title', '')) !== '';
            $hasEmbed = trim((string) $request->input('video_embed_url', '')) !== '';
            $hasFallback = trim((string) $request->input('video_fallback_url', '')) !== '';
            if ($hasVideoTitle && !$hasEmbed && !$hasFallback) {
                $v->errors()->add('video_embed_url', 'Isi minimal URL Embed Video atau Tautan Cadangan jika Judul Video diisi.');
            }

            // Pastikan minimal 1 dari 4 komponen materi terisi
            $existingFirstImg = ($existingWeek?->posters ?? [])[0]['image_path'] ?? null;
            $willKeepFirstImg = $existingFirstImg && !$request->boolean('remove_poster_image');
            $hasPoster = trim((string) $request->input('poster_title', '')) !== ''
                || $request->hasFile('poster_image')
                || $willKeepFirstImg;
            $hasArticle = trim((string) $request->input('article_title', '')) !== ''
                && trim((string) $request->input('article_text', '')) !== '';
            $hasQna = trim((string) $request->input('qna_statement', '')) !== ''
                && trim((string) $request->input('qna_fact', '')) !== '';

            if (!$hasPoster && !$hasArticle && !$hasQna && !$hasVideoTitle) {
                $v->errors()->add('poster_title', 'Isi minimal 1 komponen materi (Poster, Artikel, Tebak Mitos/Fakta, atau Video).');
            }
        });

        $validated = $validator->validate();

        // Kelola poster potret 1 & 2 (mendukung unggah gambar potret, ganti, atau hapus)
        $existingPosters = $existingWeek?->posters ?? [];
        $firstPosterImage = $existingPosters[0]['image_path'] ?? null;

        if ($request->boolean('remove_poster_image') && $firstPosterImage) {
            Storage::disk('public')->delete($firstPosterImage);
            $firstPosterImage = null;
        }
        if ($request->hasFile('poster_image')) {
            if ($firstPosterImage) {
                Storage::disk('public')->delete($firstPosterImage);
            }
            $firstPosterImage = $request->file('poster_image')->store('kelas/posters', 'public');
        }

        $points = array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($validated['poster_points'] ?? '')))
        ));

        $posters = [];
        $firstPosterTitle = trim((string) ($validated['poster_title'] ?? ''));
        if ($firstPosterTitle !== '' || $firstPosterImage) {
            $posters[] = [
                'icon' => $existingPosters[0]['icon'] ?? 'heart',
                'title' => $firstPosterTitle !== '' ? $firstPosterTitle : 'Poster Edukasi 1',
                'msg' => trim((string) ($validated['poster_msg'] ?? '')),
                'points' => $points,
                'image_path' => $firstPosterImage,
            ];
        }

        // Poster potret ke-2 (opsional)
        $secondExisting = $existingPosters[1] ?? null;
        $secondPosterImage = $secondExisting['image_path'] ?? null;
        if ($request->boolean('remove_poster_2_image') && $secondPosterImage) {
            Storage::disk('public')->delete($secondPosterImage);
            $secondPosterImage = null;
        }
        if ($request->hasFile('poster_2_image')) {
            if ($secondPosterImage) {
                Storage::disk('public')->delete($secondPosterImage);
            }
            $secondPosterImage = $request->file('poster_2_image')->store('kelas/posters', 'public');
        }
        $secondTitle = trim((string) ($validated['poster_2_title'] ?? ($secondExisting['title'] ?? '')));
        if ($secondPosterImage || $secondTitle !== '') {
            $posters[] = [
                'icon' => $secondExisting['icon'] ?? 'tensi',
                'title' => $secondTitle !== '' ? $secondTitle : 'Poster Edukasi 2',
                'msg' => $secondExisting['msg'] ?? '',
                'points' => $secondExisting['points'] ?? [],
                'image_path' => $secondPosterImage,
            ];
        }

        $article = null;
        if (!empty(trim((string) ($validated['article_title'] ?? ''))) && !empty(trim((string) ($validated['article_text'] ?? '')))) {
            $article = [
                'title' => trim($validated['article_title']),
                'text' => trim($validated['article_text']),
            ];
        }

        $video = null;
        if (!empty(trim((string) ($validated['video_title'] ?? '')))) {
            $video = [
                'title' => trim($validated['video_title']),
                'duration' => trim((string) ($validated['video_duration'] ?? '03:00')),
                'summary' => trim((string) ($validated['video_summary'] ?? '')),
                'embed_url' => $this->normalizeYoutubeEmbedUrl($validated['video_embed_url'] ?? null),
                'fallback_url' => $validated['video_fallback_url'] ?? null,
            ];
        }

        $schedule = array_filter([
            'poster' => trim((string) ($validated['schedule_poster'] ?? '')),
            'article' => trim((string) ($validated['schedule_article'] ?? '')),
            'qna' => trim((string) ($validated['schedule_qna'] ?? '')),
            'video' => trim((string) ($validated['schedule_video'] ?? '')),
        ]);

        $qna = null;
        if (trim((string) ($validated['qna_statement'] ?? '')) !== '' && trim((string) ($validated['qna_fact'] ?? '')) !== '') {
            $qna = [
                'statement' => trim($validated['qna_statement']),
                'correct' => $validated['qna_correct'] ?? 'MITOS',
                'fact' => trim($validated['qna_fact']),
            ];
        }

        // Jika minggu sudah punya steps_config kustom dan admin baru saja mengisi konten komponen yang sebelumnya kosong, otomatis aktifkan
        $stepsConfig = $existingWeek?->steps_config;
        if (is_array($stepsConfig)) {
            $newlyFilled = [
                'poster' => !$existingWeek->hasStepContent('poster') && !empty($posters),
                'article' => !$existingWeek->hasStepContent('article') && !empty($article),
                'qna' => !$existingWeek->hasStepContent('qna') && !empty($qna),
                'video' => !$existingWeek->hasStepContent('video') && !empty($video),
            ];
            foreach ($stepsConfig as &$cfgItem) {
                $k = is_array($cfgItem) ? ($cfgItem['key'] ?? null) : null;
                if ($k && !empty($newlyFilled[$k])) {
                    $cfgItem['enabled'] = true;
                }
            }
            unset($cfgItem);
        }

        return [
            'urutan' => (int) $validated['urutan'],
            'label' => trim($validated['label']),
            'title' => trim($validated['title']),
            'is_warmup' => (bool) ($validated['is_warmup'] ?? false),
            'status' => $validated['status'],
            'version_label' => trim($validated['version_label']),
            'published_at' => $validated['status'] === 'published' ? ($existingWeek?->published_at ?? now()) : null,
            'schedule' => $schedule,
            'steps_config' => $stepsConfig,
            'posters' => $posters,
            'article' => $article,
            'qna' => $qna,
            'video' => $video,
        ];
    }

    private function normalizeYoutubeEmbedUrl(?string $url): ?string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }
        if (preg_match('~(?:youtube\.com/watch\?v=|youtu\.be/|youtube\.com/shorts/)([A-Za-z0-9_-]{11})~', $url, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1];
        }
        return $url;
    }
}
