<?php

namespace App\Http\Controllers;

use App\Services\HolidayAdminService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminHolidayController extends Controller
{
    public function index(Request $request)
    {
        $holidays = DB::table('holidays')->orderBy('holiday_code')->get()->filter(fn ($item) => trim((string) $item->title) !== '');
        $holiday = $request->filled('id') ? $holidays->firstWhere('id', (int) $request->query('id')) : null;
        $dates = $holiday ? DB::table('holiday_dates')->where('holiday_id', $holiday->id)->orderBy('hasso_date')->get()->groupBy('category_id') : collect();
        $comments = $holiday ? DB::table('holiday_comments')->where('holiday_id', $holiday->id)->pluck('comment', 'category_id') : collect();

        return view('admin.holidays.index', compact('holidays', 'holiday', 'dates', 'comments'));
    }

    public function store(Request $request, HolidayAdminService $service)
    {
        $service->save($this->validateData($request));
        return redirect()->route('admin.holidays.index')->with('status', '休日を登録しました。');
    }

    public function update(Request $request, $id, HolidayAdminService $service)
    {
        $service->save($this->validateData($request, (int) $id), (int) $id);
        return redirect()->route('admin.holidays.index', ['id' => $id])->with('status', '休日を更新しました。');
    }

    public function destroy($id, HolidayAdminService $service)
    {
        $service->delete((int) $id);
        return redirect()->route('admin.holidays.index')->with('status', '休日を削除しました。');
    }

    private function validateData(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'holiday_code' => ['required', 'integer', Rule::in(array_keys(HolidayAdminService::TYPES)), Rule::unique('holidays', 'holiday_code')->ignore($id)],
            'title' => 'required|string|max:50',
            'post_start' => 'nullable|date', 'post_end' => 'nullable|date|after_or_equal:post_start',
            'date_from' => 'required|date_format:Y-m-d', 'date_to' => 'required|date_format:Y-m-d|after_or_equal:date_from',
            'date_from_2' => 'nullable|required_with:date_to_2|date_format:Y-m-d', 'date_to_2' => 'nullable|required_with:date_from_2|date_format:Y-m-d|after_or_equal:date_from_2',
            'nohin_from' => 'required|date_format:Y-m-d', 'nohin_to' => ['required', 'date_format:Y-m-d', 'after_or_equal:nohin_from', function ($attribute, $value, $fail) use ($request) {
                $from = $request->input('nohin_from');
                if (is_string($from) && is_string($value) && strtotime($from) && strtotime($value) && Carbon::parse($value)->gt(Carbon::parse($from)->addDays(366))) {
                    $fail('納品期間は367日以内にしてください。');
                }
            }],
            'comment' => 'nullable|string', 'active' => 'sometimes|boolean', 'generate' => 'sometimes|boolean',
            'dates' => 'sometimes|array', 'dates.*.order_flg' => 'sometimes|boolean', 'dates.*.yotei_date' => 'nullable|string|max:30',
            'comments' => 'sometimes|array:1,2,3,4,5', 'comments.*' => 'nullable|string',
        ], [
            'required' => ':attributeを入力してください。',
            'required_with' => ':otherを入力した場合は、:attributeも入力してください。',
            'integer' => ':attributeは整数で指定してください。',
            'in' => ':attributeの選択内容が正しくありません。',
            'unique' => ':attributeは既に登録されています。',
            'string' => ':attributeは文字列で入力してください。',
            'max' => ':attributeは:max文字以内で入力してください。',
            'date' => ':attributeは有効な日付を入力してください。',
            'date_format' => ':attributeは年-月-日の形式で入力してください。',
            'after_or_equal' => ':attributeは:date以降の日付を入力してください。',
            'boolean' => ':attributeの値が正しくありません。',
            'array' => ':attributeの形式が正しくありません。',
        ], [
            'holiday_code' => '休業種別', 'title' => 'タイトル',
            'post_start' => '公開開始日', 'post_end' => '公開終了日',
            'date_from' => '休業開始日', 'date_to' => '休業終了日',
            'date_from_2' => '追加の休業開始日', 'date_to_2' => '追加の休業終了日',
            'nohin_from' => '納品開始日', 'nohin_to' => '納品終了日',
            'comment' => '休業案内', 'active' => '公開設定', 'generate' => '日程の自動作成',
            'dates' => '日程', 'dates.*.order_flg' => '受付可否', 'dates.*.yotei_date' => 'お届け予定日',
            'comments' => '商品別コメント', 'comments.*' => '商品別コメント',
        ]);
    }
}