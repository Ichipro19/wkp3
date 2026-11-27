<?php

namespace Tests\Feature;

use App\Http\Controllers\AdminHolidayController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class HolidayAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Route::get('/test-holidays', [AdminHolidayController::class, 'index'])->name('admin.holidays.index');
        Route::post('/test-holidays', [AdminHolidayController::class, 'store'])->name('admin.holidays.store');
        Route::put('/test-holidays/{id}', [AdminHolidayController::class, 'update'])->name('admin.holidays.update');
        Route::delete('/test-holidays/{id}', [AdminHolidayController::class, 'destroy'])->name('admin.holidays.destroy');
    }

    private function payload(): array
    {
        return ['holiday_code' => 1, 'title' => 'GW休業', 'date_from' => '2026-05-04', 'date_to' => '2026-05-05', 'date_from_2' => '2026-05-07', 'date_to_2' => '2026-05-07', 'nohin_from' => '2026-05-01', 'nohin_to' => '2026-05-05', 'active' => 1, 'comments' => [1 => 'お知らせ', 5 => '封筒'], 'generate' => 1];
    }

    public function test_create_generate_edit_and_delete(): void
    {
        $this->post(route('admin.holidays.store'), $this->payload())->assertSessionHasNoErrors();
        $id = DB::table('holidays')->value('id');
        $this->assertSame(20, DB::table('holiday_dates')->count());
        $this->assertDatabaseHas('holiday_dates', ['holiday_id' => $id, 'category_id' => 1, 'hasso_date' => '2026-05-01', 'yotei_date' => '5/6（水）', 'order_flg' => 1]);
        $this->assertDatabaseHas('holiday_dates', ['holiday_id' => $id, 'category_id' => 1, 'hasso_date' => '2026-05-04', 'yotei_date' => 'GW休業', 'order_flg' => 0]);
        $this->get(route('admin.holidays.index', ['id' => $id]))->assertOk()->assertSee('休日管理');
        $dateId = DB::table('holiday_dates')->value('id');
        $data = $this->payload();
        unset($data['generate']);
        $data['dates'] = [$dateId => ['order_flg' => 0, 'yotei_date' => '変更']];
        $data['comments'][1] = '変更コメント';
        $this->put(route('admin.holidays.update', $id), $data)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('holiday_dates', ['id' => $dateId, 'yotei_date' => '変更', 'order_flg' => 0]);
        $this->assertDatabaseHas('holiday_comments', ['holiday_id' => $id, 'category_id' => 1, 'comment' => '変更コメント']);
        $this->delete(route('admin.holidays.destroy', $id))->assertRedirect();
        $this->assertDatabaseMissing('holidays', ['id' => $id]);
        $this->assertDatabaseMissing('holiday_dates', ['holiday_id' => $id]);
        $this->assertDatabaseMissing('holiday_comments', ['holiday_id' => $id]);
    }

    public function test_selection_only_lists_titled_holidays(): void
    {
        $id = DB::table('holidays')->insertGetId(['title' => '', 'comment' => '', 'active' => 0]);
        $titledId = DB::table('holidays')->insertGetId(['title' => '夏季休業', 'comment' => '', 'active' => 0]);

        $this->get(route('admin.holidays.index', ['id' => $titledId]))
            ->assertOk()
            ->assertSee('登録済みの休業設定')
            ->assertSee('夏季休業（非公開）')
            ->assertSee('id="holiday-selection"', false)
            ->assertDontSee('<option value="'.$id.'"', false)
            ->assertSee(route('admin.holidays.update', $titledId))
            ->assertSee('quill@1.3.7/dist/quill.min.js', false)
            ->assertSee('id="comment-editor"', false);
    }

    public function test_invalid_period_and_category_are_rejected(): void
    {
        $data = $this->payload();
        $data['date_to'] = '2026-05-01';
        $data['comments'] = [99 => '不正'];
        $this->post(route('admin.holidays.store'), $data)->assertSessionHasErrors(['date_to', 'comments']);
        $this->assertDatabaseCount('holidays', 0);
    }

    public function test_validation_errors_use_japanese_messages_and_field_names(): void
    {
        $data = $this->payload();
        $data['title'] = '';
        $data['date_to'] = '2026-05-01';
        $data['date_to_2'] = '';
        $data['comments'] = [99 => '不正'];

        $this->from(route('admin.holidays.index'))->post(route('admin.holidays.store'), $data)
            ->assertSessionHasErrors([
                'title' => 'タイトルを入力してください。',
                'date_to' => '休業終了日は休業開始日以降の日付を入力してください。',
                'date_to_2' => '追加の休業開始日を入力した場合は、追加の休業終了日も入力してください。',
                'comments' => '商品別コメントの形式が正しくありません。',
            ]);
    }
}