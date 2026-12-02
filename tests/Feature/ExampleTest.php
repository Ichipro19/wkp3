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

    public function test_takuhai_page_does_not_have_stray_bracket(): void
    {
        $response = $this->get('/takuhai.html');

        $response->assertStatus(200);
        $response->assertDontSee('<div class="add-cart both"><', false);
        $response->assertSee('<div class="add-cart both">', false);
    }

    public function test_payment_page_shipping_description(): void
    {
        $response = $this->get('/payment.html');

        $response->assertStatus(200);
        $response->assertSee('全国一律￥370（税別） 6箱まで梱包可能です。6箱を超える場合は実費ご負担となります。');
        $response->assertDontSee('クロネコＤＭ便');
    }

    public function test_price_revision_notices_are_removed(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertDontSee('価格改定のお願い');
        $response->assertDontSee('価格改定のお知らせ');

        $responseOrder = $this->get('/order.html');
        $responseOrder->assertStatus(200);
        $responseOrder->assertDontSee('価格改定のお願い');
        $responseOrder->assertDontSee('価格改定のお知らせ');
    }
}
