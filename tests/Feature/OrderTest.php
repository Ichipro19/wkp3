<?php

namespace Tests\Feature;

use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_is_saved_and_mailed_only_once(): void
    {
        Schema::dropIfExists('orders');
        Mail::shouldReceive('raw')->once()->withArgs(function ($body, $callback) {
            return str_contains($body, "【ご注文番号】\na0b1c2d3111144448888")
                && str_contains($body, '銀行振込')
                && str_contains($body, '0531925')
                && str_contains($body, '商品2')
                && str_contains($body, '合計：￥220');
        });
        $customer = ['company' => '会社', 'tanto' => '担当', 'yubin' => '123-4567', 'todofuken' => '東京都', 'jusho' => '住所', 'tel' => '03-1234-5678', 'fax' => '03-1234-5678', 'mail' => 'customer@example.com', 'payment' => '1', 'kojin' => '1'];
        $items = [
            ['shohin_id' => 1, 'shohin_name' => str_repeat('商品', 60), 'suryo' => 1, 'tanka' => 100, 'syokei' => 100],
            ['shohin_id' => 2, 'shohin_name' => '商品2', 'suryo' => 1, 'tanka' => 100, 'syokei' => 100],
        ];
        $service = app(OrderService::class);
        $id = 'a0b1c2d3-1111-4444-8888-123456789abc';
        $service->place($id, $customer, $items, 200, 20, 0, 220);
        $service->place($id, $customer, $items, 200, 20, 0, 220);
        $service->place('a0b1c2d3-1111-4444-8888-abcdefabcdef', $customer, $items, 200, 20, 0, 220);
        $this->assertSame(1, DB::table('customers')->count());
        $this->assertSame(2, DB::table('sales')->count());
        $this->assertSame($items[0]['shohin_name'], DB::table('sales')->where('meisai_no', 1)->value('shohin_name'));
        $this->assertSame(OrderService::saleNumber($id), DB::table('sales')->value('sal_no'));
        $this->assertEquals(20, DB::table('sales')->sum('tax'));
        $this->assertEquals(220, DB::table('sales')->sum('total'));
    }

    public function test_order_mail_displays_postal_payment_and_customer_details(): void
    {
        $body = view('emails.order', [
            'customer' => ['company' => '会社 & 商店', 'tanto' => '担当', 'fax' => '03-1111-2222', 'renraku' => "連絡\n事項"],
            'items' => [['shohin_name' => '商品', 'tanka' => 1200, 'suryo' => 2]],
            'saleNumber' => '123', 'orderDate' => '2026/11/26', 'payment' => '郵便振込',
            'subtotal' => 2400, 'tax' => 240, 'shipping' => 0, 'total' => 2640,
        ])->render();

        $this->assertStringContainsString('会社 & 商店', $body);
        $this->assertStringContainsString('03-1111-2222', $body);
        $this->assertStringContainsString("連絡\n事項", $body);
        $this->assertStringContainsString('00100-5-706629', $body);
        $this->assertStringNotContainsString('0531925', $body);
        $this->assertStringContainsString('￥2,640', $body);
    }

    public function test_empty_order_is_rejected_without_writes_or_mail(): void
    {
        Mail::shouldReceive('raw')->never();
        try {
            app(OrderService::class)->place('empty', [], [], 0, 0, 0, 0);
            $this->fail('Empty orders must be rejected.');
        } catch (\InvalidArgumentException $e) {
            $this->assertSame(0, DB::table('customers')->count());
            $this->assertSame(0, DB::table('sales')->count());
        }
    }

    public function test_failed_sale_rolls_back_customer_and_details(): void
    {
        Mail::shouldReceive('raw')->never();
        $items = [
            ['shohin_id' => 1, 'shohin_name' => '商品', 'suryo' => 1, 'tanka' => 100, 'syokei' => 100],
            ['shohin_id' => 2, 'shohin_name' => null, 'suryo' => 1, 'tanka' => 100, 'syokei' => 100],
        ];
        try {
            app(OrderService::class)->place('failed', ['company' => '会社'], $items, 200, 20, 0, 220);
            $this->fail('Invalid sale must fail.');
        } catch (\Illuminate\Database\QueryException $e) {
            $this->assertSame(0, DB::table('customers')->count());
            $this->assertSame(0, DB::table('sales')->count());
        }
    }

    public function test_direct_submission_does_not_create_an_order(): void
    {
        $this->post(route('cart.store'))->assertRedirect(route('cart.index'));
        $this->assertSame(0, DB::table('sales')->count());
        $this->assertSame(0, DB::table('customers')->count());
    }

    public function test_invalid_customer_is_rejected(): void
    {
        DB::table('shohin')->insert(['id' => 1, 'name' => '商品', 'tanka' => 100, 'category_id' => 2]);
        $this->withSession(['cart' => [['id' => 1, 'suryo' => 1]]])
            ->post(route('cart.confirm.prepare'), ['company' => ''])
            ->assertSessionHasErrors(['company', 'mail', 'kojin']);
        $this->assertSame(0, DB::table('sales')->count());
        $this->assertSame(0, DB::table('customers')->count());
    }

    public function test_checkout_validation_messages_are_in_japanese(): void
    {
        DB::table('shohin')->insert(['id' => 1, 'name' => '商品', 'tanka' => 100, 'category_id' => 2]);
        $customer = ['company' => '会社', 'tanto' => '担当', 'yubin' => '123', 'todofuken' => '東京都', 'jusho' => '住所', 'tel' => 'abc', 'fax' => 'abc', 'mail' => 'invalid', 'payment' => '3'];

        $this->withSession(['cart' => [['id' => 1, 'suryo' => 1]]])
            ->post(route('cart.confirm.prepare'), $customer)
            ->assertSessionHasErrors([
                'yubin' => '郵便番号は半角数字7桁で入力してください。',
                'tel' => 'お電話番号を正しい形式で入力してください。',
                'fax' => 'FAX番号を正しい形式で入力してください。',
                'mail' => 'メールアドレスを正しい形式で入力してください。',
                'payment' => 'お支払い方法を正しく選択してください。',
                'kojin' => '個人情報の取り扱いに同意してください。',
            ]);
    }

    public function test_checkout_confirmation_and_completion_view_contract(): void
    {
        Mail::shouldReceive('raw')->once();
        DB::table('shohin')->insert(['id' => 1, 'name' => '商品', 'tanka' => 100, 'category_id' => 2]);
        $customer = ['company' => '会社', 'tanto' => '担当', 'yubin' => '123-4567', 'todofuken' => '東京都', 'jusho' => '住所', 'tel' => '03-1234-5678', 'fax' => '03-1234-5678', 'mail' => 'customer@example.com', 'payment' => '1', 'kojin' => '1'];

        $this->withSession(['cart' => [['id' => 1, 'suryo' => 2]]])
            ->get(route('cart.checkout'))
            ->assertOk()->assertViewHas('customer')->assertViewHas('payment', config('order.payment'))
            ->assertViewHas('todofuken')->assertViewHas('privacyText', config('order.privacy_text'));
        $this->post(route('cart.confirm.prepare'), $customer)->assertRedirect(route('cart.confirm'));
        $this->get(route('cart.confirm'))->assertOk()
            ->assertViewHas('customer')->assertViewHas('cart')
            ->assertViewHas('totals', ['meisai_total' => 200, 'tax' => 20, 'souryo' => 0, 'gokei' => 220])
            ->assertViewHas('payment', config('order.payment'))->assertViewHas('todofuken')
            ->assertViewHas('privacyText', config('order.privacy_text'));
        $this->post(route('cart.store'))->assertRedirect(route('cart.complete'));
        $saleNumber = DB::table('sales')->value('sal_no');
        $this->get(route('cart.complete'))->assertOk()->assertViewHas('salno', $saleNumber)
            ->assertViewHas('cart')->assertViewHas('totals');
    }

    public function test_order_logs_info_with_sale_number_and_customer_id(): void
    {
        Mail::shouldReceive('raw')->once();
        Log::shouldReceive('info')->once()->withArgs(function ($message, $context) {
            return $message === '注文完了'
                && !empty($context['sal_no'])
                && !empty($context['customer_id'])
                && $context['total'] === 220;
        });

        $customer = ['company' => '会社', 'tanto' => '担当', 'yubin' => '123-4567', 'todofuken' => '東京都', 'jusho' => '住所', 'tel' => '03-1234-5678', 'fax' => '03-1234-5678', 'mail' => 'customer@example.com', 'payment' => '1', 'kojin' => '1'];
        $items = [
            ['shohin_id' => 1, 'shohin_name' => '商品', 'suryo' => 1, 'tanka' => 100, 'syokei' => 100],
        ];
        $service = app(OrderService::class);
        $service->place('a0b1c2d3-1111-4444-8888-123456789abc', $customer, $items, 200, 20, 0, 220);
    }
}
