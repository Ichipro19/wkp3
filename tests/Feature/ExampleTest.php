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

    public function test_multi_page_image_modal_popup(): void
    {
        $response = $this->get('/multi.html');

        $response->assertStatus(200);
        $response->assertSee('magnific-popup.css');
        $response->assertSee('magnific-popup.min.js');
        $response->assertSee("$('.popup-img').magnificPopup({ type: 'image' });", false);
        $response->assertSee('class="popup-img"', false);
    }
}
