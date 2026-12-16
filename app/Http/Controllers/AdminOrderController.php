<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminOrderController extends Controller
{
    private const SORTS = [
        'ordered_at' => 'MIN(sales.created)',
        'sal_no' => 'sales.sal_no',
        'company' => 'customers.company',
        'tanto' => 'customers.tanto',
        'tel' => 'customers.tel',
        'mail' => 'customers.mail',
        'payment' => 'customers.payment',
        'total' => 'SUM(sales.total)',
    ];

    public function index(Request $request)
    {
        if ($request->query('export') === 'csv') {
            return $this->export($request);
        }

        [$query, $filters, $sort, $dir] = $this->buildOrderQuery($request);

        $orders = $query->paginate(30)->withQueryString();
        $items = DB::table('sales')
            ->whereIn('sal_no', $orders->pluck('sal_no')->all())
            ->orderBy('meisai_no')
            ->get(['sal_no', 'customer_id', 'shohin_name', 'tanka', 'suryo'])
            ->groupBy(fn ($row) => $row->sal_no.'|'.$row->customer_id);

        return view('admin.orders.index', [
            'orders' => $orders,
            'items' => $items,
            'filters' => $filters,
            'sort' => $sort,
            'dir' => $dir,
            'payments' => config('order.payment'),
        ]);
    }

    public function export(Request $request)
    {
        [$query, $filters, $sort, $dir] = $this->buildOrderQuery($request);

        $orders = $query->get();
        $salNos = $orders->pluck('sal_no')->all();

        $items = collect();
        if (!empty($salNos)) {
            foreach (array_chunk($salNos, 500) as $chunk) {
                $chunkItems = DB::table('sales')
                    ->whereIn('sal_no', $chunk)
                    ->orderBy('meisai_no')
                    ->get(['sal_no', 'customer_id', 'shohin_name', 'tanka', 'suryo']);
                $items = $items->concat($chunkItems);
            }
        }
        $groupedItems = $items->groupBy(fn ($row) => $row->sal_no.'|'.$row->customer_id);

        $payments = config('order.payment');
        $filename = 'orders_'.now()->format('YmdHis').'.csv';

        return response()->streamDownload(function () use ($orders, $groupedItems, $payments) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                '注文日',
                '注文番号',
                '会社名',
                '担当者名',
                'TEL',
                'メールアドレス',
                '支払方法',
                '注文内容',
                '合計',
            ]);

            foreach ($orders as $order) {
                $key = $order->sal_no.'|'.$order->customer_id;
                $orderItems = $groupedItems[$key] ?? collect();
                $itemsText = $orderItems->map(fn ($item) => $item->shohin_name.' × '.number_format($item->suryo))->implode("\n");

                fputcsv($handle, [
                    $order->ordered_at ? substr((string) $order->ordered_at, 0, 10) : '',
                    $order->sal_no,
                    $order->company ?? '',
                    trim(($order->busho ? $order->busho.' ' : '').($order->tanto ?? '')),
                    $order->tel ?? '',
                    $order->mail ?? '',
                    $payments[$order->payment] ?? '',
                    $itemsText,
                    (int) $order->total,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function buildOrderQuery(Request $request): array
    {
        $todayStr = now()->format('Y-m-d');
        $defaultFrom = now()->subMonth()->format('Y-m-d');
        $defaultTo = now()->addMonth()->format('Y-m-d');

        if ($request->boolean('today')) {
            $request->merge([
                'date_from' => $todayStr,
                'date_to' => $todayStr,
                'today' => '1',
            ]);
            $request->query->set('date_from', $todayStr);
            $request->query->set('date_to', $todayStr);
            $request->query->set('today', '1');
        } elseif (!$request->has('date_from') && !$request->has('date_to')) {
            $request->merge([
                'date_from' => $defaultFrom,
                'date_to' => $defaultTo,
            ]);
            $request->query->set('date_from', $defaultFrom);
            $request->query->set('date_to', $defaultTo);
        }

        $filters = $request->validate([
            'date_from' => 'nullable|date_format:Y-m-d',
            'date_to' => 'nullable|date_format:Y-m-d|after_or_equal:date_from',
            'today' => 'nullable|in:0,1',
            'company' => 'nullable|string|max:100',
            'tanto' => 'nullable|string|max:100',
            'tel' => 'nullable|string|max:30',
            'mail' => 'nullable|string|max:100',
            'payment' => 'nullable|string|in:'.implode(',', array_keys(config('order.payment'))),
            'shohin_name' => 'nullable|string|max:100',
            'sort' => 'nullable|string|in:'.implode(',', array_keys(self::SORTS)),
            'dir' => 'nullable|string|in:asc,desc',
        ], [
            'date_format' => ':attributeは年-月-日の形式で入力してください。',
            'after_or_equal' => ':attributeは:date以降の日付を入力してください。',
            'max' => ':attributeは:max文字以内で入力してください。',
            'in' => ':attributeの選択内容が正しくありません。',
            'string' => ':attributeは文字列で入力してください。',
        ], [
            'date_from' => '注文日（開始）', 'date_to' => '注文日（終了）', 'today' => '本日の注文',
            'company' => '会社名', 'tanto' => '担当者名', 'tel' => 'TEL', 'mail' => 'メールアドレス',
            'payment' => '支払方法', 'shohin_name' => '商品名', 'sort' => '並び替え項目', 'dir' => '並び順',
        ]);
        $sort = $filters['sort'] ?? 'ordered_at';
        $dir = ($filters['dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

        $query = DB::table('sales')
            ->leftJoin('customers', 'customers.id', '=', 'sales.customer_id')
            ->select([
                'sales.sal_no', 'sales.customer_id',
                'customers.company', 'customers.busho', 'customers.tanto', 'customers.tel', 'customers.mail', 'customers.payment',
            ])
            ->selectRaw('MIN(sales.created) as ordered_at, SUM(sales.tanka * sales.suryo) as subtotal, SUM(sales.tax) as tax, SUM(sales.souryo) as shipping, SUM(sales.total) as total')
            ->groupBy('sales.sal_no', 'sales.customer_id', 'customers.company', 'customers.busho', 'customers.tanto', 'customers.tel', 'customers.mail', 'customers.payment')
            ->orderByRaw(self::SORTS[$sort].' '.$dir);
        if ($sort !== 'ordered_at') {
            $query->orderByRaw('MIN(sales.created) desc');
        }
        $query->orderByDesc('sales.sal_no');

        if (!empty($filters['date_from'])) {
            $query->where('sales.created', '>=', $filters['date_from'].' 00:00:00');
        }
        if (!empty($filters['date_to'])) {
            $query->where('sales.created', '<=', $filters['date_to'].' 23:59:59');
        }
        foreach (['company', 'tanto', 'tel', 'mail'] as $field) {
            if (isset($filters[$field]) && trim($filters[$field]) !== '') {
                $query->where('customers.'.$field, 'like', '%'.$this->escapeLike(trim($filters[$field])).'%');
            }
        }
        if (!empty($filters['payment'])) {
            $query->where('customers.payment', $filters['payment']);
        }
        if (!empty($filters['shohin_name']) && trim($filters['shohin_name']) !== '') {
            $escaped = $this->escapeLike(trim($filters['shohin_name']));
            $query->whereExists(function ($sub) use ($escaped) {
                $sub->select(DB::raw(1))
                    ->from('sales as item_match')
                    ->whereColumn('item_match.sal_no', 'sales.sal_no')
                    ->whereColumn('item_match.customer_id', 'sales.customer_id')
                    ->where('item_match.shohin_name', 'like', '%'.$escaped.'%');
            });
        }

        return [$query, $filters, $sort, $dir];
    }

    private function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }

    public static function shippingMailto(object $order, $items): string
    {
        $payments = config('order.payment');
        $shopName = config('order.from_name', 'Whiz Kid Project');
        $lines = [
            trim(($order->company ?? '')),
            trim(($order->busho ?? '').'　'.($order->tanto ?? '')).' 様',
            '',
            'この度は、Whiz Kid Projectをご利用いただき誠にありがとうございます。',
            '下記のご注文の商品を発送いたしましたのでご連絡いたします。',
            '',
            '【ご注文番号】'.$order->sal_no,
            '【ご注文日】'.($order->ordered_at ? substr((string) $order->ordered_at, 0, 10) : ''),
            '【お支払方法】'.($payments[$order->payment] ?? ''),
            '【ご注文明細】',
        ];
        foreach ($items as $item) {
            $lines[] = $item->shohin_name.'　× '.number_format($item->suryo);
        }
        $lines[] = '【合計】￥'.number_format((int) $order->total);
        $lines[] = '';
        $lines[] = '商品到着まで今しばらくお待ちください。';
        $lines[] = 'ご不明な点がございましたら、下記までご連絡ください。';
        $lines[] = '';
        $lines[] = '◆Whiz Kid Project--------------------------';
        $lines[] = '有限会社ウィズキッドプロジェクト  磯　奈美夫';
        $lines[] = '〒113-0031 東京都文京区根津2-23-5';
        $lines[] = 'TEL:03-3828-7253　FAX:03-3828-7254';
        $lines[] = 'HP: https://www.wkp.co.jp';
        $lines[] = 'E-mail: n_iso@wkp.co.jp';

        return 'mailto:'.rawurlencode((string) $order->mail)
            .'?subject='.rawurlencode('【'.$shopName.'】商品発送のご連絡（ご注文番号：'.$order->sal_no.'）')
            .'&body='.rawurlencode(implode("\r\n", $lines));
    }
}
