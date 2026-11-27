<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    /**
     * カート一覧表示
     */
    public function index()
    {
        $this->cartService->updateCartDetails();

        return view('cart.index', [
            'cart' => Session::get('meisai', []),
            'total' => Session::get('gokei', 0),
            'checkTakuhai' => $this->cartService->checkTakuhai()
        ]);
    }

    /**
     * カートに追加
     */
    public function add(Request $request)
    {
        $shohinId = $request->input('shohin_id');
        $quantity = (int)$request->input('quantity', 1);

        if ($shohinId && $quantity > 0) {
            $this->cartService->add($shohinId, $quantity);
        }

        return redirect()->route('cart.index');
    }

    /**
     * 一覧からまとめて商品追加
     */
    public function addAll(Request $request)
    {
        $inputs = $request->all();
        if (isset($inputs['data']['fm'])) {
            $inputs = array_merge($inputs, $inputs['data']['fm']);
        }

        foreach ($inputs as $key => $value) {
            if (preg_match('/^suryo_(\d+)$/', $key, $m)) {
                $shohinId = (int)$m[1];
                $qty = (int)$value;
                if ($qty > 0) {
                    $this->cartService->add($shohinId, $qty);
                }
            }
        }

        return redirect()->route('cart.index');
    }

    /**
     * カート内商品の数量更新
     */
    public function update(Request $request, $id)
    {
        $quantity = (int)$request->input('quantity', 1);
        $this->cartService->updateQuantity($id, $quantity);
        return redirect()->route('cart.index');
    }

    /**
     * カートから商品を削除
     */
    public function remove($id)
    {
        $this->cartService->remove($id);
        return redirect()->route('cart.index');
    }

    /**
     * 注文情報入力画面
     */
    public function checkout()
    {
        $this->cartService->updateCartDetails();
        if (empty(Session::get('meisai')) || !$this->cartService->checkTakuhai()) {
            return redirect()->route('cart.index');
        }

        return view('cart.checkout', $this->checkoutOptions() + [
            'customer' => Session::get('ctm_master', [])
        ]);
    }

    public function prepare(Request $request)
    {
        $this->cartService->updateCartDetails();
        if (empty(Session::get('meisai')) || !$this->cartService->checkTakuhai()) {
            return redirect()->route('cart.index');
        }

        $customer = $request->validate([
            'company' => ['required', 'string', 'max:50'],
            'busho' => ['nullable', 'string', 'max:50'],
            'tanto' => ['required', 'string', 'max:50'],
            'yubin' => ['required', 'regex:/^\d{3}-?\d{4}$/'],
            'todofuken' => ['required', 'string', 'max:10'],
            'jusho' => ['required', 'string', 'max:100'],
            'tatemonomei' => ['nullable', 'string', 'max:50'],
            'tel' => ['required', 'regex:/^0\d{1,4}-?\d{1,4}-?\d{4}$/'],
            'fax' => ['required', 'regex:/^0\d{1,4}-?\d{1,4}-?\d{4}$/'],
            'mail' => ['required', 'email', 'max:100'],
            'payment' => ['required', Rule::in(['1', '2'])],
            'renraku' => ['nullable', 'string'],
            'kojin' => ['accepted'],
        ], [
            'required' => ':attributeを入力してください。',
            'string' => ':attributeは文字列で入力してください。',
            'max' => ':attributeは:max文字以内で入力してください。',
            'yubin.regex' => '郵便番号は半角数字7桁で入力してください。',
            'tel.regex' => 'お電話番号を正しい形式で入力してください。',
            'fax.regex' => 'FAX番号を正しい形式で入力してください。',
            'mail.email' => 'メールアドレスを正しい形式で入力してください。',
            'payment.required' => 'お支払い方法を選択してください。',
            'payment.in' => 'お支払い方法を正しく選択してください。',
            'kojin.accepted' => '個人情報の取り扱いに同意してください。',
        ], [
            'company' => '御社名',
            'busho' => '部署名',
            'tanto' => 'ご担当者',
            'yubin' => '郵便番号',
            'todofuken' => '都道府県',
            'jusho' => '市区町村・番地',
            'tatemonomei' => '建物名',
            'tel' => 'お電話番号',
            'fax' => 'FAX番号',
            'mail' => 'メールアドレス',
            'payment' => 'お支払い方法',
            'renraku' => '連絡事項',
            'kojin' => '個人情報の取り扱い',
        ]);

        Session::put('ctm_master', $customer);
        Session::put('order_token', (string) Str::uuid());
        Session::put('order_cart_hash', hash('sha256', json_encode(Session::get('meisai'))));

        return redirect()->route('cart.confirm');
    }

    public function confirm()
    {
        $this->cartService->updateCartDetails();
        if (!$this->readyToOrder()) {
            return redirect()->route('cart.checkout');
        }

        return view('cart.confirm', $this->checkoutOptions() + [
            'customer' => Session::get('ctm_master'),
            'cart' => Session::get('meisai'),
            'totals' => $this->totals(),
            'sum' => Session::get('gokei'),
            'meisai_total' => Session::get('meisai_total'),
            'tax' => Session::get('tax'),
            'souryo' => Session::get('souryo'),
        ]);
    }

    private function checkoutOptions(): array
    {
        $prefectures = config('order.prefectures');

        return [
            'payment' => config('order.payment'),
            'todofuken' => array_combine($prefectures, $prefectures),
            'privacyText' => config('order.privacy_text'),
        ];
    }

    private function totals(): array
    {
        return [
            'meisai_total' => Session::get('meisai_total', 0),
            'tax' => Session::get('tax', 0),
            'souryo' => Session::get('souryo', 0),
            'gokei' => Session::get('gokei', 0),
        ];
    }

    private function readyToOrder(): bool
    {
        return Session::has('order_token') && Session::has('ctm_master')
            && !empty(Session::get('meisai')) && $this->cartService->checkTakuhai()
            && hash_equals(Session::get('order_cart_hash', ''), hash('sha256', json_encode(Session::get('meisai'))));
    }

    /**
     * 注文確定処理
     */
    public function store(OrderService $orders)
    {
        $this->cartService->updateCartDetails();
        if (!$this->readyToOrder()) {
            return redirect()->route('cart.index');
        }

        $orders->place(
            Session::get('order_token'), Session::get('ctm_master'), Session::get('meisai'),
            Session::get('meisai_total'), Session::get('tax'), Session::get('souryo'), Session::get('gokei')
        );
        $completed = [
            'salno' => OrderService::saleNumber(Session::get('order_token')),
            'cart' => Session::get('meisai'),
            'totals' => $this->totals(),
        ];
        $this->cartService->clear();
        Session::forget(['order_token', 'order_cart_hash']);
        Session::put('completed_order', $completed);

        return redirect()->route('cart.complete');
    }

    public function complete()
    {
        return view('cart.complete', Session::get('completed_order', []) + ['salno' => null]);
    }
}
