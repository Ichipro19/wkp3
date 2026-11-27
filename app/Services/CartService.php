<?php

namespace App\Services;

use App\Models\Shohin;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;

class CartService
{
    /**
     * カートに商品を追加する
     */
    public function add($shohinId, $quantity)
    {
        $cart = Session::get('cart', []);

        $exists = false;
        foreach ($cart as &$item) {
            if ($item['id'] == $shohinId) {
                $item['suryo'] = $quantity;
                $exists = true;
                break;
            }
        }

        if (!$exists) {
            $cart[] = [
                'id' => $shohinId,
                'suryo' => $quantity
            ];
        }

        Session::put('cart', $cart);
        $this->updateCartDetails();
    }

    /**
     * 数量更新
     */
    public function updateQuantity($shohinId, $quantity)
    {
        $cart = Session::get('cart', []);

        if ($quantity <= 0) {
            $this->remove($shohinId);
            return;
        }

        foreach ($cart as &$item) {
            if ($item['id'] == $shohinId) {
                $item['suryo'] = $quantity;
                break;
            }
        }

        Session::put('cart', $cart);
        $this->updateCartDetails();
    }

    /**
     * カートから商品を削除する
     */
    public function remove($shohinId)
    {
        $cart = Session::get('cart', []);
        $cart = array_values(array_filter($cart, function ($item) use ($shohinId) {
            return $item['id'] != $shohinId;
        }));

        Session::put('cart', $cart);
        $this->updateCartDetails();
    }

    /**
     * カート内容の再計算
     */
    public function updateCartDetails()
    {
        $cart = Session::get('cart', []);
        $meisai = [];
        $total = 0;
        $totalQuantity = 0;

        $shohins = Shohin::whereIn('id', array_column($cart, 'id'))->get()->keyBy('id');

        foreach ($cart as $index => $item) {
            $shohin = $shohins->get($item['id']);
            if (!$shohin) continue;

            $syokei = $item['suryo'] * $shohin->tanka;

            $meisai[] = [
                'no' => $index + 1,
                'shohin_id' => $item['id'],
                'shohin_name' => $shohin->name,
                'suryo' => $item['suryo'],
                'tanka' => $shohin->tanka,
                'syokei' => $syokei,
                'category_id' => $shohin->category_id,
                'image' => $shohin->image_url,
                'tani' => $shohin->tani,
            ];

            $total += $syokei;
            $totalQuantity += $item['suryo'];
        }

        $tax = (int)round($total * 0.1);
        $souryo = 0; // WKP1では基本0円（全国送料無料）

        Session::put('meisai', $meisai);
        Session::put('meisai_total', $total);
        Session::put('tax', $tax);
        Session::put('souryo', $souryo);
        Session::put('gokei', $total + $tax + $souryo);
        Session::put('total_quantity', $totalQuantity);
    }

    /**
     * 宅配袋2包以上チェック
     */
    public function checkTakuhai()
    {
        $meisai = Session::get('meisai', []);
        $cnt = 0;
        foreach ($meisai as $item) {
            if ($item['category_id'] == 1) { // 1: 宅配袋
                $cnt += $item['suryo'];
            }
        }

        if ($cnt == 1) {
            return false;
        }
        return true;
    }

    /**
     * セッションのクリア
     */
    public function clear()
    {
        Session::forget([
            'cart',
            'meisai',
            'ctm_master',
            'kojin',
            'customer_id',
            'salno',
            'meisai_total',
            'tax',
            'souryo',
            'gokei',
            'total_quantity'
        ]);
    }
}
