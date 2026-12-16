<?php

namespace Tests\Feature;

use Database\Seeders\PortfolioContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_home_page_renders_when_database_is_empty(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Ataur');
    }

    public function test_public_home_page_renders_seeded_portfolio_content(): void
    {
        $this->seed(PortfolioContentSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('EcoBazar');
        $response->assertSee('Backend Engineer');
        $response->assertSee('Sarah Mitchell');
    }
}
