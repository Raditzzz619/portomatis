<?php

namespace App\Http\Controllers;

use App\Models\PublishedPortfolio;
use App\Models\BuilderPortfolio;
use App\Services\PortfolioInsights;
use App\Services\PortfolioPdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BuilderController extends Controller
{
    public const TEMPLATES = [
        'graphic' => [
            'name' => 'Creative Designer', 'description' => 'Editorial terracotta dan krem untuk filosofi, proses kreatif, serta karya desain.',
            'category' => 'Desain & branding', 'headline' => 'Visual yang punya cerita.',
            'role_label' => 'Bidang kreatif', 'role_placeholder' => 'Contoh: Brand & Visual Designer',
            'details_heading' => 'Arah kreatif', 'project_heading' => 'Selected Creative Work',
            'project_label' => 'Karya desain', 'experience_heading' => 'Pengalaman kreatif',
            'education_heading' => 'Pendidikan desain', 'skills_heading' => 'Keahlian desain',
            'project_prompt' => 'Jelaskan brief, konsep visual, proses eksplorasi, dan hasil desain.',
            'details' => [
                'philosophy' => ['label' => 'Filosofi desain', 'placeholder' => 'Prinsip yang mendasari keputusan visual Anda...', 'multiline' => true],
                'process' => ['label' => 'Proses kreatif', 'placeholder' => 'Contoh: riset, eksplorasi, prototipe, penyempurnaan'],
            ],
        ],
        'product' => [
            'name' => 'Social Media Manager', 'description' => 'Editorial terang untuk layanan sosial media, kanal, dan studi kasus kampanye.',
            'category' => 'Social media & campaign', 'headline' => 'Cerita brand, jadi percakapan.',
            'role_label' => 'Spesialisasi', 'role_placeholder' => 'Contoh: Social Media Manager',
            'details_heading' => 'Profil & jangkauan', 'project_heading' => 'Kampanye & case study',
            'project_label' => 'Kampanye / studi kasus', 'experience_heading' => 'Pengalaman mengelola brand',
            'education_heading' => 'Pendidikan & sertifikasi', 'skills_heading' => 'Layanan & keahlian',
            'project_prompt' => 'Ceritakan tujuan brand, strategi konten, platform, kontribusi Anda, dan hasil kampanye.',
            'details' => [
                'platforms' => ['label' => 'Platform utama', 'placeholder' => 'Contoh: Instagram, TikTok, LinkedIn'],
                'audience' => ['label' => 'Audiens / industri', 'placeholder' => 'Contoh: lifestyle, UMKM, beauty'],
                'growth' => ['label' => 'Sorotan hasil', 'placeholder' => 'Contoh: engagement naik 35% dalam 3 bulan'],
            ],
        ],
        'data' => [
            'name' => 'Social Media Manager — Dark Studio', 'description' => 'Nuansa gelap untuk strategi konten, performa kampanye, dan rate card.',
            'category' => 'Campaign & analytics', 'headline' => 'Strategi yang terlihat hasilnya.',
            'role_label' => 'Peran social media', 'role_placeholder' => 'Contoh: Social Media Strategist',
            'details_heading' => 'Layanan & performa', 'project_heading' => 'Campaign showcase',
            'project_label' => 'Kampanye / hasil', 'experience_heading' => 'Klien & pengalaman',
            'education_heading' => 'Kualifikasi', 'skills_heading' => 'Layanan social media',
            'project_prompt' => 'Tampilkan tantangan kampanye, strategi, metrik performa, dan dampaknya.',
            'details' => [
                'services' => ['label' => 'Layanan utama', 'placeholder' => 'Contoh: strategi konten, iklan, community management'],
                'metrics' => ['label' => 'Metrik unggulan', 'placeholder' => 'Contoh: 2,4 juta reach, 18% pertumbuhan audiens'],
                'rate_card' => ['label' => 'Paket / rate card', 'placeholder' => 'Contoh: strategi bulanan, produksi konten'],
            ],
        ],
        'modern' => [
            'name' => 'Creative Strategist', 'description' => 'Portfolio merah dan beige untuk filosofi, perjalanan, dan proyek pilihan.',
            'category' => 'Strategi & direction', 'headline' => 'Ide kuat. Dampak nyata.',
            'role_label' => 'Peran kreatif', 'role_placeholder' => 'Contoh: Creative Strategist',
            'details_heading' => 'Cerita & pendekatan', 'project_heading' => 'Proyek pilihan',
            'project_label' => 'Proyek kreatif', 'experience_heading' => 'Perjalanan profesional',
            'education_heading' => 'Pendidikan & pelatihan', 'skills_heading' => 'Kompetensi utama',
            'project_prompt' => 'Jelaskan ide, pendekatan kreatif, kolaborasi, dan perubahan yang dihasilkan.',
            'details' => [
                'philosophy' => ['label' => 'Filosofi / pendekatan', 'placeholder' => 'Cara Anda mengubah ide menjadi pengalaman...', 'multiline' => true],
                'goals' => ['label' => 'Tujuan berikutnya', 'placeholder' => 'Jenis tantangan atau kolaborasi yang ingin Anda capai...', 'multiline' => true],
            ],
        ],
        'web' => [
            'name' => 'Web Developer', 'description' => 'Portfolio developer gelap dengan teknologi, statistik, dan proyek digital.',
            'category' => 'Web & software', 'headline' => 'Membangun produk digital.',
            'role_label' => 'Peran teknologi', 'role_placeholder' => 'Contoh: Full-stack Web Developer',
            'details_heading' => 'Teknologi & dampak', 'project_heading' => 'Featured projects',
            'project_label' => 'Website / aplikasi', 'experience_heading' => 'Pengalaman engineering',
            'education_heading' => 'Pendidikan teknologi', 'skills_heading' => 'Tech stack',
            'project_prompt' => 'Sebutkan masalah yang diselesaikan, stack, peran Anda, dan hasil implementasi.',
            'details' => [
                'stack' => ['label' => 'Teknologi utama', 'placeholder' => 'Contoh: Laravel, React, PostgreSQL, AWS'],
                'experience_years' => ['label' => 'Lama pengalaman', 'placeholder' => 'Contoh: 4+ tahun'],
                'impact' => ['label' => 'Sorotan kontribusi', 'placeholder' => 'Contoh: 50+ proyek, waktu muat 2x lebih cepat'],
            ],
        ],
        'photography' => [
            'name' => 'Graphic Designer — Gold CV', 'description' => 'Gaya resume interaktif dengan profil, spesialisasi, pengalaman, dan karya.',
            'category' => 'Resume visual', 'headline' => 'Desain dengan tujuan.',
            'role_label' => 'Profesi / spesialisasi', 'role_placeholder' => 'Contoh: Graphic Designer & Illustrator',
            'details_heading' => 'Ringkasan profesional', 'project_heading' => 'Portfolio karya',
            'project_label' => 'Karya / spesialisasi', 'experience_heading' => 'Riwayat kerja',
            'education_heading' => 'Pendidikan & sertifikasi', 'skills_heading' => 'Software & keahlian',
            'project_prompt' => 'Jelaskan jenis karya, medium, kebutuhan klien, dan kontribusi Anda.',
            'details' => [
                'specialties' => ['label' => 'Spesialisasi', 'placeholder' => 'Contoh: branding, editorial, ilustrasi'],
                'experience_years' => ['label' => 'Pengalaman', 'placeholder' => 'Contoh: 8 tahun'],
                'clients' => ['label' => 'Klien / pencapaian', 'placeholder' => 'Contoh: 40+ klien, 120 proyek selesai'],
            ],
        ],
        'android' => [
            'name' => 'Creative Portfolio — Olive', 'description' => 'Presentasi kreatif bernuansa olive untuk intro, keahlian personal, dan proyek.',
            'category' => 'Creative presentation', 'headline' => 'Karya dengan karakter.',
            'role_label' => 'Peran kreatif', 'role_placeholder' => 'Contoh: Creative Designer',
            'details_heading' => 'Tentang pendekatan saya', 'project_heading' => 'Selected projects',
            'project_label' => 'Proyek pilihan', 'experience_heading' => 'Pengalaman',
            'education_heading' => 'Pendidikan', 'skills_heading' => 'Keahlian personal',
            'project_prompt' => 'Ceritakan ide, proses, kolaborasi, dan detail yang membuat karya ini khas.',
            'details' => [
                'introduction' => ['label' => 'Perkenalan singkat', 'placeholder' => 'Ceritakan cara Anda melihat dan mengerjakan karya...', 'multiline' => true],
                'strengths' => ['label' => 'Kekuatan utama', 'placeholder' => 'Contoh: storytelling, art direction, kolaborasi'],
            ],
        ],
        'tech' => [
            'name' => 'Designer CV — Yellow Accent', 'description' => 'Resume dua kolom dengan ringkasan, software, pendidikan, dan pengalaman.',
            'category' => 'CV & resume kreatif', 'headline' => 'Keahlian. Pengalaman. Karya.',
            'role_label' => 'Profesi', 'role_placeholder' => 'Contoh: Graphic Designer',
            'details_heading' => 'Ringkasan & referensi', 'project_heading' => 'Portfolio',
            'project_label' => 'Proyek / karya', 'experience_heading' => 'Pengalaman kerja',
            'education_heading' => 'Pendidikan', 'skills_heading' => 'Software & tools',
            'project_prompt' => 'Ringkas jenis proyek, tanggung jawab, software, dan hasil pekerjaan Anda.',
            'details' => [
                'software' => ['label' => 'Software yang dikuasai', 'placeholder' => 'Contoh: Photoshop, Illustrator, InDesign'],
                'expertise' => ['label' => 'Keahlian utama', 'placeholder' => 'Contoh: layout, branding, digital design'],
                'references' => ['label' => 'Referensi profesional', 'placeholder' => 'Nama dan peran pemberi referensi (opsional)'],
            ],
        ],
        'minimalist' => [
            'name' => 'Architecture Portfolio', 'description' => 'Portfolio arsitektur monokrom untuk filosofi ruang, proyek, dan visi desain.',
            'category' => 'Arsitektur & ruang', 'headline' => 'Ruang yang punya makna.',
            'role_label' => 'Profesi arsitektur', 'role_placeholder' => 'Contoh: Architect / Interior Designer',
            'details_heading' => 'Filosofi & visi desain', 'project_heading' => 'Selected architecture projects',
            'project_label' => 'Proyek arsitektur', 'experience_heading' => 'Pengalaman profesional',
            'education_heading' => 'Pendidikan arsitektur', 'skills_heading' => 'Bidang & perangkat',
            'project_prompt' => 'Jelaskan tapak, kebutuhan, konsep ruang, material, peran, dan hasil rancangan.',
            'details' => [
                'philosophy' => ['label' => 'Filosofi desain', 'placeholder' => 'Prinsip ruang, material, atau keberlanjutan yang Anda pegang...', 'multiline' => true],
                'project_types' => ['label' => 'Tipologi proyek', 'placeholder' => 'Contoh: hunian, komersial, hospitality, interior'],
                'vision' => ['label' => 'Visi ke depan', 'placeholder' => 'Jenis ruang atau tantangan yang ingin Anda rancang...', 'multiline' => true],
            ],
        ],
    ];

    public const STEPS = [
        'template' => 'Pilih template',
        'personal' => 'Info pribadi',
        'experience' => 'Pendidikan & pengalaman',
        'projects' => 'Keahlian & proyek',
        'preview' => 'Pratinjau & selesai',
    ];

    public function index()
    {
        return redirect()->route('builder.step', 'template');
    }

    public function startNew(Request $request)
    {
        $request->session()->forget('builder');
        $request->session()->forget(['_old_input', 'errors']);
        $request->session()->put('builder.draft', ['template' => 'minimalist']);
        $this->persist($request, ['template' => 'minimalist']);

        return redirect()->route('builder.step', 'template')
            ->with('notice', 'Portofolio baru siap dibuat. Pilih template, lalu isi data Anda.');
    }

    public function step(Request $request, string $step)
    {
        abort_unless(array_key_exists($step, self::STEPS), 404);
        $this->restore($request);
        $draft = $request->session()->get('builder.draft', ['template' => 'minimalist']);
        if ($step === 'preview' && empty($draft['personal']['name'])) {
            return redirect()->route('builder.step', 'personal')->with('notice', 'Isi nama dan profesi Anda terlebih dahulu.');
        }

        if ($step === 'preview') {
            $this->persist($request, $draft, true);
        }

        return response()->view('builder', [
            'step' => $step,
            'steps' => self::STEPS,
            'draft' => $draft,
            'shareUrl' => $request->session()->get('builder.share_url'),
            'insights' => app(PortfolioInsights::class)->analyze($draft),
            // MySQL can carry the full JSON into filesort even when selecting a name from it.
            'savedPortfolios' => $request->user()->portfolios()
                ->get(['id', 'content->personal->name as name', 'updated_at'])
                ->sortBy([['updated_at', 'desc'], ['id', 'desc']])->values(),
        ])->header('Cache-Control', 'private, no-store');
    }

    public function save(Request $request, string $step)
    {
        abort_unless(in_array($step, ['template', 'personal', 'experience', 'projects'], true), 404);
        $this->restore($request);
        $url = ['nullable', 'url:http,https', 'max:2048'];
        $template = $request->session()->get('builder.draft.template', 'minimalist');
        $detailKeys = array_keys(self::TEMPLATES[$template]['details']);
        $rules = match ($step) {
            'template' => ['template' => ['required', Rule::in(array_keys(self::TEMPLATES))]],
            'personal' => [
                'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'remove_photo' => 'sometimes|boolean',
                'personal' => 'required|array:name,role,bio,email,phone,location,website,linkedin,details',
                'personal.name' => 'required|string|max:100',
                'personal.role' => 'required|string|max:120',
                'personal.bio' => 'nullable|string|max:2000',
                'personal.email' => 'nullable|email|max:255',
                'personal.phone' => 'nullable|string|max:40',
                'personal.location' => 'nullable|string|max:120',
                'personal.website' => $url,
                'personal.linkedin' => $url,
                'personal.details' => ['nullable', 'array:'.implode(',', $detailKeys)],
                'personal.details.*' => 'nullable|string|max:500',
            ],
            'experience' => [
                'education' => 'sometimes|array|max:20',
                'education.*' => 'array:school,degree,period',
                'education.*.school' => 'nullable|string|max:180',
                'education.*.degree' => 'nullable|string|max:180',
                'education.*.period' => 'nullable|string|max:80',
                'experience' => 'sometimes|array|max:20',
                'experience.*' => 'array:company,role,period,description',
                'experience.*.company' => 'nullable|string|max:180',
                'experience.*.role' => 'nullable|string|max:180',
                'experience.*.period' => 'nullable|string|max:80',
                'experience.*.description' => 'nullable|string|max:2000',
            ],
            'projects' => [
                'skills' => 'nullable|string|max:1000',
                'projects' => 'sometimes|array|max:20',
                'projects.*' => 'array:title,description,url',
                'projects.*.title' => 'nullable|string|max:180',
                'projects.*.description' => 'nullable|string|max:2000',
                'projects.*.url' => $url,
            ],
        };
        $data = $request->validate($rules);
        if ($step === 'personal') {
            $photo = $request->session()->get('builder.draft.personal.photo');
            if ($request->boolean('remove_photo')) {
                $photo = null;
            }
            if ($request->hasFile('profile_photo')) {
                $file = $request->file('profile_photo');
                $photo = 'data:'.$file->getMimeType().';base64,'.base64_encode(file_get_contents($file->getRealPath()));
            }
            if ($photo) {
                $data['personal']['photo'] = $photo;
            }
            unset($data['profile_photo'], $data['remove_photo']);
        }
        if ($step === 'experience') {
            $data['education'] = $this->rows($data['education'] ?? [], 'school', 'education');
            $data['experience'] = $this->rows($data['experience'] ?? [], 'company', 'experience');
        }
        if ($step === 'projects') {
            $data['projects'] = $this->rows($data['projects'] ?? [], 'title', 'projects');
            $data['skills'] = array_values(array_unique(array_filter(array_map('trim', explode(',', $data['skills'] ?? '')))));
        }
        $draft = array_replace($request->session()->get('builder.draft', ['template' => 'minimalist']), $data);
        $request->session()->put('builder.draft', $draft);
        $this->persist($request, $draft, $step === 'projects' && !empty($draft['personal']['name']));
        // A public link remains a snapshot; editing a draft never changes it implicitly.
        $request->session()->forget('builder.share_url');
        $order = array_keys(self::STEPS);
        $next = $order[array_search($step, $order, true) + 1];
        if ($step === 'template' && !empty($draft['personal']['name']) && !empty($draft['personal']['role'])) {
            $next = 'preview';
        }

        return redirect()->route('builder.step', $next)->with('notice', 'Draft berhasil disimpan.');
    }

    private function rows(array $rows, string $required, string $group): array
    {
        $result = [];
        foreach ($rows as $index => $row) {
            if (!array_filter($row, fn ($value) => $value !== null && trim($value) !== '')) {
                continue;
            }
            if (empty(trim($row[$required] ?? ''))) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    "$group.$index.$required" => 'Lengkapi nama pada entri ini atau hapus entri yang tidak digunakan.',
                ]);
            }
            $result[] = $row;
        }

        return $result;
    }

    private function draft(Request $request): array
    {
        $this->restore($request);
        $draft = $request->session()->get('builder.draft', []);
        abort_if(empty($draft['personal']['name']), 422, 'Lengkapi info pribadi terlebih dahulu.');

        return $draft;
    }

    public function download(Request $request)
    {
        $draft = $this->draft($request);
        $html = view('builder.portfolio', ['draft' => $draft])->render();
        $filename = (Str::slug($draft['personal']['name']) ?: 'portofolio').'-portofolio.html';

        return response($html)->header('Content-Type', 'text/html; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="'.$filename.'"');
    }

    public function pdf(Request $request, PortfolioPdf $pdf)
    {
        return $this->pdfResponse($request, $pdf, 'inline');
    }

    public function downloadPdf(Request $request, PortfolioPdf $pdf)
    {
        return $this->pdfResponse($request, $pdf, 'attachment');
    }

    private function pdfResponse(Request $request, PortfolioPdf $pdf, string $disposition)
    {
        $draft = $this->draft($request);
        $filename = (Str::slug($draft['personal']['name']) ?: 'portofolio').'-portofolio.pdf';

        return response($pdf->render($draft))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', $disposition.'; filename="'.$filename.'"')
            ->header('Cache-Control', 'private, no-store')
            ->header('X-Content-Type-Options', 'nosniff');
    }

    public function publish(Request $request)
    {
        $draft = $this->draft($request);
        $token = $request->session()->get('builder.published_token', (string) Str::uuid());
        PublishedPortfolio::updateOrCreate(['token' => $token], ['content' => $draft]);
        $request->session()->put('builder.published_token', $token);
        $request->session()->put('builder.share_url', route('builder.public', $token));
        $portfolio = $this->persist($request, $draft, true);
        $portfolio->update(['published_token' => $token]);

        return redirect()->route('builder.step', 'preview')->with('notice', 'Portofolio dipublikasikan. Tautan publik siap dibagikan.');
    }

    public function show(string $token)
    {
        $portfolio = PublishedPortfolio::where('token', $token)->firstOrFail();

        return response()->view('builder.portfolio', ['draft' => $portfolio->content])
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function resume(Request $request, string $portfolio)
    {
        $record = $request->user()->portfolios()->findOrFail($portfolio);
        $request->session()->forget('builder');
        $this->loadRecord($request, $record);

        return redirect()->route('builder.step', empty($record->content['personal']['name']) ? 'template' : 'preview');
    }

    private function restore(Request $request): void
    {
        if (!$request->session()->has('builder.draft')) {
            // Sort only IDs, then fetch the full draft without sorting its content.
            $id = $request->user()->portfolios()->latest('updated_at')->latest('id')->value('id');
            $record = $id ? $request->user()->portfolios()->find($id) : null;
            if ($record) {
                $this->loadRecord($request, $record);
            }
        }
    }

    private function loadRecord(Request $request, BuilderPortfolio $record): void
    {
        $request->session()->put('builder.portfolio_id', $record->id);
        $request->session()->put('builder.draft', $record->content);
        if ($record->published_token) {
            $request->session()->put('builder.published_token', $record->published_token);
            $request->session()->put('builder.share_url', route('builder.public', $record->published_token));
        }
    }

    private function persist(Request $request, array $draft, bool $complete = false): BuilderPortfolio
    {
        // Scope every draft lookup to its owner, including IDs from an older session.
        $record = $request->user()->portfolios()->find($request->session()->get('builder.portfolio_id'));
        if (!$record) {
            $record = $request->user()->portfolios()->make();
        }
        $record->content = $draft;
        if ($complete && !$record->completed_at) {
            $record->completed_at = now();
        }
        $record->save();
        $request->session()->put('builder.portfolio_id', $record->id);

        return $record;
    }
}
