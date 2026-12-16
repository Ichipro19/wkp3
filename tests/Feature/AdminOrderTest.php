<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminOrderTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        DB::table('users')->insert(['username' => 'admin', 'password' => sha1('123secret'), 'role' => 'admin', 'active' => 1]);
        return User::where('username', 'admin')->first();
    }

    private function order(string $salNo, array $customer, string $created, ?array $items = null): void
    {
        $customerId = DB::table('customers')->insertGetId($customer + [
            'yubin' => '1130031', 'jusho' => '東京都文京区', 'fax' => '', 'created' => $created, 'modified' => $created,
        ]);
        $items = $items ?? [1 => ['封筒A', 1000, 2], 2 => ['ダンボール箱', 500, 1]];
        foreach ($items as $no => [$name, $tanka, $suryo]) {
            DB::table('sales')->insert([
                'sal_no' => $salNo, 'customer_id' => (string) $customerId, 'meisai_no' => $no,
                'shohin_name' => $name, 'tanka' => $tanka, 'suryo' => $suryo,
                'tax' => $no === 1 ? 250 : 0, 'souryo' => $no === 1 ? 800 : 0, 'total' => $no === 1 ? 3550 : 0,
                'created' => $created, 'modified' => $created,
            ]);
        }
    }

    private function seedOrders(): void
    {
        $this->order('A001', ['company' => '株式会社アルファ', 'tanto' => '山田太郎', 'tel' => '03-1111-2222', 'mail' => 'yamada@alpha.example', 'payment' => '1'], '2026-12-01 10:00:00', [1 => ['封筒A', 1000, 2], 2 => ['ダンボール箱', 500, 1]]);
        $this->order('B002', ['company' => '有限会社ベータ', 'tanto' => '鈴木花子', 'tel' => '06-3333-4444', 'mail' => 'suzuki@beta.example', 'payment' => '2'], '2026-12-10 15:30:00', [1 => ['封筒B', 1000, 2], 2 => ['OPPテープ', 500, 1]]);
    }

    public function test_requires_authentication_and_role(): void
    {
        $this->get('/admin/orders')->assertRedirect(route('login'));
        DB::table('users')->insert(['username' => 'viewer', 'password' => sha1('123secret'), 'role' => 'viewer', 'active' => 1]);
        $this->actingAs(User::where('username', 'viewer')->first())->get('/admin/orders')->assertForbidden();
    }

    public function test_lists_orders_with_tab_and_totals(): void
    {
        $this->seedOrders();
        $this->actingAs($this->admin())->get('/admin/orders')
            ->assertOk()
            ->assertSee('注文管理')
            ->assertSee('株式会社アルファ')
            ->assertSee('有限会社ベータ')
            ->assertSee('2 件')
            ->assertSee('封筒A × 2')
            ->assertSee('￥3,550')
            ->assertSee('銀行振込')
            ->assertSee('郵便振込');
        $this->actingAs($this->admin())->get('/admin/holiday')->assertSee(route('admin.orders.index'));
    }

    public function test_each_search_condition_filters(): void
    {
        $this->seedOrders();
        $this->actingAs($this->admin());

        $this->get('/admin/orders?date_from=2026-12-05&date_to=2026-12-10')->assertSee('有限会社ベータ')->assertDontSee('株式会社アルファ');
        $this->get('/admin/orders?date_to=2026-12-01')->assertSee('株式会社アルファ')->assertDontSee('有限会社ベータ');
        $this->get('/admin/orders?company=アルファ')->assertSee('株式会社アルファ')->assertDontSee('有限会社ベータ');
        $this->get('/admin/orders?tanto='.urlencode('鈴木'))->assertSee('有限会社ベータ')->assertDontSee('株式会社アルファ');
        $this->get('/admin/orders?tel=3333')->assertSee('有限会社ベータ')->assertDontSee('株式会社アルファ');
        $this->get('/admin/orders?mail=alpha.example')->assertSee('株式会社アルファ')->assertDontSee('有限会社ベータ');
        $this->get('/admin/orders?payment=2')->assertSee('有限会社ベータ')->assertDontSee('株式会社アルファ');
        $this->get('/admin/orders?shohin_name=ダンボール')->assertSee('株式会社アルファ')->assertDontSee('有限会社ベータ');
        $this->get('/admin/orders?shohin_name=OPP')->assertSee('有限会社ベータ')->assertDontSee('株式会社アルファ');
        $this->get('/admin/orders?shohin_name=封筒')->assertSee('株式会社アルファ')->assertSee('有限会社ベータ');
        $this->get('/admin/orders?shohin_name=存在しない商品')->assertSee('該当する注文はありません');
        $this->get('/admin/orders?shohin_name=%25')->assertSee('該当する注文はありません');
        $this->get('/admin/orders?company=アルファ&payment=2')->assertSee('該当する注文はありません');
        $this->get('/admin/orders?company=%25')->assertSee('該当する注文はありません');
    }

    public function test_default_order_is_newest_first_and_sortable_by_date(): void
    {
        $this->seedOrders();
        $this->actingAs($this->admin());

        $this->get('/admin/orders')->assertSeeInOrder(['有限会社ベータ', '株式会社アルファ']);
        $this->get('/admin/orders?sort=ordered_at&dir=asc')->assertSeeInOrder(['株式会社アルファ', '有限会社ベータ']);
        $this->get('/admin/orders?sort=ordered_at&dir=desc')->assertSeeInOrder(['有限会社ベータ', '株式会社アルファ']);
    }

    public function test_sortable_by_column_header(): void
    {
        $this->seedOrders();
        $this->actingAs($this->admin());

        $this->get('/admin/orders?sort=company&dir=asc')->assertSeeInOrder(['有限会社ベータ', '株式会社アルファ']);
        $this->get('/admin/orders?sort=company&dir=desc')->assertSeeInOrder(['株式会社アルファ', '有限会社ベータ']);
        $this->get('/admin/orders?sort=tanto&dir=asc')->assertSeeInOrder(['山田太郎', '鈴木花子']);
        $this->get('/admin/orders?sort=payment&dir=desc')->assertSeeInOrder(['郵便振込', '銀行振込']);
        $this->get('/admin/orders?sort=mail&dir=asc')->assertSeeInOrder(['suzuki@beta.example', 'yamada@alpha.example']);
        $this->get('/admin/orders?sort=total&dir=asc')->assertOk();
    }

    public function test_header_links_toggle_direction_and_keep_search(): void
    {
        $this->seedOrders();
        $this->actingAs($this->admin());

        $html = $this->get('/admin/orders?payment=1&shohin_name='.urlencode('封筒A'))->getContent();
        $this->assertStringContainsString('sort=ordered_at&amp;dir=asc', $html);
        $this->assertStringContainsString('sort=company&amp;dir=asc', $html);
        $this->assertStringContainsString('payment=1', $html);
        $this->assertStringContainsString('shohin_name=%E5%B0%81%E7%AD%92A', $html);
        $this->assertStringContainsString('aria-sort="descending"', $html);

        $html = $this->get('/admin/orders?sort=company&dir=asc')->getContent();
        $this->assertStringContainsString('sort=company&amp;dir=desc', $html);
        $this->assertStringContainsString('aria-sort="ascending"', $html);
    }

    public function test_invalid_sort_is_rejected(): void
    {
        $this->actingAs($this->admin())->from('/admin/orders')
            ->get('/admin/orders?sort=tel;drop&dir=up')
            ->assertSessionHasErrors(['sort', 'dir']);
    }

    public function test_invalid_search_is_rejected(): void
    {
        $this->actingAs($this->admin())->from('/admin/orders')
            ->get('/admin/orders?date_from=2026-12-10&date_to=2026-12-01&payment=9&shohin_name='.str_repeat('a', 101).'&today=abc')
            ->assertSessionHasErrors(['date_to', 'payment', 'shohin_name', 'today']);
    }

    public function test_default_date_range_is_one_month_before_and_after_and_clearable(): void
    {
        $this->order('M001', ['company' => '直近企業', 'tanto' => '田中', 'tel' => '03-1111-2222', 'mail' => 'recent@example.com', 'payment' => '1'], now()->subDays(10)->format('Y-m-d H:i:s'));
        $this->order('M002', ['company' => '過去企業', 'tanto' => '佐藤', 'tel' => '03-3333-4444', 'mail' => 'old@example.com', 'payment' => '1'], now()->subDays(70)->format('Y-m-d H:i:s'));

        $this->actingAs($this->admin());

        $res = $this->get('/admin/orders')->assertOk();
        $res->assertSee('直近企業')->assertDontSee('過去企業');

        $html = $res->getContent();
        $defaultFrom = now()->subMonth()->format('Y-m-d');
        $defaultTo = now()->addMonth()->format('Y-m-d');
        $this->assertStringContainsString('id="date_from" name="date_from" aria-label="注文日（開始）" value="'.$defaultFrom.'"', $html);
        $this->assertStringContainsString('id="date_to" name="date_to" aria-label="注文日（終了）" value="'.$defaultTo.'"', $html);
        $this->assertStringContainsString('id="today_only" name="today" value="1"', $html);

        // クリアボタンが検索ボタンの左側（HTML上で先）に配置されていること
        $clearPos = strpos($html, 'class="button-link button-clear"');
        $searchPos = strpos($html, 'class="primary button-search"');
        $this->assertNotFalse($clearPos);
        $this->assertNotFalse($searchPos);
        $this->assertTrue($clearPos < $searchPos, '条件クリアボタンは検索ボタンの左に配置されていること');

        // 日付を空にして検索した場合は過去の注文も表示されること
        $this->get('/admin/orders?date_from=&date_to=')
            ->assertOk()
            ->assertSee('直近企業')
            ->assertSee('過去企業');
    }

    public function test_today_checkbox_filters_orders_for_today_only(): void
    {
        $this->order('T001', ['company' => '本日企業', 'tanto' => '本日太郎', 'tel' => '03-1111-2222', 'mail' => 'today@example.com', 'payment' => '1'], now()->format('Y-m-d 10:00:00'));
        $this->order('T002', ['company' => '昨日企業', 'tanto' => '昨日次郎', 'tel' => '03-3333-4444', 'mail' => 'yesterday@example.com', 'payment' => '1'], now()->subDays(1)->format('Y-m-d 15:00:00'));

        $this->actingAs($this->admin());

        $res = $this->get('/admin/orders?today=1')->assertOk();
        $res->assertSee('本日企業')->assertDontSee('昨日企業');

        $html = $res->getContent();
        $todayStr = now()->format('Y-m-d');
        $this->assertStringContainsString('id="date_from" name="date_from" aria-label="注文日（開始）" value="'.$todayStr.'"', $html);
        $this->assertStringContainsString('id="date_to" name="date_to" aria-label="注文日（終了）" value="'.$todayStr.'"', $html);
        $this->assertMatchesRegularExpression('/<input[^>]+id="today_only"[^>]+checked/', $html);
    }

    public function test_mail_link_opens_mailer_with_shipping_message(): void
    {
        $this->seedOrders();
        $html = $this->actingAs($this->admin())->get('/admin/orders?company=アルファ')->assertOk()->getContent();

        $this->assertSame(1, preg_match('/href="(mailto:[^"]+)"/', $html, $m));
        $url = html_entity_decode($m[1]);
        $this->assertStringStartsWith('mailto:yamada%40alpha.example?subject=', $url);
        parse_str(substr($url, strpos($url, '?') + 1), $query);
        $this->assertStringContainsString('【Whiz Kid Project】商品発送のご連絡', rawurldecode($query['subject']));
        $this->assertStringContainsString('A001', rawurldecode($query['subject']));
        $body = rawurldecode($query['body']);
        $this->assertStringContainsString('株式会社アルファ', $body);
        $this->assertStringContainsString('山田太郎 様', $body);
        $this->assertStringContainsString('発送いたしました', $body);
        $this->assertStringContainsString('封筒A', $body);
    }

    public function test_csv_export_button_is_rendered_in_search_actions(): void
    {
        $this->actingAs($this->admin());
        $html = $this->get('/admin/orders')->assertOk()->getContent();

        $this->assertStringContainsString('CSV書き出し', $html);
        $this->assertStringContainsString(route('admin.orders.export'), $html);

        $csvPos = strpos($html, 'class="button-link button-csv"');
        $clearPos = strpos($html, 'class="button-link button-clear"');
        $searchPos = strpos($html, 'class="primary button-search"');

        $this->assertNotFalse($csvPos);
        $this->assertNotFalse($clearPos);
        $this->assertNotFalse($searchPos);
        $this->assertTrue($csvPos < $clearPos, 'CSV書き出しボタンは条件クリアボタンの左に配置されていること');
        $this->assertTrue($clearPos < $searchPos, '条件クリアボタンは検索ボタンの左に配置されていること');
    }

    public function test_csv_export_requires_authentication_and_role(): void
    {
        $this->get('/admin/orders/export')->assertRedirect(route('login'));
        DB::table('users')->insert(['username' => 'viewer2', 'password' => sha1('123secret'), 'role' => 'viewer', 'active' => 1]);
        $this->actingAs(User::where('username', 'viewer2')->first())->get('/admin/orders/export')->assertForbidden();
    }

    public function test_csv_export_outputs_all_matching_orders_with_headers_and_utf8_bom(): void
    {
        $this->seedOrders();
        $this->actingAs($this->admin());

        $res = $this->get('/admin/orders/export')->assertOk();
        $res->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $content = $res->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $content);

        $raw = substr($content, 3);
        $fp = fopen('php://memory', 'r+');
        fwrite($fp, $raw);
        rewind($fp);

        $rows = [];
        while (($row = fgetcsv($fp)) !== false) {
            $rows[] = $row;
        }
        fclose($fp);

        $this->assertCount(3, $rows);
        $this->assertSame(['注文日', '注文番号', '会社名', '担当者名', 'TEL', 'メールアドレス', '支払方法', '注文内容', '合計'], $rows[0]);

        $this->assertSame('B002', $rows[1][1]);
        $this->assertSame('有限会社ベータ', $rows[1][2]);
        $this->assertSame('鈴木花子', $rows[1][3]);
        $this->assertSame('06-3333-4444', $rows[1][4]);
        $this->assertSame('suzuki@beta.example', $rows[1][5]);
        $this->assertSame('郵便振込', $rows[1][6]);
        $this->assertStringContainsString("封筒B × 2\nOPPテープ × 1", $rows[1][7]);
        $this->assertSame('3550', $rows[1][8]);

        $this->assertSame('A001', $rows[2][1]);
        $this->assertSame('株式会社アルファ', $rows[2][2]);
        $this->assertSame('山田太郎', $rows[2][3]);
        $this->assertSame('03-1111-2222', $rows[2][4]);
        $this->assertSame('yamada@alpha.example', $rows[2][5]);
        $this->assertSame('銀行振込', $rows[2][6]);
        $this->assertStringContainsString("封筒A × 2\nダンボール箱 × 1", $rows[2][7]);
        $this->assertSame('3550', $rows[2][8]);
    }

    public function test_csv_export_respects_search_filters_and_sorting(): void
    {
        $this->seedOrders();
        $this->actingAs($this->admin());

        $res = $this->get('/admin/orders/export?company=アルファ')->assertOk();
        $content = $res->streamedContent();
        $this->assertStringContainsString('株式会社アルファ', $content);
        $this->assertStringNotContainsString('有限会社ベータ', $content);

        $res = $this->get('/admin/orders/export?shohin_name=OPP')->assertOk();
        $content = $res->streamedContent();
        $this->assertStringContainsString('有限会社ベータ', $content);
        $this->assertStringNotContainsString('株式会社アルファ', $content);

        $res = $this->get('/admin/orders/export?sort=company&dir=asc')->assertOk();
        $content = substr($res->streamedContent(), 3);
        $this->assertTrue(strpos($content, '有限会社ベータ') < strpos($content, '株式会社アルファ'));

        $res = $this->get('/admin/orders/export?sort=company&dir=desc')->assertOk();
        $content = substr($res->streamedContent(), 3);
        $this->assertTrue(strpos($content, '株式会社アルファ') < strpos($content, '有限会社ベータ'));

        $res = $this->get('/admin/orders?export=csv&company=ベータ')->assertOk();
        $res->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('有限会社ベータ', $res->streamedContent());
    }

    public function test_csv_export_handles_empty_results(): void
    {
        $this->seedOrders();
        $this->actingAs($this->admin());

        $res = $this->get('/admin/orders/export?company=該当なし')->assertOk();
        $content = substr($res->streamedContent(), 3);
        $this->assertSame("注文日,注文番号,会社名,担当者名,TEL,メールアドレス,支払方法,注文内容,合計\n", $content);
    }
}
