<?php

namespace Tests\Feature;

use App\Models\PublishedPortfolio;
use Tests\Concerns\AuthenticatedBuilder;
use Tests\TestCase;

class BuilderTest extends TestCase
{
    use AuthenticatedBuilder;

    public function test_starting_new_clears_previous_draft_and_keeps_published_portfolio(): void
    {
        $draft = [
            'template' => 'tech',
            'personal' => ['name' => 'Ayu Lama', 'role' => 'Designer'],
            'education' => [['school' => 'Sekolah Lama']],
            'experience' => [['company' => 'Studio Lama']],
            'skills' => ['Figma'],
            'projects' => [['title' => 'Proyek Lama']],
        ];
        $this->withSession(['builder.draft' => $draft])->post('/builder/publish')->assertRedirect('/builder/preview');
        $previousToken = PublishedPortfolio::firstOrFail()->token;
        $this->get('/')->assertOk()->assertSee(route('builder.new'));
        $this->post('/builder/new')->assertRedirect('/builder/template')
            ->assertSessionHas('builder.draft', ['template' => 'minimalist'])
            ->assertSessionMissing('builder.share_url')
            ->assertSessionMissing('builder.published_token');
        $this->post('/builder/template', ['template' => 'web'])->assertRedirect('/builder/personal');
        $this->get('/builder/personal')->assertOk()->assertViewHas('draft', ['template' => 'web']);
        $this->get('/builder/preview')->assertRedirect('/builder/personal');
        $this->get('/p/'.$previousToken)->assertOk()->assertSee('Ayu Lama');
        $this->post('/builder/personal', ['personal' => ['name' => 'Budi Baru', 'role' => 'Developer']]);
        $this->post('/builder/publish')->assertRedirect('/builder/preview');
        $this->assertDatabaseCount('published_portfolios', 2);
        $this->get('/p/'.$previousToken)->assertSee('Ayu Lama')->assertDontSee('Budi Baru');
    }

    public function test_switching_templates_preserves_all_data_and_returns_to_preview(): void
    {
        $draft = [
            'template' => 'minimalist',
            'personal' => ['name' => 'Ayu', 'role' => 'Designer', 'photo' => 'data:image/png;base64,test'],
            'education' => [['school' => 'Universitas Indonesia', 'degree' => 'Desain']],
            'experience' => [['company' => 'Studio Kreatif', 'role' => 'Designer']],
            'skills' => ['Figma'],
            'projects' => [['title' => 'Aplikasi Ruang']],
        ];
        foreach (array_keys(\App\Http\Controllers\BuilderController::TEMPLATES) as $template) {
            $this->withSession(['builder.draft' => $draft])
                ->post('/builder/template', ['template' => $template])
                ->assertRedirect('/builder/preview')
                ->assertSessionHas('builder.draft', array_replace($draft, ['template' => $template]));
            $this->get('/builder/preview')->assertOk()
                ->assertSee('theme-'.$template)
                ->assertSee('Ayu')
                ->assertSee('Aplikasi Ruang')
                ->assertSee('Universitas Indonesia')
                ->assertSee('Studio Kreatif');
            $this->get('/builder/download')->assertOk()->assertSee('theme-'.$template)
                ->assertSee('Aplikasi Ruang')->assertSee('Universitas Indonesia')->assertSee('Studio Kreatif');
        }
    }

    public function test_template_specific_details_are_saved_and_shown_in_the_export(): void
    {
        foreach (\App\Http\Controllers\BuilderController::TEMPLATES as $key => $template) {
            $detailKey = array_key_first($template['details']);
            $this->withSession(['builder.draft' => ['template' => $key]])
                ->get('/builder/personal')->assertOk()
                ->assertSee($template['details'][$detailKey]['label'])
                ->assertSee('name="personal[details]['.$detailKey.']"', false);
        }

        $this->withSession(['builder.draft' => ['template' => 'product']])
            ->get('/builder/personal')->assertOk()
            ->assertSee('Platform utama')
            ->assertSee('name="personal[details][platforms]"', false)
            ->assertSee('Kampanye & case study');

        $this->withSession(['builder.draft' => ['template' => 'product']])
            ->post('/builder/personal', [
                'personal' => [
                    'name' => 'Ayu Tan',
                    'role' => 'Social Media Manager',
                    'details' => [
                        'platforms' => 'Instagram, TikTok',
                        'audience' => 'Brand kecantikan',
                        'growth' => 'Engagement naik 35%',
                    ],
                ],
            ])->assertRedirect('/builder/experience')
            ->assertSessionHas('builder.draft.personal.details.platforms', 'Instagram, TikTok');

        $this->post('/builder/projects', [
            'skills' => 'Strategi konten, Analitik',
            'projects' => [['title' => 'Kampanye peluncuran']],
        ])->assertRedirect('/builder/preview');

        $this->get('/builder/download')->assertOk()
            ->assertSee('Platform utama')
            ->assertSee('Instagram, TikTok')
            ->assertSee('Kampanye & case study');

        $pdfHtml = app(\App\Services\PortfolioPdf::class)->html([
            'template' => 'product',
            'personal' => [
                'name' => 'Ayu Tan',
                'role' => 'Social Media Manager',
                'details' => ['platforms' => 'Instagram, TikTok'],
            ],
            'projects' => [['title' => 'Kampanye peluncuran']],
        ]);
        $this->assertStringContainsString('Profil &amp; jangkauan', $pdfHtml);
        $this->assertStringContainsString('Kampanye &amp; case study', $pdfHtml);
        $this->assertStringContainsString('Instagram, TikTok', $pdfHtml);
    }

    public function test_profile_photo_is_exported_preserved_and_removable(): void
    {
        $image = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aC1sAAAAASUVORK5CYII=');
        $photo = \Illuminate\Http\UploadedFile::fake()->createWithContent('profile.png', $image);
        $personal = ['name' => 'Ayu', 'role' => 'Designer'];
        $this->post('/builder/personal', ['personal' => $personal, 'profile_photo' => $photo])
            ->assertRedirect('/builder/experience')
            ->assertSessionHas('builder.draft.personal.photo', 'data:image/png;base64,'.base64_encode($image));
        $this->get('/builder/download')->assertOk()->assertSee('data:image/png;base64,', false);
        $this->post('/builder/personal', ['personal' => $personal])
            ->assertSessionHas('builder.draft.personal.photo');
        $this->post('/builder/publish')->assertRedirect('/builder/preview');
        $this->get('/p/'.PublishedPortfolio::firstOrFail()->token)->assertSee('data:image/png;base64,', false);
        $this->post('/builder/personal', ['personal' => $personal, 'remove_photo' => '1'])
            ->assertSessionMissing('builder.draft.personal.photo');
        $this->get('/builder/download')->assertDontSee('data:image/png;base64,', false);
    }

    public function test_invalid_profile_upload_is_rejected(): void
    {
        $this->post('/builder/personal', [
            'personal' => ['name' => 'Ayu', 'role' => 'Designer'],
            'profile_photo' => \Illuminate\Http\UploadedFile::fake()->create('document.txt', 10, 'text/plain'),
        ])->assertSessionHasErrors('profile_photo');
    }

    public function test_builder_steps_and_required_personal_data(): void
    {
        $this->get('/builder')->assertRedirect('/builder/template');
        $this->get('/builder/template')->assertOk()
            ->assertSee('data-carousel-next', false)
            ->assertDontSee('Lanjut isi data')
            ->assertDontSee('Simpan & lanjut', false);
        foreach (['personal', 'experience', 'projects'] as $step) {
            $this->get('/builder/'.$step)->assertOk()
                ->assertSee('data-carousel-next', false)
                ->assertDontSee('Simpan & lanjut', false);
        }
        $this->get('/builder/preview')->assertRedirect('/builder/personal');
        $this->get('/builder/unknown')->assertNotFound();
        $this->post('/builder/personal', ['personal' => ['name' => '', 'role' => '']])
            ->assertSessionHasErrors(['personal.name', 'personal.role']);
        $this->post('/builder/template', ['template' => 'unknown'])->assertSessionHasErrors('template');
    }

    public function test_complete_flow_exports_actual_content_and_publication_is_explicit(): void
    {
        $this->post('/builder/template', ['template' => 'tech'])->assertRedirect('/builder/personal');
        $this->post('/builder/personal', ['personal' => [
            'name' => 'Ayu Putri', 'role' => 'Product Designer', 'bio' => 'Membuat produk yang bermakna.',
            'email' => 'ayu@example.com',
        ]])->assertRedirect('/builder/experience');
        $this->post('/builder/experience', [
            'education' => [['school' => 'Universitas Indonesia', 'degree' => 'Desain', 'period' => '2020 - 2024'], ['school' => '']],
            'experience' => [['company' => 'Studio Kreatif', 'role' => 'Designer', 'period' => '2024', 'description' => 'Meningkatkan konversi.']],
        ])->assertRedirect('/builder/projects')->assertSessionHas('builder.draft.education', fn ($rows) => count($rows) === 1);
        $this->post('/builder/projects', ['skills' => 'Figma, CSS, Figma', 'projects' => [
            ['title' => 'Aplikasi Ruang', 'description' => 'Riset dan desain.', 'url' => 'https://example.com'],
        ]])->assertRedirect('/builder/preview')->assertSessionHas('builder.draft.skills', ['Figma', 'CSS']);
        $this->get('/builder/preview')->assertOk()->assertSee('Ayu Putri');
        $download = $this->get('/builder/download');
        $download->assertOk()->assertHeader('Content-Disposition', 'attachment; filename="ayu-putri-portofolio.html"')
            ->assertSee('theme-tech')->assertSee('Aplikasi Ruang')->assertSee('Universitas Indonesia')->assertSee('Studio Kreatif')->assertSee('Figma');
        $this->assertDatabaseCount('published_portfolios', 0);
        $this->post('/builder/publish')->assertRedirect('/builder/preview')->assertSessionHas('builder.share_url');
        $portfolio = PublishedPortfolio::firstOrFail();
        $this->get('/p/'.$portfolio->token)->assertOk()->assertSee('Ayu Putri');
        $this->post('/builder/personal', ['personal' => ['name' => 'Nama Baru', 'role' => 'Designer']]);
        $this->get('/p/'.$portfolio->token)->assertSee('Ayu Putri')->assertDontSee('Nama Baru');
        $this->post('/builder/publish')->assertRedirect('/builder/preview');
        $this->assertDatabaseCount('published_portfolios', 1);
        $this->get('/p/'.$portfolio->token)->assertSee('Nama Baru');
    }

    public function test_unsafe_links_and_incomplete_rows_are_rejected(): void
    {
        $this->post('/builder/personal', ['personal' => ['name' => 'Ayu', 'role' => 'Designer', 'website' => 'javascript:alert(1)']])
            ->assertSessionHasErrors('personal.website');
        $this->post('/builder/projects', ['projects' => [['title' => 'Test', 'url' => 'data:text/html,test']]])
            ->assertSessionHasErrors('projects.0.url');
        $this->post('/builder/experience', ['education' => [['degree' => 'Design']]])
            ->assertSessionHasErrors('education.0.school');
        $this->post('/builder/projects', ['projects' => [['description' => 'Some project']]])
            ->assertSessionHasErrors('projects.0.title');
        $this->get('/builder/download')->assertStatus(422);
        $this->post('/builder/publish')->assertStatus(422);
        $this->get('/p/00000000-0000-4000-8000-000000000000')->assertNotFound();
    }

    public function test_user_content_is_escaped_in_exports_and_templates_are_distinct(): void
    {
        foreach (array_keys(\App\Http\Controllers\BuilderController::TEMPLATES) as $template) {
            $this->withSession(['builder.draft' => []])->post('/builder/template', ['template' => $template])->assertRedirect('/builder/personal');
            $this->withSession(['builder.draft' => ['template' => $template, 'personal' => [
                'name' => '<script>alert(1)</script>', 'role' => 'Designer',
            ]]])->get('/builder/download')->assertOk()->assertSee('theme-'.$template)
                ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)->assertDontSee('<script>alert(1)</script>', false);
        }
    }
}
