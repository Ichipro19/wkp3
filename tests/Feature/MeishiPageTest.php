<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MeishiPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_meishi_page_contains_mail_order_modal_and_links(): void
    {
        $response = $this->get('/meishi.html');
        $response->assertStatus(200);

        // モーダルHTML要素の確認
        $response->assertSee('id="orderModalOverlay"', false);
        $response->assertSee('id="orderModal"', false);
        $response->assertSee('メール注文のご案内');
        $response->assertSee('id="modalMailContent"', false);
        $response->assertSee('id="modalMailtoLink"', false);

        // JavaScript関数の確認
        $response->assertSee('function openOrderModal(mailtoUrl)', false);
        $response->assertSee('function copyToClipboard()', false);
        $response->assertSee('function closeOrderModal()', false);

        // メールリンクのonclick確認
        $response->assertSee("openOrderModal('mailto:meishiorder@wkp.co.jp?subject=", false);
        $response->assertSee("meishiorder@wkp.co.jp");

        // リピート注文メールボタンの確認
        $response->assertSee("img/meishi/ordermail.png");
    }
}
