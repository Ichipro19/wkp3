<?php

namespace Tests\Feature;

use App\Services\HolidayRichText;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class HolidayPublicTest extends TestCase
{
    use RefreshDatabase;

    public function test_rich_text_is_sanitized_and_legacy_newlines_are_preserved(): void
    {
        $this->assertSame('', HolidayRichText::render(null));
        $this->assertSame('旧案内<br>次の行', HolidayRichText::render("旧案内\n次の行"));
        $this->assertSame('<p>お知らせ <strong>重要</strong></p><ul><li>項目</li></ul>',
            HolidayRichText::render('<p onclick="alert(1)">お知らせ <strong style="color:red">重要</strong></p><ul><li>項目</li></ul><script>alert(1)</script><style>危険</style>'));
        $this->assertSame('安全<strong>太字</strong>', HolidayRichText::render('<a href="javascript:alert(1)">安全<strong>太字</strong></a>'));
    }

    public function test_rich_text_preserves_only_valid_span_colors(): void
    {
        $this->assertSame(
            '<p><span style="color: rgb(255, 0, 10); background-color: #abc">色<strong>付き</strong></span></p>',
            HolidayRichText::render('<p><span class="ql-color" onclick="alert(1)" style="color: rgb(255, 0, 10); background-color: #abc; font-size: 99px">色<strong>付き</strong></span></p>')
        );
        $this->assertSame('<span style="color: #AABBCC">色</span>', HolidayRichText::render('<span style="COLOR: #AABBCC">色</span>'));
        $this->assertSame('安全', HolidayRichText::render('<span style="color: rgb(256, 0, 0); background-color: url(javascript:alert(1))">安全</span>'));
        $this->assertSame('<span style="color: #fff">安全</span>', HolidayRichText::render('<span style="color: #fff; background-color: red!important; behavior: url(x)">安全</span>'));
        $this->assertSame('安全', HolidayRichText::render('<span style="color: expression(alert(1)); background-color: var(--x)">安全</span>'));
        $this->assertSame('旧<strong>案内</strong>', HolidayRichText::render('<span class="legacy">旧<strong>案内</strong></span>'));
    }

    public function test_public_holiday_comment_renders_only_safe_formatting(): void
    {
        $this->travelTo(now()->setDate(2026, 8, 1)->startOfDay());
        DB::table('holidays')->insert([
            'title' => '夏季休業', 'holiday_code' => 2, 'post_start' => '2026-08-01',
            'post_end' => '2026-08-31', 'comment' => '<p onclick="alert(1)">案内<span style="color: rgb(255, 0, 0); background-color: #ffff00" onclick="alert(1)"><strong>重要</strong></span></p><script>悪意</script>', 'active' => 1,
        ]);

        $this->get('/holiday')->assertOk()->assertSee('<p>案内<span style="color: rgb(255, 0, 0); background-color: #ffff00"><strong>重要</strong></span></p>', false)
            ->assertDontSee('onclick=', false)->assertDontSee('悪意');
    }

    public function test_public_pages_and_holiday_details_show_current_active_record(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 20)->setTime(12, 0));
        DB::table('holidays')->insert([
            'id' => 1, 'holiday_code' => 4, 'title' => '年末休業のお知らせ',
            'post_start' => '2026-12-20 23:59:59', 'post_end' => '2026-12-20 00:00:00',
            'date_from' => '2026-12-29', 'date_to' => '2027-01-03',
            'date_from_2' => '2027-01-05', 'date_to_2' => '2027-01-06',
            'nohin_to' => '2027-01-04', 'comment' => "お知らせ\n<script>危険</script>", 'active' => 1,
        ]);
        DB::table('holiday_dates')->insert([
            ['holiday_id' => 1, 'category_id' => 1, 'hasso_date' => '2026-12-28', 'order_flg' => 1, 'yotei_date' => '1月4日', 'active' => 1],
            ['holiday_id' => 1, 'category_id' => 1, 'hasso_date' => '2026-12-29', 'order_flg' => 0, 'yotei_date' => '非表示日程', 'active' => 0],
        ]);
        DB::table('holiday_comments')->insert(['holiday_id' => 1, 'category_id' => 1, 'comment' => "注意\n<script>コメント</script>"]);

        $this->get('/')->assertOk()->assertSee('年末休業のお知らせ')->assertSee('12/29(火)');
        $this->get('/contact.html')->assertOk()->assertSee('年末休業のお知らせ');
        $this->get('/holiday')->assertOk()->assertSee('1/6(水)')->assertSee('12/28(月)')
            ->assertSee('1月4日')->assertSee('注意')->assertSee('&lt;script&gt;コメント&lt;/script&gt;', false)
            ->assertSee('営業日カレンダー')->assertSee('2026年12月')->assertSee('2027年1月')
            ->assertSee('<td class="holiday">29</td>', false)->assertSee('<td class="holiday">5</td>', false)
            ->assertSee('<td class="sunday">27</td>', false)->assertSee('<td class="saturday">26</td>', false)
            ->assertSee('業務開始：1/4(月)より')->assertSee('1/4(月)以降のご返答')
            ->assertSee('余裕を持ったご発注')->assertSee('一部の地域')->assertSee('03-3828-7253')
            ->assertDontSee('<script>危険</script>', false)->assertDontSee('非表示日程');
    }

    public function test_incomplete_periods_and_unset_resumption_are_not_invented(): void
    {
        $this->travelTo(now()->setDate(2026, 8, 1)->startOfDay());
        DB::table('holidays')->insert([
            'title' => '夏季休業', 'holiday_code' => 2, 'post_start' => '2026-08-01',
            'post_end' => '2026-08-31', 'date_from' => '2026-08-10', 'date_to' => null,
            'comment' => '', 'active' => 1,
        ]);

        $this->get('/holiday')->assertOk()->assertDontSee('営業日カレンダー')
            ->assertDontSee('業務開始：')->assertDontSee('以降のご返答');
    }

    public function test_non_public_records_and_stale_session_are_not_shown(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 20)->startOfDay());
        DB::table('holidays')->insert([
            ['title' => '無効', 'post_start' => '2026-12-01', 'post_end' => '2026-12-31', 'comment' => '', 'active' => 0],
            ['title' => '開始前', 'post_start' => '2026-12-21', 'post_end' => '2026-12-31', 'comment' => '', 'active' => 1],
            ['title' => '終了後', 'post_start' => '2026-12-01', 'post_end' => '2026-12-19', 'comment' => '', 'active' => 1],
            ['title' => '期間未設定', 'post_start' => null, 'post_end' => null, 'comment' => '', 'active' => 1],
        ]);

        $this->withSession(['holiday_title' => '古い案内'])->get('/')
            ->assertOk()->assertDontSee('古い案内')->assertDontSee('無効')->assertDontSee('開始前')->assertDontSee('終了後');
        $this->get('/holiday')->assertOk()->assertSee('現在、公開中の休業日案内はありません。')
            ->assertDontSee('期間未設定');
    }
}