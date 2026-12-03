<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BuilderPortfolioLoadingTest extends TestCase
{
    use RefreshDatabase;

    public function test_saved_portfolios_show_only_the_owners_summaries_in_latest_order(): void
    {
        $user = User::factory()->create();
        $photo = 'data:image/png;base64,'.base64_encode(str_repeat('p', 2 * 1024 * 1024));
        $first = $user->portfolios()->create(['content' => [
            'personal' => ['name' => 'Draft pertama', 'photo' => $photo],
        ]]);
        $second = $user->portfolios()->create(['content' => [
            'personal' => ['name' => 'Draft <kedua>', 'photo' => $photo],
        ]]);
        $unnamed = $user->portfolios()->create(['content' => ['template' => 'minimalist']]);
        $user->portfolios()->whereKey([$first->id, $second->id])->update(['updated_at' => now()]);
        $user->portfolios()->whereKey($unnamed->id)->update(['updated_at' => now()->subDay()]);
        $private = User::factory()->create()->portfolios()->create(['content' => [
            'personal' => ['name' => 'Draft pribadi pengguna lain'],
        ]]);

        $this->actingAs($user)->withSession(['builder.draft' => ['template' => 'minimalist']])
            ->get('/builder/template')->assertOk()
            ->assertSee('Portofolio tersimpan (3)')
            ->assertSeeInOrder(['Draft &lt;kedua&gt;', 'Draft pertama', 'Draft tanpa nama'], false)
            ->assertSee(route('builder.resume', $second->id))
            ->assertDontSee(route('builder.resume', $private->id))
            ->assertDontSee($photo)
            ->assertViewHas('savedPortfolios', function ($portfolios) use ($first, $second, $unnamed) {
                return $portfolios->modelKeys() === [$second->id, $first->id, $unnamed->id]
                    && $portfolios->every(fn ($portfolio) => !array_key_exists('content', $portfolio->getAttributes()));
            });
    }

    public function test_restoring_the_latest_draft_preserves_its_full_content_and_breaks_timestamp_ties_by_id(): void
    {
        $user = User::factory()->create();
        $photo = 'data:image/png;base64,'.base64_encode(str_repeat('p', 2 * 1024 * 1024));
        $first = $user->portfolios()->create(['content' => ['personal' => ['name' => 'Draft pertama']]]);
        $latest = $user->portfolios()->create(['content' => [
            'template' => 'web',
            'personal' => ['name' => 'Draft terbaru', 'role' => 'Developer', 'photo' => $photo],
            'projects' => [['title' => 'Proyek tersimpan']],
        ]]);
        $older = $user->portfolios()->create(['content' => ['personal' => ['name' => 'Draft lama']]]);
        $user->portfolios()->whereKey([$first->id, $latest->id])->update(['updated_at' => now()]);
        $user->portfolios()->whereKey($older->id)->update(['updated_at' => now()->subDay()]);
        User::factory()->create()->portfolios()->create(['content' => [
            'personal' => ['name' => 'Draft pribadi pengguna lain'],
        ]]);

        $this->actingAs($user)->get('/builder/personal')->assertOk()
            ->assertSessionHas('builder.portfolio_id', $latest->id)
            ->assertSessionHas('builder.draft', $latest->content)
            ->assertViewHas('draft', $latest->content);

        $this->assertDatabaseCount('builder_portfolios', 4);
    }
}
