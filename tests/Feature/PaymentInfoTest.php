<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentInfoTest extends TestCase
{
    use RefreshDatabase;

    public function test_pages_without_payment_info(): void
    {
        $urls = [
            '/',
            '/company.html',
            '/contact.html',
            '/law.html',
            '/payment.html',
            '/hp.html',
            '/hpflow.html',
            '/hpflow2.html',
            '/futou_kaku2.html',
            '/futou_naga3.html',
            '/lp.html',
            '/holiday',
        ];

        foreach ($urls as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
            $response->assertDontSee('<div id="aboutpay"', false);
            $response->assertDontSee('｜お支払いについて｜');
        }
    }

    public function test_pages_with_payment_info(): void
    {
        $urls = [
            '/meishi.html',
            '/futou.html',
            '/chainstoretoitsu.html',
            '/multi.html',
            '/takuhai.html',
            '/oadenpyo.html',
            '/order',
            '/order.html',
            '/cart',
        ];

        foreach ($urls as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
            $response->assertSee('<div id="aboutpay"', false);
            $response->assertSee('｜お支払いについて｜');
        }
    }
}
