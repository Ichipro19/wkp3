<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\HolidayService;
use App\Models\Holiday;
use Illuminate\Support\Facades\Session;

class HolidayController extends Controller
{
    protected $holidayService;

    public function __construct(HolidayService $holidayService)
    {
        $this->holidayService = $holidayService;
    }

    /**
     * フロント：休日案内ページ
     */
    public function show(Request $request)
    {
        $holiday = $this->holidayService->getPublicHoliday();

        if (!$holiday) {
            return view('holiday.end');
        }

        return view('holiday.show', [
            'holiday' => $holiday,
            'categories' => $this->holidayService->getCategories(),
            'details' => $this->holidayService->getPublicDetails($holiday),
            'calendar' => $this->holidayService->getPublicCalendar($holiday),
            'holidayService' => $this->holidayService,
        ]);
    }

    /**
     * 管理画面：休日一覧・登録（WKP1のindex/addを統合）
     */
    public function index()
    {
        // 実際には認証ミドルウェアで保護する
        $holidays = Holiday::orderBy('created_at', 'desc')->get();
        return view('admin.holiday.index', [
            'holidays' => $holidays,
            'codes' => $this->holidayService->getHolidayCodes()
        ]);
    }
}
