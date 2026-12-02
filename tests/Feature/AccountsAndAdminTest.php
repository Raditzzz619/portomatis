<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\BuilderPortfolio;
use App\Models\Portfolio;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountsAndAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_and_members_cannot_access_admin_or_private_drafts(): void
    {
        $this->get('/builder')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/builder/download/pdf')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
        $this->get('/portfolio')->assertForbidden();
        $other = User::factory()->create();
        $portfolio = $other->portfolios()->create(['content' => ['personal' => ['name' => 'Rahasia']]]);
        $this->get('/builder/resume/'.$portfolio->id)->assertNotFound();
    }

    public function test_registration_ignores_admin_role_hashes_password_and_requires_consent(): void
    {
        $data = ['name' => 'Ayu', 'email' => 'AYU@example.com', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123', 'role' => 'admin'];
        $this->post('/register', $data)->assertSessionHasErrors('consent');
        $this->assertDatabaseMissing('users', ['email' => 'ayu@example.com']);
        $this->post('/register', $data + ['consent' => '1'])->assertRedirect('/builder');
        $user = User::where('email', 'ayu@example.com')->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
        $this->assertDatabaseHas('user_activities', ['user_id' => $user->id, 'action' => 'registered']);
        $this->get('/admin')->assertForbidden();
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_seeded_admin_can_login_and_seeding_again_preserves_the_password(): void
    {
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $this->post('/login', ['email' => $admin->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->post('/login', ['email' => $admin->email, 'password' => 'admin123'])->assertRedirect('/admin');
        $this->get('/admin')->assertOk()->assertSee('Aktivitas & pengguna', false);
        $this->get('/builder')->assertRedirect('/builder/template');
        $this->get('/builder/template')->assertOk();
        $admin->update(['password' => 'different123']);
        $this->seed();
        $this->assertTrue(Hash::check('different123', $admin->fresh()->password));
        $this->assertDatabaseCount('users', 1);
    }

<<<<<<< HEAD
    public function test_admin_can_create_export_publish_and_resume_portfolios_with_data_and_activity_in_the_dashboard(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->post('/login', ['email' => $admin->email, 'password' => 'admin123'])->assertRedirect('/admin');
        $this->get('/')->assertOk()->assertSee('Mulai Membuat')->assertSee('Buat Portofolio Saya Sekarang')
            ->assertSee('Portofolio saya')->assertSee('data-heartbeat="'.route('activity.heartbeat').'"', false);
        $this->post('/builder/new')->assertRedirect('/builder/template');
        $portfolio = $admin->portfolios()->sole();
        $this->get('/builder/template')->assertOk();
        $this->post('/builder/template', ['template' => 'tech'])->assertRedirect('/builder/personal');
        $this->post('/builder/personal', ['personal' => [
            'name' => 'Karya Administrator', 'role' => 'Developer', 'email' => 'admin-portfolio@example.com',
        ]])->assertRedirect('/builder/experience');
        $this->post('/builder/experience', [
            'education' => [['school' => 'Universitas Admin']],
            'experience' => [['company' => 'Studio Admin', 'role' => 'Developer']],
        ])->assertRedirect('/builder/projects');
        $this->post('/builder/projects', [
            'skills' => 'PHP, Laravel', 'projects' => [['title' => 'Proyek Admin']],
        ])->assertRedirect('/builder/preview');
        $this->get('/builder/preview')->assertOk()->assertSee('Karya Administrator')->assertSee('Proyek Admin');
        $this->get('/builder/download')->assertOk()->assertSee('Karya Administrator')->assertSee('Proyek Admin');
        foreach (['/builder/pdf', '/builder/download/pdf'] as $url) {
            $response = $this->get($url)->assertOk()->assertHeader('Content-Type', 'application/pdf');
            $this->assertStringStartsWith('%PDF-', $response->getContent());
        }
        $this->post('/builder/publish')->assertRedirect('/builder/preview');
        $portfolio->refresh();
        $this->assertNotNull($portfolio->completed_at);
        $this->get('/p/'.$portfolio->published_token)->assertOk()->assertSee('Karya Administrator');
        $this->post('/logout')->assertRedirect('/login');
        $this->post('/login', ['email' => $admin->email, 'password' => 'admin123'])->assertRedirect('/admin');
        $this->get('/builder/personal')->assertOk()->assertSee('Karya Administrator');
        $this->post('/builder/new')->assertRedirect('/builder/template')
            ->assertSessionHas('builder.draft', ['template' => 'minimalist']);
        $this->assertSame(2, $admin->portfolios()->count());
        $this->get('/builder/resume/'.$portfolio->id)->assertRedirect('/builder/preview')
            ->assertSessionHas('builder.draft.personal.name', 'Karya Administrator');

        foreach (['login', 'logout', 'builder.new', 'builder.step', 'builder.save', 'builder.resume',
            'builder.download', 'builder.pdf', 'builder.download.pdf', 'builder.publish'] as $action) {
            $this->assertDatabaseHas('user_activities', ['user_id' => $admin->id, 'action' => $action]);
        }
        $this->get('/admin')->assertOk()->assertSee('admin-portfolio@example.com')
            ->assertViewHas('totals', ['users' => 1, 'portfolios' => 2, 'completed' => 1])
            ->assertViewHas('users', fn ($users) => $users->contains('id', $admin->id))
            ->assertViewHas('activities', fn ($activities) => $activities->contains(
                fn ($activity) => $activity->user_id === $admin->id && $activity->action === 'builder.publish'
            ));
        foreach ([$admin->name, $admin->email, 'Karya Administrator', 'admin-portfolio@example.com'] as $term) {
            $this->get('/admin?q='.urlencode($term))->assertOk()->assertSee('admin-portfolio@example.com');
        }
        $this->get('/admin/users/'.$admin->id)->assertOk()->assertSee('Universitas Admin')
            ->assertSee('Studio Admin')->assertSee('Proyek Admin')->assertSee('Laravel')
            ->assertSee('Memublikasikan portofolio')->assertDontSee($admin->password);
    }

    public function test_admin_builder_only_loads_and_updates_the_admins_own_drafts(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $other = User::factory()->create();
        $private = $other->portfolios()->create(['content' => [
            'personal' => ['name' => 'Draft Privat Pengguna', 'role' => 'Designer'],
        ]]);
        $this->actingAs($admin)->get('/builder/resume/'.$private->id)->assertNotFound();
        $this->withSession(['builder.portfolio_id' => $private->id])->get('/builder/personal')
            ->assertOk()->assertDontSee('Draft Privat Pengguna');
        $this->post('/builder/personal', ['personal' => ['name' => 'Milik Admin', 'role' => 'Developer']])
            ->assertRedirect('/builder/experience');
        $this->assertSame('Draft Privat Pengguna', $private->fresh()->content['personal']['name']);
        $own = $admin->portfolios()->sole();
        $this->post('/logout');
        $this->actingAs($other)->get('/builder/resume/'.$own->id)->assertNotFound();
        $this->get('/builder/personal')->assertOk()->assertSee('Draft Privat Pengguna')->assertDontSee('Milik Admin');
=======
    public function test_portfolio_management_pages_use_the_responsive_account_layout(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $portfolio = Portfolio::create(['title' => 'Portfolio responsif', 'description' => 'Contoh deskripsi']);
        $this->actingAs($admin);

        foreach (['/portfolio', '/portfolio/'.$portfolio->id, '/portfolio/'.$portfolio->id.'/edit'] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('<meta name="viewport"', false)
                ->assertSee('css/account.css')
                ->assertSee('class="account-main"', false);
        }
>>>>>>> c1bf5090f7d11792e98e10249e1da89f3767947e
    }

    public function test_drafts_survive_logout_email_fields_stay_separate_and_new_users_get_no_previous_data(): void
    {
        $user = User::factory()->create(['email' => 'login@example.com', 'password' => 'rahasia123']);
        $this->actingAs($user)->post('/builder/personal', ['personal' => ['name' => 'Ayu Portfolio', 'role' => 'Developer', 'email' => 'portfolio@example.com']])->assertRedirect();
        $this->post('/builder/projects', ['skills' => 'HTML, CSS, JavaScript'])->assertRedirect('/builder/preview');
        $this->assertDatabaseCount('builder_portfolios', 1);
        $this->assertSame('login@example.com', $user->fresh()->email);
        $this->post('/logout');
        $this->post('/login', ['email' => 'login@example.com', 'password' => 'rahasia123'])->assertRedirect('/builder');
        $this->get('/builder/preview')->assertOk()->assertSee('Ayu Portfolio')->assertSee('PENILAIAN PORTOFOLIO PDF');
        $this->post('/builder/new')->assertRedirect('/builder/template')->assertSessionHas('builder.draft', ['template' => 'minimalist']);
        $this->assertDatabaseCount('builder_portfolios', 2);
        $this->post('/logout');
        $this->post('/login', ['email' => 'login@example.com', 'password' => 'rahasia123']);
        $this->get('/builder/template')->assertOk()->assertViewHas('draft', ['template' => 'minimalist']);
        $this->get('/builder/preview')->assertRedirect('/builder/personal');
        $this->post('/logout');
        $other = User::factory()->create(['password' => 'rahasia123']);
        $this->post('/login', ['email' => $other->email, 'password' => 'rahasia123']);
        $this->get('/builder/personal')->assertOk()->assertDontSee('Ayu Portfolio')->assertDontSee('portfolio@example.com');
        $this->actingAs(User::where('role', 'admin')->first())->get('/admin')->assertOk()
            ->assertSee('login@example.com')->assertSee('portfolio@example.com');
    }

    public function test_admin_searches_account_and_portfolio_fields_without_leaking_other_users(): void
    {
        $ayu = User::factory()->create(['name' => 'Ayu Account', 'email' => 'ayu-login@example.com']);
        $ayu->portfolios()->create(['content' => ['personal' => ['name' => 'Ayu Portfolio', 'role' => 'Web developer', 'email' => 'work-contact@example.com'],
            'skills' => ['Figma'], 'experience' => [['company' => 'Studio A', 'role' => 'Designer', 'description' => 'Rahasia & <script>']],
            'projects' => [['title' => 'Proyek A', 'url' => 'https://example.com']]]]);
        $budi = User::factory()->create(['name' => 'Budi Different', 'email' => 'budi@example.com']);
        $budi->portfolios()->create(['content' => ['personal' => ['name' => 'Budi Portfolio', 'email' => 'other-contact@example.com']]]);
        $this->actingAs(User::where('role', 'admin')->first());
        foreach (['Ayu Account', 'ayu-login', 'Ayu Portfolio', 'work-contact'] as $term) {
            $this->get('/admin?q='.urlencode($term))->assertOk()->assertSee('ayu-login@example.com')->assertSee('work-contact@example.com')->assertDontSee('other-contact@example.com');
        }
        foreach (['nonexistent', '%', '_', "' OR 1=1 --"] as $term) {
            $this->get('/admin?q='.urlencode($term))->assertOk()->assertSee('Pengguna yang dicari tidak ada.');
        }
        $this->get('/admin/users/'.$ayu->id)->assertOk()->assertSee('Data login pengguna')->assertSee('Email portofolio')
            ->assertSee('Studio A')->assertSee('Proyek A')->assertSee('Figma')->assertSee('Rahasia &amp; &lt;script&gt;', false)
            ->assertDontSee('other-contact@example.com')->assertDontSee($ayu->password);
    }

    public function test_calendar_counts_use_unique_users_timezone_boundaries_and_include_admin(): void
    {
        $this->travelTo(\Illuminate\Support\Carbon::parse('2026-11-16 12:00:00', 'Asia/Singapore'));
        $first = User::factory()->create();
        $second = User::factory()->create();
        $admin = User::where('role', 'admin')->first();
        foreach (['2026-11-16 04:00:00', '2026-11-16 03:00:00'] as $time) {
            $first->activities()->create(['action' => 'login', 'created_at' => $time]);
        }
        // 23:59 on Sunday locally: month and year only, not the new week/day.
        $second->activities()->create(['action' => 'login', 'created_at' => '2026-11-15 15:59:00']);
        $admin->activities()->create(['action' => 'login', 'created_at' => now()]);
        $admin->activities()->create(['action' => 'builder.new', 'created_at' => now()]);
        $this->actingAs($admin)->get('/admin')->assertOk()->assertViewHas('stats', [
            'Hari ini' => 2, 'Minggu ini' => 2, 'Bulan ini' => 3, 'Tahun ini' => 3,
        ])->assertViewHas('online', 2)
            ->assertViewHas('daily', fn ($daily) => $daily->last()['count'] === 2 && $daily[5]['count'] === 1);
        $this->travelBack();
    }

    public function test_heartbeat_is_rate_limited_and_does_not_duplicate_users(): void
    {
        foreach ([User::factory()->create(), User::where('role', 'admin')->firstOrFail()] as $user) {
            $this->actingAs($user)->post('/activity/heartbeat')->assertNoContent();
            $this->post('/activity/heartbeat')->assertNoContent();
            $this->assertSame(1, $user->activities()->count());
        }
    }
}
