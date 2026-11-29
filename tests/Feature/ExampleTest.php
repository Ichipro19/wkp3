<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_chainstoretoitsu_page_heading(): void
    {
        $response = $this->get('/chainstoretoitsu.html');

        $response->assertStatus(200);
        $response->assertSee('チェーンストア統一伝票のご注文');
        $response->assertDontSee('宅配袋のご注文');
    }
}
