<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('images/portomatis-logo.png')
            ->assertSee('data-intro-loader', false)
            ->assertSee('Menyiapkan Portomatis')
            ->assertSee('js/intro-loader.js')
            ->assertSee('hero-decorations', false)
            ->assertSee('flying-envelope', false)
            ->assertSee('hero-showcase', false)
            ->assertSee('showcase-window', false)
            ->assertDontSee('<span class="arrow">', false);
    }
}
