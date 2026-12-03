<?php

namespace Tests\Feature;

use App\Models\BuilderPortfolio;
use App\Models\Portfolio;
use App\Models\PublishedPortfolio;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminPortfolioListTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admins_can_open_the_combined_portfolio_list(): void
    {
        $this->get('/portfolio')->assertRedirect('/login');

        $this->actingAs(User::factory()->create())->get('/portfolio')->assertForbidden();
        $this->get('/builder/template')->assertOk()->assertDontSee('Daftar Portofolio');

        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin)->get('/admin')->assertOk()
            ->assertSee('Daftar Portofolio')->assertSee(route('portfolio.index'));
        $this->get('/portfolio')->assertOk()->assertSee('Belum ada portofolio.');
    }

    public function test_admin_sees_user_admin_and_legacy_portfolios_with_the_correct_detail_links(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $user = User::factory()->create(['name' => 'Akun Pengguna', 'email' => 'akun@example.com']);
        $draft = $user->portfolios()->create(['content' => [
            'template' => 'web',
            'personal' => ['name' => 'Karya <Pengguna>', 'role' => 'Developer',
                'email' => 'kontak@example.com', 'bio' => 'Deskripsi <aman>'],
        ]]);
        $unnamed = $user->portfolios()->create(['content' => ['template' => 'minimalist']]);
        $token = (string) Str::uuid();
        $published = $admin->portfolios()->create(['content' => [
            'template' => 'tech', 'personal' => ['name' => 'Karya Administrator', 'role' => 'Designer'],
        ], 'completed_at' => now(), 'published_token' => $token]);
        PublishedPortfolio::create(['token' => $token, 'content' => $published->content]);
        $legacy = Portfolio::create(['title' => 'Karya Lama', 'description' => 'Deskripsi lama']);

        $response = $this->actingAs($admin)->get('/portfolio')->assertOk()
            ->assertSee('4 portofolio tersimpan.')
            ->assertSee('Karya &lt;Pengguna&gt;', false)->assertSee('Deskripsi &lt;aman&gt;', false)
            ->assertSee('Akun Pengguna')->assertSee('akun@example.com')->assertSee('kontak@example.com')
            ->assertSee('(Pengguna)')->assertSee('(Admin)')->assertSee('Draft tanpa nama')
            ->assertSee('Karya Administrator')->assertSee('Dipublikasikan')->assertSee('Karya Lama')
            ->assertSee(route('admin.users.show', $user).'#portfolio-'.$draft->id)
            ->assertSee(route('admin.users.show', $user).'#portfolio-'.$unnamed->id)
            ->assertSee(route('admin.users.show', $admin).'#portfolio-'.$published->id)
            ->assertSee(route('portfolio.show', $legacy->id))
            ->assertSee(route('portfolio.edit', $legacy->id))
            ->assertSee(route('builder.resume', $published->id))
            ->assertDontSee(route('builder.resume', $draft->id))
            ->assertSee(route('builder.public', $token))
            ->assertViewHas('portfolios', fn ($portfolios) => $portfolios->total() === 4
                && $portfolios->getCollection()->whereInstanceOf(BuilderPortfolio::class)->count() === 3
                && $portfolios->getCollection()->whereInstanceOf(Portfolio::class)->count() === 1);
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->get('/admin/users/'.$user->id)->assertOk()->assertSee('id="portfolio-'.$draft->id.'"', false);
        $this->get('/admin')->assertOk()->assertViewHas('totals', ['users' => 2, 'portfolios' => 4, 'completed' => 1]);
    }

    public function test_portfolios_created_and_updated_through_the_builder_appear_without_duplicates(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $user = User::factory()->create();
        foreach ([$user, $admin] as $owner) {
            $this->actingAs($owner)->post('/builder/new')->assertRedirect('/builder/template');
            $this->post('/builder/personal', ['personal' => [
                'name' => 'Karya akun '.$owner->id, 'role' => 'Developer',
            ]])->assertRedirect('/builder/experience');
            $this->post('/builder/projects', ['skills' => 'PHP, Laravel'])->assertRedirect('/builder/preview');
            if ($owner->role === 'admin') {
                $this->post('/builder/publish')->assertRedirect('/builder/preview');
            }
        }

        $this->actingAs($admin)->get('/portfolio')->assertOk()
            ->assertSee('Karya akun '.$user->id)->assertSee('Karya akun '.$admin->id)
            ->assertSee('Pratinjau tersedia')->assertSee('Dipublikasikan')
            ->assertViewHas('portfolios', fn ($portfolios) => $portfolios->total() === 2);

        $draft = $user->portfolios()->sole();
        $this->actingAs($user)->get('/builder/resume/'.$draft->id)->assertRedirect('/builder/preview');
        $this->post('/builder/personal', ['personal' => [
            'name' => 'Nama portofolio diperbarui', 'role' => 'Designer',
        ]])->assertRedirect('/builder/experience');
        $this->actingAs($admin)->get('/portfolio')->assertOk()
            ->assertSee('Nama portofolio diperbarui')->assertDontSee('Karya akun '.$user->id)
            ->assertViewHas('portfolios', fn ($portfolios) => $portfolios->total() === 2);
    }

    public function test_combined_list_paginates_in_latest_order_without_loading_photos(): void
    {
        $this->freezeTime();
        $admin = User::where('role', 'admin')->firstOrFail();
        $user = User::factory()->create();
        $photo = 'data:image/png;base64,'.base64_encode(str_repeat('p', 2 * 1024 * 1024));
        $expected = [];
        for ($index = 0; $index < 8; $index++) {
            $builder = $user->portfolios()->create(['content' => [
                'personal' => ['name' => 'Builder '.$index, 'photo' => $photo],
            ]]);
            $builder->forceFill(['updated_at' => now()->addMinutes($index * 2)])->save();
            $expected[] = 'builder:'.$builder->id;
            $legacy = Portfolio::create(['title' => 'Lama '.$index]);
            $legacy->forceFill(['updated_at' => now()->addMinutes($index * 2 + 1)])->save();
            $expected[] = 'legacy:'.$legacy->id;
        }
        $expected = array_reverse($expected);
        $keys = fn ($portfolios) => $portfolios->getCollection()->map(fn ($portfolio) => ($portfolio instanceof BuilderPortfolio ? 'builder:' : 'legacy:').$portfolio->id)->all();

        $this->actingAs($admin)->get('/portfolio')->assertOk()->assertSee('Halaman 1 / 2')
            ->assertDontSee($photo)
            ->assertViewHas('portfolios', fn ($portfolios) => $portfolios->total() === 16
                && $keys($portfolios) === array_slice($expected, 0, 12)
                && $portfolios->getCollection()->every(fn ($portfolio) => ! array_key_exists('content', $portfolio->getAttributes())));
        $this->get('/portfolio?page=2')->assertOk()->assertSee('Halaman 2 / 2')
            ->assertViewHas('portfolios', fn ($portfolios) => $keys($portfolios) === array_slice($expected, 12));
    }

    public function test_legacy_actions_preserve_builder_records_with_the_same_id(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $builder = $admin->portfolios()->create(['content' => ['personal' => ['name' => 'Tetap tersimpan']]]);
        $this->actingAs($admin)->post('/portfolio', ['title' => 'Portofolio Lama'])->assertRedirect('/portfolio');
        $legacy = Portfolio::sole();
        $this->assertSame($builder->id, $legacy->id);

        $this->put('/portfolio/'.$legacy->id, ['title' => 'Judul Lama Diubah'])->assertRedirect('/portfolio');
        $this->get('/portfolio')->assertOk()->assertSee('Judul Lama Diubah')->assertSee('Tetap tersimpan');
        $this->delete('/portfolio/'.$legacy->id)->assertRedirect('/portfolio');
        $this->assertDatabaseCount('portfolios', 0);
        $this->get('/portfolio')->assertOk()->assertSee('Tetap tersimpan')
            ->assertViewHas('portfolios', fn ($portfolios) => $portfolios->total() === 1);
    }
}
