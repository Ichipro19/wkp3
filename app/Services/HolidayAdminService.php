<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class HolidayAdminService
{
    public const TYPES = [1 => 'GW休業', 2 => '夏季休業', 3 => 'SW休業', 4 => '年末年始休業'];
    public const CATEGORIES = [1 => '宅配袋', 2 => 'チェーンストア統一伝票', 3 => 'A4プリンタ帳票 カット紙', 4 => '名刺', 5 => '封筒'];

    public function save(array $data, ?int $id = null): void
    {
        DB::transaction(function () use ($data, $id) {
            $fields = collect($data)->only(['holiday_code', 'title', 'post_start', 'post_end', 'date_from', 'date_to', 'date_from_2', 'date_to_2', 'nohin_from', 'nohin_to', 'comment', 'active'])->all();
            $fields['active'] = $data['active'] ?? 0;
            $fields['comment'] = $data['comment'] ?? '';
            $fields['modified'] = now();
            if ($id === null) {
                $fields['created'] = now();
                $id = DB::table('holidays')->insertGetId($fields);
            } else {
                DB::table('holidays')->where('id', $id)->lockForUpdate()->first() ?? abort(404);
                DB::table('holidays')->where('id', $id)->update($fields);
            }

            if (!empty($data['generate'])) {
                DB::table('holiday_dates')->where('holiday_id', $id)->delete();
                $this->generateDates($id, $data);
            } elseif (isset($data['dates'])) {
                foreach ($data['dates'] as $dateId => $date) {
                    DB::table('holiday_dates')->where('holiday_id', $id)->where('id', $dateId)->update([
                        'order_flg' => $date['order_flg'] ?? 0,
                        'yotei_date' => $date['yotei_date'] ?? null,
                        'modified' => now(),
                    ]);
                }
            }
            if (isset($data['comments'])) {
                foreach ($data['comments'] as $category => $comment) {
                    $query = DB::table('holiday_comments')->where('holiday_id', $id)->where('category_id', $category);
                    if ($query->exists()) {
                        $query->update(['comment' => $comment, 'modified' => now()]);
                    } else {
                        DB::table('holiday_comments')->insert(['holiday_id' => $id, 'category_id' => $category, 'comment' => $comment, 'created' => now(), 'modified' => now()]);
                    }
                }
            }
        });
    }

    private function generateDates(int $id, array $data): void
    {
        $isClosed = function (Carbon $date) use ($data) {
            $day = $date->format('Y-m-d');
            return ($day >= $data['date_from'] && $day <= $data['date_to'])
                || (!empty($data['date_from_2']) && $day >= $data['date_from_2'] && $day <= $data['date_to_2']);
        };
        $end = Carbon::parse($data['nohin_to']);
        for ($day = Carbon::parse($data['nohin_from']); $day->lte($end); $day->addDay()) {
            $closed = $isClosed($day);
            $order = !$closed && !$day->isWeekend();
            $delivery = $day->copy()->addDay();
            while ($delivery->isWeekend() || $isClosed($delivery)) {
                $delivery->addDay();
            }
            $value = $closed ? self::TYPES[$data['holiday_code']] : ($order ? $delivery->format('n/j').'（'.['日', '月', '火', '水', '木', '金', '土'][$delivery->dayOfWeek].'）' : '×');
            foreach (range(1, 4) as $category) {
                DB::table('holiday_dates')->insert(['holiday_id' => $id, 'category_id' => $category, 'hasso_date' => $day->format('Y-m-d'), 'order_flg' => $order, 'yotei_date' => $value, 'active' => 1, 'created' => now(), 'modified' => now()]);
            }
        }
    }

    public function delete(int $id): void
    {
        DB::transaction(function () use ($id) {
            DB::table('holidays')->where('id', $id)->lockForUpdate()->first() ?? abort(404);
            DB::table('holiday_dates')->where('holiday_id', $id)->delete();
            DB::table('holiday_comments')->where('holiday_id', $id)->delete();
            DB::table('holidays')->where('id', $id)->delete();
        });
    }
}