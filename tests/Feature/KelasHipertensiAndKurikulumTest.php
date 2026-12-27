<?php

namespace Tests\Feature;

use App\Models\KelasMonth;
use App\Models\KelasMonthCompletion;
use App\Models\KelasProgress;
use App\Models\KelasWeek;
use App\Models\MonitoringBulanan;
use App\Models\Puskesmas;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class KelasHipertensiAndKurikulumTest extends TestCase
{
    private Puskesmas $puskesmas;
    private User $admin;
    private User $mahasiswa;
    private User $superadmin;
    private User $pasien;
    private KelasMonth $month1;
    private KelasMonth $month2;
    private KelasWeek $week1;
    private KelasWeek $week2;

    protected function setUp(): void
    {
        parent::setUp();

        $this->buildTestingSchema();

        $this->puskesmas = Puskesmas::create([
            'name' => 'Puskesmas Kalasan',
            'slug' => 'kalasan',
            'mode_pengingat' => 'obat',
            'is_active' => true,
        ]);

        $this->admin = User::create([
            'name' => 'Admin Kalasan',
            'email' => 'admin@test.local',
            'nomor_hp' => '628111111111',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'puskesmas' => 'kalasan',
            'puskesmas_id' => $this->puskesmas->id,
        ]);

        $this->mahasiswa = User::create([
            'name' => 'Mahasiswa Peneliti',
            'email' => 'mhs@test.local',
            'nomor_hp' => '628111111112',
            'password' => bcrypt('password123'),
            'role' => 'mahasiswa',
        ]);

        $this->superadmin = User::create([
            'name' => 'Super Admin',
            'email' => 'sa@test.local',
            'nomor_hp' => '628111111113',
            'password' => bcrypt('password123'),
            'role' => 'superadmin',
        ]);

        $this->pasien = User::create([
            'name' => 'Pasien Intervensi',
            'email' => 'pasien@test.local',
            'nomor_hp' => '628122222221',
            'password' => bcrypt('password123'),
            'role' => 'pasien',
            'puskesmas' => 'kalasan',
            'puskesmas_id' => $this->puskesmas->id,
            'jenis_kelamin' => 'Laki-laki',
            'usia' => 52,
            'kelompok_rct' => 'intervensi',
            'kode_peserta' => 'KF-9001',
        ]);

        $this->month1 = KelasMonth::create([
            'month_number' => 1,
            'label' => 'Bulan 1',
            'title' => 'Membangun Kesadaran',
            'cadence' => '2 Minggu',
            'passing_score' => 60,
            'status' => 'published',
            'version_label' => 'v1.0',
            'published_at' => now(),
            'quiz_questions' => [
                [
                    'key' => 'a1',
                    'question' => 'Bolehkah obat tensi dihentikan saat tidak pusing?',
                    'options' => ['a' => 'Boleh', 'b' => 'Tidak boleh'],
                    'correct' => 'b',
                    'points' => 50,
                ],
                [
                    'key' => 'a2',
                    'question' => 'Berapa target tekanan darah terkontrol?',
                    'options' => ['a' => 'Di bawah 140/90', 'b' => 'Di atas 160/100'],
                    'correct' => 'a',
                    'points' => 50,
                ],
            ],
        ]);

        $this->month2 = KelasMonth::create([
            'month_number' => 2,
            'label' => 'Bulan 2',
            'title' => 'Menimbang Perubahan',
            'cadence' => '2 Minggu',
            'passing_score' => 0,
            'status' => 'published',
            'version_label' => 'v1.0',
            'published_at' => now(),
            'quiz_questions' => [
                [
                    'key' => 'a1',
                    'question' => 'Apakah mengurangi garam membantu tensi?',
                    'options' => ['a' => 'Ya', 'b' => 'Tidak'],
                    'correct' => 'a',
                    'points' => 100,
                ],
            ],
        ]);

        $this->week1 = KelasWeek::create([
            'kelas_month_id' => $this->month1->id,
            'week_code' => 'm1w1',
            'urutan' => 1,
            'label' => 'Minggu ke-1',
            'title' => 'Kenali Hipertensi',
            'is_warmup' => true,
            'status' => 'published',
            'version_label' => 'v1.0',
            'published_at' => now(),
            'posters' => [['title' => 'Poster 1', 'msg' => 'Info tensi', 'points' => ['Cek rutin']]],
            'article' => ['title' => 'Artikel 1', 'text' => 'Isi artikel hipertensi lengkap.'],
            'qna' => ['statement' => 'Tidak pusing berarti normal.', 'correct' => 'MITOS', 'fact' => 'Hipertensi sering tanpa gejala.'],
            'video' => ['title' => 'Video 1', 'duration' => '03:00', 'embed_url' => 'https://www.youtube.com/embed/abcdefghijk'],
        ]);

        $this->week2 = KelasWeek::create([
            'kelas_month_id' => $this->month1->id,
            'week_code' => 'm1w2',
            'urutan' => 2,
            'label' => 'Minggu ke-2',
            'title' => 'Bahaya Komplikasi',
            'is_warmup' => false,
            'status' => 'published',
            'version_label' => 'v1.0',
            'published_at' => now(),
            'posters' => [['title' => 'Poster 2', 'msg' => 'Info organ vital', 'points' => ['Jantung', 'Ginjal']]],
            'qna' => ['statement' => 'Obat tensi merusak ginjal.', 'correct' => 'MITOS', 'fact' => 'Justru melindungi ginjal.'],
        ]);
    }

    private function buildTestingSchema(): void
    {
        Schema::dropAllTables();

        Schema::create('puskesmas', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('mode_pengingat')->default('obat');
            $t->string('wa_konsultasi')->nullable();
            $t->text('alamat')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->unique();
            $t->string('nomor_hp')->nullable();
            $t->string('password')->nullable();
            $t->string('role')->default('pasien');
            $t->string('puskesmas')->nullable();
            $t->unsignedBigInteger('puskesmas_id')->nullable();
            $t->string('jenis_kelamin')->nullable();
            $t->integer('usia')->nullable();
            $t->string('kelompok_rct')->default('umum');
            $t->string('kode_peserta')->nullable();
            $t->string('google_id')->nullable();
            $t->string('avatar')->nullable();
            $t->rememberToken();
            $t->timestamps();
        });

        Schema::create('kelas_months', function (Blueprint $t) {
            $t->id();
            $t->unsignedTinyInteger('month_number')->unique();
            $t->string('label');
            $t->string('title');
            $t->string('cadence')->default('4 Minggu');
            $t->unsignedTinyInteger('passing_score')->default(0);
            $t->string('status')->default('published');
            $t->string('version_label')->default('v1.0');
            $t->timestamp('published_at')->nullable();
            $t->json('quiz_questions')->nullable();
            $t->timestamps();
        });

        Schema::create('kelas_weeks', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('kelas_month_id');
            $t->string('week_code');
            $t->unsignedTinyInteger('urutan');
            $t->string('label');
            $t->string('title');
            $t->boolean('is_warmup')->default(false);
            $t->string('status')->default('published');
            $t->string('version_label')->default('v1.0');
            $t->timestamp('published_at')->nullable();
            $t->json('schedule')->nullable();
            $t->json('steps_config')->nullable();
            $t->json('posters')->nullable();
            $t->json('article')->nullable();
            $t->json('qna')->nullable();
            $t->json('video')->nullable();
            $t->timestamps();
        });

        Schema::create('kelas_progress', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id');
            $t->unsignedBigInteger('kelas_week_id');
            $t->string('step_key');
            $t->string('qna_choice')->nullable();
            $t->timestamp('completed_at')->nullable();
            $t->timestamps();
        });

        Schema::create('kelas_month_completions', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id');
            $t->unsignedBigInteger('kelas_month_id');
            $t->unsignedTinyInteger('score')->default(0);
            $t->unsignedTinyInteger('first_attempt_score')->nullable();
            $t->unsignedSmallInteger('attempt_count')->default(1);
            $t->boolean('passed')->default(true);
            $t->json('answers')->nullable();
            $t->string('bp_summary')->nullable();
            $t->string('eso_summary')->nullable();
            $t->timestamp('completed_at')->nullable();
            $t->timestamps();
        });

        Schema::create('monitoring_bulanan', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id');
            $t->string('periode');
            $t->date('tanggal_pemeriksaan');
            $t->timestamp('tanggal_input')->nullable();
            $t->string('sumber_pengukuran')->nullable();
            $t->unsignedSmallInteger('sistol');
            $t->unsignedSmallInteger('diastol');
            $t->text('obat_digunakan')->nullable();
            $t->text('perubahan_terapi')->nullable();
            $t->string('herbal_status')->default('tidak');
            $t->json('herbal_detail')->nullable();
            $t->string('eso_status')->default('tidak_ada');
            $t->json('eso_symptoms')->nullable();
            $t->string('eso_other')->nullable();
            $t->string('eso_onset')->nullable();
            $t->string('eso_suspected_agent')->nullable();
            $t->text('tindak_lanjut_apoteker')->nullable();
            $t->unsignedBigInteger('tindak_lanjut_by')->nullable();
            $t->timestamp('tindak_lanjut_at')->nullable();
            $t->timestamps();
        });

        Schema::create('catatan_tekanan_darah', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id');
            $t->unsignedBigInteger('pengingat_obat_id')->nullable();
            $t->unsignedSmallInteger('sistol');
            $t->unsignedSmallInteger('diastol');
            $t->string('lokasi_ukur')->nullable();
            $t->string('periode')->nullable();
            $t->string('sumber')->nullable();
            $t->timestamps();
        });

        Schema::create('eso_records', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id');
            $t->string('periode')->nullable();
            $t->date('recorded_date')->nullable();
            $t->boolean('has_complaint')->default(false);
            $t->json('symptoms')->nullable();
            $t->string('other_complaint')->nullable();
            $t->boolean('uses_herbal')->default(false);
            $t->timestamps();
        });

        Schema::create('clinical_audit_logs', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('actor_id')->nullable();
            $t->unsignedBigInteger('subject_user_id')->nullable();
            $t->string('action');
            $t->string('model_type')->nullable();
            $t->unsignedBigInteger('model_id')->nullable();
            $t->json('changes')->nullable();
            $t->timestamps();
        });

        Schema::create('pengingat_obat', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id');
            $t->string('status')->default('aktif');
            $t->timestamps();
        });

        Schema::create('detail_obat_pengingat', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('pengingat_obat_id');
            $t->string('nama_obat')->nullable();
            $t->string('suplemen')->nullable();
            $t->string('jumlah_obat')->nullable();
            $t->string('waktu_minum')->nullable();
            $t->string('status_obat')->default('aktif');
            $t->timestamps();
        });
    }

    private function createBaselineFor(User $user): void
    {
        MonitoringBulanan::create([
            'user_id' => $user->id,
            'periode' => 'baseline',
            'tanggal_pemeriksaan' => now()->toDateString(),
            'tanggal_input' => now(),
            'sumber_pengukuran' => 'mandiri',
            'sistol' => 148,
            'diastol' => 92,
            'herbal_status' => 'tidak',
            'eso_status' => 'tidak_ada',
        ]);
    }

    // =========================================================================
    // POV ADMIN / MAHASISWA / SUPERADMIN — KURIKULUM & DRAG-DROP KOMPONEN
    // =========================================================================

    public function test_three_staff_roles_can_access_kurikulum_pages(): void
    {
        $this->actingAs($this->admin)->get(route('admin.kurikulum.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.kurikulum.weeks', $this->month1))->assertOk();
        $this->actingAs($this->mahasiswa)->get(route('admin.kurikulum.month.edit', $this->month1))->assertOk();
        $this->actingAs($this->superadmin)->get(route('superadmin.kurikulum.weeks', $this->month1))->assertOk();
    }

    public function test_admin_month_validation_rejects_invalid_passing_score_and_duplicate_options(): void
    {
        $res = $this->actingAs($this->admin)->put(route('admin.kurikulum.month.update', $this->month1), [
            'title' => 'Tema Uji',
            'cadence' => '4 Minggu',
            'passing_score' => 90, // lebih besar dari total bobot 40
            'status' => 'published',
            'version_label' => 'v1.1',
            'questions' => [
                [
                    'question' => 'Pertanyaan contoh satu?',
                    'option_a' => 'Jawaban Sama',
                    'option_b' => 'jawaban sama',
                    'correct' => 'a',
                    'points' => 40,
                ],
            ],
        ]);

        $res->assertSessionHasErrors(['passing_score', 'questions.0.option_b']);
    }

    public function test_admin_week_store_rejects_empty_components_and_allows_article_video_only(): void
    {
        // 1. Semua 4 komponen kosong -> harus ditolak
        $this->actingAs($this->admin)->post(route('admin.kurikulum.weeks.store', $this->month1), [
            'urutan' => 3,
            'label' => 'Minggu ke-3',
            'title' => 'Minggu Kosong',
            'status' => 'published',
            'version_label' => 'v1.0',
        ])->assertSessionHasErrors(['poster_title']);

        // 2. Urutan duplikat (urutan = 1 sudah ada) -> ditolak
        $this->actingAs($this->admin)->post(route('admin.kurikulum.weeks.store', $this->month1), [
            'urutan' => 1,
            'label' => 'Minggu Duplikat',
            'title' => 'Judul Duplikat',
            'status' => 'published',
            'version_label' => 'v1.0',
            'article_title' => 'Artikel Saja',
            'article_text' => 'Isi artikel cukup panjang.',
        ])->assertSessionHasErrors(['urutan']);

        // 3. Hanya Artikel + Video (tanpa Poster & tanpa Mitos/Fakta) -> HARUS BERHASIL
        $this->actingAs($this->admin)->post(route('admin.kurikulum.weeks.store', $this->month1), [
            'urutan' => 3,
            'label' => 'Minggu ke-3',
            'title' => 'Pola Fleksibel Artikel dan Video',
            'status' => 'published',
            'version_label' => 'v1.0',
            'article_title' => 'Tips Diet DASH',
            'article_text' => 'Kurangi garam dan perbanyak sayur.',
            'video_title' => 'Video Diet DASH',
            'video_duration' => '04:15',
            'video_embed_url' => 'https://youtu.be/dQw4w9WgXcQ',
        ])->assertRedirect(route('admin.kurikulum.weeks', $this->month1));

        $newWeek = KelasWeek::where('kelas_month_id', $this->month1->id)->where('urutan', 3)->firstOrFail();
        $this->assertEquals(['article', 'video'], $newWeek->requiredSteps());
        $this->assertEquals('https://www.youtube.com/embed/dQw4w9WgXcQ', $newWeek->video['embed_url']);
    }

    public function test_admin_steps_config_drag_drop_validation_and_auto_enable_new_content(): void
    {
        // 1. Aktifkan hanya komponen yang kosong (week2 tidak punya video) -> harus ditolak
        $this->actingAs($this->mahasiswa)->patch(route('admin.kurikulum.weeks.steps-config', $this->month1), [
            'weeks' => [
                $this->week2->id => [
                    'order' => ['video', 'article', 'poster', 'qna'],
                    'enabled' => ['video'],
                ],
            ],
        ])->assertSessionHasErrors(["weeks.{$this->week2->id}.enabled"]);

        // 2. Ubah urutan week1 menjadi Video -> QnA saja (matikan Poster & Artikel) -> BERHASIL
        $this->actingAs($this->superadmin)->patch(route('superadmin.kurikulum.weeks.steps-config', $this->month1), [
            'weeks' => [
                $this->week1->id => [
                    'order' => ['video', 'qna', 'poster', 'article'],
                    'enabled' => ['video', 'qna'],
                ],
                $this->week2->id => [
                    'order' => ['qna', 'poster', 'article', 'video'],
                    'enabled' => ['qna', 'poster'],
                ],
            ],
        ])->assertRedirect(route('superadmin.kurikulum.weeks', $this->month1));

        $this->week1->refresh();
        $this->week2->refresh();
        $this->assertEquals(['video', 'qna'], $this->week1->requiredSteps());
        $this->assertEquals(['qna', 'poster'], $this->week2->requiredSteps());

        // 3. Admin mengisi artikel baru di week2 (yang sebelumnya kosong) -> otomatis diaktifkan di steps_config
        $this->actingAs($this->admin)->put(route('admin.kurikulum.weeks.update', $this->week2), [
            'urutan' => 2,
            'label' => 'Minggu ke-2',
            'title' => 'Bahaya Komplikasi',
            'status' => 'published',
            'version_label' => 'v1.1',
            'poster_title' => 'Poster 2',
            'article_title' => 'Artikel Baru Komplikasi',
            'article_text' => 'Penjelasan lengkap komplikasi hipertensi.',
            'qna_statement' => 'Obat tensi merusak ginjal.',
            'qna_correct' => 'MITOS',
            'qna_fact' => 'Justru melindungi ginjal.',
        ])->assertRedirect(route('admin.kurikulum.weeks', $this->month1));

        $this->week2->refresh();
        $this->assertEquals(['qna', 'poster', 'article'], $this->week2->requiredSteps());
    }

    // =========================================================================
    // POV PASIEN — PROGRES, URUTAN DINAMIS, AUTO-NEXT, BACKWARD-LOCK & EVALUASI
    // =========================================================================

    public function test_pasien_without_baseline_is_redirected_to_data_awal(): void
    {
        $this->actingAs($this->pasien)
            ->get(route('pasien.kelas.index'))
            ->assertRedirect(route('pasien.monitoring.index', ['periode' => 'baseline']));
    }

    public function test_pasien_kontrol_cannot_access_or_complete_kelas(): void
    {
        $kontrol = User::create([
            'name' => 'Pasien Kontrol',
            'email' => 'kontrol@test.local',
            'nomor_hp' => '628122222229',
            'password' => bcrypt('password123'),
            'role' => 'pasien',
            'puskesmas' => 'kalasan',
            'puskesmas_id' => $this->puskesmas->id,
            'jenis_kelamin' => 'Perempuan',
            'usia' => 48,
            'kelompok_rct' => 'kontrol',
            'kode_peserta' => 'KF-9002',
        ]);
        $this->createBaselineFor($kontrol);

        $this->actingAs($kontrol)
            ->get(route('pasien.kelas.index'))
            ->assertOk()
            ->assertViewIs('pasien.kelas-terkunci');

        $this->actingAs($kontrol)
            ->postJson(route('pasien.kelas.step.complete'), [
                'kelas_week_id' => $this->week1->id,
                'step_key' => 'poster',
            ])
            ->assertStatus(403);
    }

    public function test_pasien_progress_respects_custom_admin_order_and_returns_auto_next_url(): void
    {
        $this->createBaselineFor($this->pasien);

        // Admin set urutan Minggu 1 = video -> qna (poster & article dimatikan)
        $this->week1->update([
            'steps_config' => [
                ['key' => 'video', 'enabled' => true],
                ['key' => 'qna', 'enabled' => true],
                ['key' => 'poster', 'enabled' => false],
                ['key' => 'article', 'enabled' => false],
            ],
        ]);

        // 1. Pasien coba lompat ke qna sebelum video selesai -> 403
        $this->actingAs($this->pasien)
            ->postJson(route('pasien.kelas.step.complete'), [
                'kelas_week_id' => $this->week1->id,
                'step_key' => 'qna',
                'qna_choice' => 'MITOS',
            ])
            ->assertStatus(403);

        // 2. Pasien coba tandai poster (nonaktif) -> 422
        $this->actingAs($this->pasien)
            ->postJson(route('pasien.kelas.step.complete'), [
                'kelas_week_id' => $this->week1->id,
                'step_key' => 'poster',
            ])
            ->assertStatus(422);

        // 3. Pasien selesaikan video (langkah 1) -> 200, week belum selesai
        $this->actingAs($this->pasien)
            ->postJson(route('pasien.kelas.step.complete'), [
                'kelas_week_id' => $this->week1->id,
                'step_key' => 'video',
            ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'week_completed' => false,
            ]);

        // 4. Pasien selesaikan qna tanpa qna_choice -> 422
        $this->actingAs($this->pasien)
            ->postJson(route('pasien.kelas.step.complete'), [
                'kelas_week_id' => $this->week1->id,
                'step_key' => 'qna',
            ])
            ->assertStatus(422);

        // 5. Pasien selesaikan qna (langkah terakhir minggu 1) -> 200, week_completed=true, next_url ke Minggu ke-2!
        $this->actingAs($this->pasien)
            ->postJson(route('pasien.kelas.step.complete'), [
                'kelas_week_id' => $this->week1->id,
                'step_key' => 'qna',
                'qna_choice' => 'MITOS',
            ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'step_key' => 'qna',
                'week_completed' => true,
                'next_label' => 'Minggu ke-2',
            ]);

        // 6. Auto-resume: buka /pasien/kelas-hipertensi tanpa query -> otomatis buka Minggu ke-2!
        $this->actingAs($this->pasien)
            ->get(route('pasien.kelas.index'))
            ->assertOk()
            ->assertSee('Bahaya Komplikasi');
    }

    public function test_backward_lock_protection_when_admin_adds_step_to_previous_week(): void
    {
        $this->createBaselineFor($this->pasien);

        // Minggu 1 awalnya hanya Video
        $this->week1->update([
            'steps_config' => [
                ['key' => 'video', 'enabled' => true],
                ['key' => 'poster', 'enabled' => false],
                ['key' => 'article', 'enabled' => false],
                ['key' => 'qna', 'enabled' => false],
            ],
        ]);

        // Pasien selesaikan Minggu 1 & mulai langkah pertama Minggu 2 (poster)
        $this->actingAs($this->pasien)->postJson(route('pasien.kelas.step.complete'), [
            'kelas_week_id' => $this->week1->id,
            'step_key' => 'video',
        ])->assertOk();

        $this->actingAs($this->pasien)->postJson(route('pasien.kelas.step.complete'), [
            'kelas_week_id' => $this->week2->id,
            'step_key' => 'poster',
        ])->assertOk();

        // Admin menambahkan Poster kembali ke Minggu 1
        $this->week1->update([
            'steps_config' => [
                ['key' => 'video', 'enabled' => true],
                ['key' => 'poster', 'enabled' => true],
                ['key' => 'article', 'enabled' => false],
                ['key' => 'qna', 'enabled' => false],
            ],
        ]);

        // Pasien TETAP bisa menyelesaikan langkah berikutnya di Minggu 2 (qna) tanpa terkunci mundur!
        $this->actingAs($this->pasien)->postJson(route('pasien.kelas.step.complete'), [
            'kelas_week_id' => $this->week2->id,
            'step_key' => 'qna',
            'qna_choice' => 'MITOS',
        ])->assertOk()->assertJson([
            'success' => true,
            'week_completed' => true,
            'next_label' => 'Evaluasi Bulan 1',
        ]);
    }

    public function test_pasien_quiz_passing_score_first_attempt_and_sync_to_monitoring(): void
    {
        $this->createBaselineFor($this->pasien);

        // Selesaikan seluruh langkah Minggu 1 & Minggu 2
        foreach ([$this->week1, $this->week2] as $w) {
            foreach ($w->requiredSteps() as $st) {
                KelasProgress::create([
                    'user_id' => $this->pasien->id,
                    'kelas_week_id' => $w->id,
                    'step_key' => $st,
                    'qna_choice' => $st === 'qna' ? 'MITOS' : null,
                    'completed_at' => now(),
                ]);
            }
        }

        // Percobaan 1: Salah semua (skor 0 < passing_score 60) -> passed=false
        $this->actingAs($this->pasien)->postJson(route('pasien.kelas.quiz.submit'), [
            'kelas_month_id' => $this->month1->id,
            'answers' => ['a1' => 'a', 'a2' => 'b'],
            'sistol' => 136,
            'diastol' => 84,
            'recorded_date' => now()->toDateString(),
            'lokasi_ukur' => 'Mandiri di Rumah',
            'eso_status' => 'tidak_ada',
            'herbal_status' => 'tidak',
        ])->assertOk()->assertJson([
            'success' => true,
            'score' => 0,
            'passed' => false,
            'attempt_count' => 1,
        ]);

        // Percobaan 2: Benar semua (skor 100 >= 60) -> passed=true, first_attempt_score tetap 0
        $this->actingAs($this->pasien)->postJson(route('pasien.kelas.quiz.submit'), [
            'kelas_month_id' => $this->month1->id,
            'answers' => ['a1' => 'b', 'a2' => 'a'],
            'sistol' => 132,
            'diastol' => 82,
            'recorded_date' => now()->toDateString(),
            'lokasi_ukur' => 'Mandiri di Rumah',
            'eso_status' => 'ada',
            'herbal_status' => 'ya',
            'symptoms' => ['Batuk kering terus-menerus'],
        ])->assertOk()->assertJson([
            'success' => true,
            'score' => 100,
            'passed' => true,
            'attempt_count' => 2,
            'next_label' => 'Bulan 2',
        ]);

        $comp = KelasMonthCompletion::where('user_id', $this->pasien->id)
            ->where('kelas_month_id', $this->month1->id)
            ->firstOrFail();
        $this->assertEquals(0, $comp->first_attempt_score);
        $this->assertEquals(100, $comp->score);
        $this->assertEquals(2, $comp->attempt_count);
        $this->assertTrue((bool) $comp->passed);

        // Pastikan otomatis sinkron ke MonitoringBulanan bulan_1
        $mon = MonitoringBulanan::where('user_id', $this->pasien->id)
            ->where('periode', 'bulan_1')
            ->firstOrFail();
        $this->assertEquals(132, $mon->sistol);
        $this->assertEquals(82, $mon->diastol);
        $this->assertEquals('ada', $mon->eso_status);
        $this->assertEquals('ya', $mon->herbal_status);
    }

    public function test_draft_week_cannot_be_completed_by_pasien(): void
    {
        $this->createBaselineFor($this->pasien);

        $draftWeek = KelasWeek::create([
            'kelas_month_id' => $this->month1->id,
            'week_code' => 'm1w3_draft',
            'urutan' => 3,
            'label' => 'Minggu ke-3 (Draft)',
            'title' => 'Materi Draft',
            'status' => 'draft',
            'version_label' => 'v1.0',
            'posters' => [['title' => 'Poster Draft']],
        ]);

        $this->actingAs($this->pasien)
            ->postJson(route('pasien.kelas.step.complete'), [
                'kelas_week_id' => $draftWeek->id,
                'step_key' => 'poster',
            ])
            ->assertStatus(403);
    }

    public function test_single_component_week_completes_in_one_step(): void
    {
        $this->createBaselineFor($this->pasien);

        $this->week1->update([
            'steps_config' => [
                ['key' => 'article', 'enabled' => true],
                ['key' => 'poster', 'enabled' => false],
                ['key' => 'qna', 'enabled' => false],
                ['key' => 'video', 'enabled' => false],
            ],
        ]);

        $this->actingAs($this->pasien)
            ->postJson(route('pasien.kelas.step.complete'), [
                'kelas_week_id' => $this->week1->id,
                'step_key' => 'article',
            ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'step_key' => 'article',
                'week_completed' => true,
                'next_label' => 'Minggu ke-2',
            ]);
    }

    public function test_smart_landing_redirects_pasien_by_phase(): void
    {
        // 1. Belum ada Data Awal -> arahkan ke Monitoring Baseline
        $this->assertStringContainsString('periode=baseline', $this->pasien->pasienLandingUrl());

        // 2. Sudah ada Data Awal, masih dalam progres kelas -> arahkan ke Kelas Hipertensi
        $this->createBaselineFor($this->pasien);
        $this->assertEquals(route('pasien.kelas.index'), $this->pasien->pasienLandingUrl());

        // 3. Sudah lulus seluruh bulan published (month1 & month2) -> arahkan ke Dashboard
        KelasMonthCompletion::create([
            'user_id' => $this->pasien->id,
            'kelas_month_id' => $this->month1->id,
            'score' => 100,
            'passed' => true,
            'completed_at' => now(),
        ]);
        KelasMonthCompletion::create([
            'user_id' => $this->pasien->id,
            'kelas_month_id' => $this->month2->id,
            'score' => 100,
            'passed' => true,
            'completed_at' => now(),
        ]);
        $this->assertEquals(route('pasien.dashboard'), $this->pasien->pasienLandingUrl());
    }

    public function test_unified_clinical_alert_ignores_backdated_exam_date_when_recently_input(): void
    {
        // Pasien menginput Data Awal HARI INI, tetapi memilih tanggal pemeriksaan 61 hari lalu (TD normal 116/89)
        $this->actingAs($this->pasien)->post(route('pasien.monitoring.store'), [
            'periode' => 'baseline',
            'tanggal_pemeriksaan' => now()->subDays(61)->toDateString(),
            'sumber_pengukuran' => 'mandiri',
            'sistol' => 116,
            'diastol' => 89,
            'herbal_status' => 'tidak',
            'eso_status' => 'tidak_ada',
        ])->assertRedirect(route('pasien.kelas.index'));

        // Baik untuk pasien maupun admin, alert "61 hari tidak input" TIDAK boleh muncul!
        $this->assertNull($this->pasien->clinicalStatusAlert('pasien'));
        $this->assertNull($this->pasien->clinicalStatusAlert('staff'));

        // Jika memang tanggal_input & updated_at > 30 hari lalu -> alert pasif MUNCUL
        MonitoringBulanan::where('user_id', $this->pasien->id)->update(['tanggal_input' => now()->subDays(45)]);
        \App\Models\CatatanTekananDarah::where('user_id', $this->pasien->id)->update(['updated_at' => now()->subDays(45)]);

        $pasienAlert = $this->pasien->clinicalStatusAlert('pasien');
        $staffAlert = $this->pasien->clinicalStatusAlert('staff');
        $this->assertEquals('alert-warning', $pasienAlert['class']);
        $this->assertStringContainsString('45 hari', $pasienAlert['message']);
        $this->assertEquals('alert-warning', $staffAlert['class']);
    }

    public function test_rct_isolation_and_spss_exports_never_mix_umum_with_riset_filter(): void
    {
        // Buat 3 pasien: Intervensi ($this->pasien), Kontrol, dan Umum (di luar penelitian)
        $kontrol = User::create([
            'name' => 'Responden Kontrol',
            'email' => 'r.kontrol@test.local',
            'nomor_hp' => '628133333331',
            'password' => bcrypt('password123'),
            'role' => 'pasien',
            'puskesmas' => 'kalasan',
            'puskesmas_id' => $this->puskesmas->id,
            'jenis_kelamin' => 'Perempuan',
            'usia' => 50,
            'kelompok_rct' => 'kontrol',
            'kode_peserta' => 'KF-RCT2',
        ]);

        $umum = User::create([
            'name' => 'Masyarakat Umum',
            'email' => 'r.umum@test.local',
            'nomor_hp' => '628133333332',
            'password' => bcrypt('password123'),
            'role' => 'pasien',
            'puskesmas' => 'kalasan',
            'puskesmas_id' => $this->puskesmas->id,
            'jenis_kelamin' => 'Laki-laki',
            'usia' => 44,
            'kelompok_rct' => 'umum',
            'kode_peserta' => 'KF-UMUM',
        ]);

        $this->createBaselineFor($this->pasien);
        $this->createBaselineFor($kontrol);
        $this->createBaselineFor($umum);

        // 1. Pasien Kontrol: preview publik /kelas-hipertensi diarahkan ke kelas terkunci, landing URL ke dashboard (bukan kelas)
        $this->actingAs($kontrol)->get('/kelas-hipertensi')->assertRedirect(route('pasien.kelas.index'));
        $this->assertEquals(route('pasien.dashboard'), $kontrol->pasienLandingUrl());
        $this->actingAs($kontrol)->get(route('pasien.monitoring.index'))->assertOk();
        $this->actingAs($kontrol)->get(route('pasien.rapor.index'))->assertOk();

        // 2. Pasien Umum: tetap bisa akses penuh Kelas Hipertensi
        $this->actingAs($umum)->get(route('pasien.kelas.index'))->assertOk()->assertViewIs('pasien.kelas-hipertensi');

        // 3. Filter kelompok_rct=riset di Status Kelas & CSV Wide SPSS: HANYA Intervensi + Kontrol, ZERO Umum!
        $this->actingAs($this->mahasiswa)
            ->get(route('admin.riset.status-kelas', ['kelompok_rct' => 'riset']))
            ->assertOk()
            ->assertSee('KF-9001')
            ->assertSee('KF-RCT2')
            ->assertDontSee('KF-UMUM');

        $wideCsv = $this->actingAs($this->mahasiswa)
            ->get(route('admin.riset.export.wide', ['kelompok_rct' => 'riset']))
            ->assertOk()
            ->streamedContent();

        $this->assertStringContainsString('KF-9001', $wideCsv);
        $this->assertStringContainsString('KF-RCT2', $wideCsv);
        $this->assertStringNotContainsString('KF-UMUM', $wideCsv);

        $monCsv = $this->actingAs($this->mahasiswa)
            ->get(route('admin.riset.export.monitoring', ['kelompok_rct' => 'riset']))
            ->assertOk()
            ->streamedContent();

        $this->assertStringContainsString('KF-9001', $monCsv);
        $this->assertStringContainsString('KF-RCT2', $monCsv);
        $this->assertStringNotContainsString('KF-UMUM', $monCsv);

        // 4. Perubahan RCT via updateRct: ubah Umum -> Kontrol langsung mengunci kelas & tercatat di Audit Log
        $this->actingAs($this->admin)->patch(route('admin.pasien.update-rct', $umum->id), [
            'kode_peserta' => 'KF-UMUM',
            'kelompok_rct' => 'kontrol',
        ])->assertRedirect(route('admin.pasienDetail', $umum->id));

        $umum->refresh();
        $this->assertFalse($umum->canAccessKelas());
        $this->actingAs($umum)->get(route('pasien.kelas.index'))->assertViewIs('pasien.kelas-terkunci');
        $this->assertDatabaseHas('clinical_audit_logs', [
            'subject_user_id' => $umum->id,
            'action' => 'update_rct',
        ]);
    }

    public function test_staff_monitoring_crud_and_pasien_complete_12_months_view(): void
    {
        // 1. Staff (Admin) menambah Data Awal & Bulan 1 pasien via staffStore -> tercatat di DB & Audit Log
        $this->actingAs($this->admin)->post(route('admin.pasien.monitoring.store', $this->pasien->id), [
            'periode' => 'baseline',
            'tanggal_pemeriksaan' => now()->subMonths(12)->toDateString(),
            'sumber_pengukuran' => 'puskesmas',
            'sistol' => 150,
            'diastol' => 92,
            'herbal_status' => 'tidak',
            'eso_status' => 'tidak_ada',
        ])->assertRedirect();

        $this->assertDatabaseHas('monitoring_bulanan', [
            'user_id' => $this->pasien->id,
            'periode' => 'baseline',
            'sistol' => 150,
        ]);
        $this->assertDatabaseHas('clinical_audit_logs', [
            'subject_user_id' => $this->pasien->id,
            'action' => 'staff_create_monitoring',
        ]);

        // 2. Staff (Mahasiswa) menghapus data monitoring -> terhapus & tercatat di Audit Log
        $mon = MonitoringBulanan::where('user_id', $this->pasien->id)->where('periode', 'baseline')->firstOrFail();
        $this->actingAs($this->mahasiswa)
            ->delete(route('admin.monitoring.destroy', $mon->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('monitoring_bulanan', ['id' => $mon->id]);
        $this->assertDatabaseHas('clinical_audit_logs', [
            'subject_user_id' => $this->pasien->id,
            'action' => 'staff_delete_monitoring',
        ]);

        // 3. Isi penuh Data Awal + Bulan 1..12 -> /pasien/monitoring menampilkan ringkasan "Pemantauan 12 Bulan Lengkap" (12 / 12 Bulan, bukan 13/12!)
        foreach (array_keys(MonitoringBulanan::PERIODES) as $pKey) {
            MonitoringBulanan::create([
                'user_id' => $this->pasien->id,
                'periode' => $pKey,
                'tanggal_pemeriksaan' => now()->toDateString(),
                'tanggal_input' => now(),
                'sumber_pengukuran' => 'mandiri',
                'sistol' => 126,
                'diastol' => 80,
                'herbal_status' => 'tidak',
                'eso_status' => 'tidak_ada',
            ]);
        }

        $this->actingAs($this->pasien)
            ->get(route('pasien.monitoring.index'))
            ->assertOk()
            ->assertSee('Pemantauan 12 Bulan Lengkap')
            ->assertSee('12 / 12 Bulan')
            ->assertDontSee('13/12');

        // 4. Pastikan halaman v1 pasien (dashboard, tekanan-darah, obat, konsultasi) semua render 200 OK
        $this->actingAs($this->pasien)->get(route('pasien.dashboard'))->assertOk();
        $this->actingAs($this->pasien)->get(route('pasien.tekanan-darah'))->assertOk();
        $this->actingAs($this->pasien)->get(route('pasien.obat'))->assertOk();
        $this->actingAs($this->pasien)->get(route('pasien.konsultasi'))->assertOk();
    }
}
