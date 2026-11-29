<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HeaderTest extends TestCase
{
    use RefreshDatabase;
    public function test_home_page_header(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('名刺印刷・封筒印刷／宅配袋・A4プリンタ帳票カット紙・チェーンストア統一伝票／HP更新');
    }

    public function test_meishi_page_header(): void
    {
        $response = $this->get('/meishi.html');
        $response->assertStatus(200);
        $response->assertSee('名刺印刷が安い！今なら名刺サンプル作成無料キャンペーン中です！版下制作無料！');
    }

    public function test_lp_page_header(): void
    {
        $response = $this->get('/lp.html');
        $response->assertStatus(200);
        $response->assertSee('ウィズキッドプロジェクトの期間限定！名刺サンプル無料作成キャンペーン');
    }

    public function test_other_pages_header(): void
    {
        $pages = ['/futou.html', '/company.html', '/order', '/payment.html'];
        foreach ($pages as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
            $response->assertSee('名刺・封筒印刷／消耗品／ホームページ');
        }
    }
}
