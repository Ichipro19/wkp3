<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\Holiday;
use App\Models\HolidayDate;
use App\Models\HolidayComment;
use Illuminate\Support\Facades\Session;

class HolidayService
{
    public function getPublicHoliday()
    {
        $request = request();
        if ($request->attributes->has('public_holiday')) {
            return $request->attributes->get('public_holiday');
        }

        $today = now()->toDateString();
        $holiday = Holiday::where('active', 1)
            ->whereDate('post_start', '<=', $today)
            ->whereDate('post_end', '>=', $today)
            ->orderByDesc('post_start')
            ->orderByDesc('id')
            ->first();

        $request->attributes->set('public_holiday', $holiday);

        return $holiday;
    }

    public function getPublicDetails($holiday)
    {
        return [
            'dates' => HolidayDate::where('holiday_id', $holiday->id)
                ->where('active', 1)
                ->orderBy('hasso_date')->orderBy('id')->get()->groupBy('category_id'),
            'comments' => HolidayComment::where('holiday_id', $holiday->id)
                ->orderBy('id')->get()->groupBy('category_id'),
        ];
    }

    public function getPublicCalendar($holiday)
    {
        $ranges = [];
        foreach ([[$holiday->date_from, $holiday->date_to], [$holiday->date_from_2, $holiday->date_to_2]] as [$from, $to]) {
            if ($from && $to && !str_starts_with((string) $from, '0000-00-00') && !str_starts_with((string) $to, '0000-00-00')) {
                $start = Carbon::parse($from)->startOfDay();
                $end = Carbon::parse($to)->startOfDay();
                if ($start->lte($end)) {
                    $ranges[] = [$start, $end];
                }
            }
        }

        $months = [];
        foreach ($ranges as [$start, $end]) {
            for ($month = $start->copy()->startOfMonth(); $month->lte($end); $month->addMonth()) {
                $months[$month->format('Y-m')] = $month->copy();
            }
        }
        ksort($months);

        $calendar = [];
        foreach ($months as $month) {
            $weeks = [[]];
            for ($i = 0; $i < $month->dayOfWeek; $i++) {
                $weeks[0][] = null;
            }
            for ($day = $month->copy(); $day->month === $month->month; $day->addDay()) {
                $closed = false;
                foreach ($ranges as [$start, $end]) {
                    if ($day->gte($start) && $day->lte($end)) {
                        $closed = true;
                    }
                }
                $weeks[count($weeks) - 1][] = [
                    'day' => $day->day,
                    'class' => $closed ? 'holiday' : ($day->isSunday() ? 'sunday' : ($day->isSaturday() ? 'saturday' : '')),
                ];
                if ($day->isSaturday() && $day->day < $day->daysInMonth) {
                    $weeks[] = [];
                }
            }
            while (count($weeks[count($weeks) - 1]) < 7) {
                $weeks[count($weeks) - 1][] = null;
            }
            $calendar[] = ['label' => $month->format('Y年n月'), 'weeks' => $weeks];
        }

        return $calendar;
    }

    public function formatDate($date)
    {
        if (!$date) return '';

        $date = Carbon::parse($date);
        return $date->format('n/j') . '(' . $this->getJapaneseDayOfWeek($date) . ')';
    }
    /**
     * 休業種別
     */
    public function getHolidayCodes()
    {
        return [1 => 'GW休業', 2 => '夏季休業', 3 => 'SW休業', 4 => '年末年始休業'];
    }

    /**
     * 商品種別
     */
    public function getCategories()
    {
        return [
            1 => '宅配袋',
            2 => 'チェーンストア統一伝票',
            3 => 'A4プリンタ帳票 カット紙',
            4 => '名刺',
            5 => '封筒'
        ];
    }

    /**
     * 祝日取得 (CakePHPのロジックを踏襲)
     */
    public function getHolidays($year, $code)
    {
        $holidays = [
            $year => [
                1 => ["0429", "0430", "0501", "0502", "0503", "0504", "0505"],
                2 => ["0811", "0812", "0813", "0814", "0815"],
                3 => ["0916", "0917", "0918", "0919", "0920", "0921", "0922", "0923"],
                4 => ["1229", "1230", "1231", "0101", "0102", "0103"],
            ]
        ];

        // 年末年始の場合、翌年の1月も含む可能性があるため、年をまたぐ処理が必要な場合は呼び出し側で調整
        if ($code == 4 && !isset($holidays[$year + 1])) {
             $holidays[$year + 1][4] = ["1229", "1230", "1231", "0101", "0102", "0103"];
        }

        return $holidays[$year][$code] ?? [];
    }

    /**
     * 指定された条件で休日プレビューデータをセッションにセットする
     */
    public function setPreview($holidayCode = null, $openFlg = 0)
    {
        if (empty($holidayCode)) {
            $month = (int)date('m');
            if ($month <= 5) $holidayCode = 1;
            elseif ($month <= 8) $holidayCode = 2;
            elseif ($month <= 9) $holidayCode = 3;
            else $holidayCode = 4;
        }

        $query = Holiday::where('holiday_code', $holidayCode);
        if ($openFlg == 1) {
            $query->where('active', 1);
        }
        $holiday = $query->first();

        if ($holiday) {
            Session::put('holiday_title', $holiday->title);
            // 本来はここで詳細な日付計算やコメントのセットを行う
            // CakePHPの setHoliday, setHolidayDates, setHolidayComments に相当する処理
        } else {
            Session::forget(['holiday_title', 'holiday_dates', 'holiday_comment']);
        }

        return $holiday;
    }

    /**
     * 営業日（納品予定日）の算出ロジック
     */
    public function calculateDeliveryDate($fromDate, $holidayDates, $holidayCodeName)
    {
        $from = Carbon::parse($fromDate);
        $cnt = 1;

        while (true) {
            $targetDate = $from->copy()->addDays($cnt);
            $dateStr = $targetDate->format('Y-m-d');
            $dateYmd = $targetDate->format('Ymd');

            // 休業期間中かチェック
            $isHoliday = false;
            foreach ($holidayDates as $h) {
                if ($dateYmd == $h) {
                    $isHoliday = true;
                    break;
                }
            }

            if ($isHoliday) {
                $cnt++;
                continue;
            }

            // 土日チェック
            if ($targetDate->isWeekend()) {
                $cnt++;
                continue;
            }

            // 祝日（日本の祝日判定が必要なら追加）

            // 届け日の確定
            return $targetDate->format('n/j') . '(' . $this->getJapaneseDayOfWeek($targetDate) . ')';
        }
    }

    private function getJapaneseDayOfWeek(Carbon $date)
    {
        $days = ['日', '月', '火', '水', '木', '金', '土'];
        return $days[$date->dayOfWeek];
    }
}
