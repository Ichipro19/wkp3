<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OrderService
{
    public static function saleNumber(string $id): string
    {
        return substr(str_replace('-', '', $id), 0, 20);
    }

    public function place(string $id, array $customer, array $items, int $subtotal, int $tax, int $shipping, int $total): void
    {
        if ($items === []) {
            throw new \InvalidArgumentException('注文明細がありません。');
        }

        $connection = DB::connection();
        $mysql = $connection->getDriverName() === 'mysql';
        $saleNumber = self::saleNumber($id);
        $lockName = 'order:'.$saleNumber;
        if ($mysql) {
            if ($connection->transactionLevel() !== 0) {
                throw new \RuntimeException('注文は既存のトランザクション内では保存できません。');
            }
            $lock = $connection->selectOne('SELECT GET_LOCK(?, 10) AS acquired', [$lockName], false);
            if (!$lock || (int) $lock->acquired !== 1) {
                throw new \RuntimeException('注文のロックを取得できませんでした。');
            }
        }

        $customerId = null;
        try {
            $created = $connection->transaction(function () use ($connection, $mysql, $saleNumber, $customer, $items, $tax, $shipping, $total, &$customerId) {
                $now = now();
                $sales = $connection->table('sales')->where('sal_no', $saleNumber);
                if ($mysql) {
                    $sales->lockForUpdate();
                }
                if ($sales->exists()) {
                    return false;
                }

                $data = array_intersect_key($customer, array_flip([
                    'company', 'busho', 'tanto', 'yubin', 'todofuken', 'jusho', 'tatemonomei',
                    'tel', 'fax', 'mail', 'payment', 'renraku',
                ]));
                $customerId = $connection->table('customers')->insertGetId($data + ['created' => $now, 'modified' => $now]);
                foreach ($items as $index => $item) {
                    $connection->table('sales')->insert([
                        'sal_no' => $saleNumber,
                        'customer_id' => (string) $customerId,
                        'meisai_no' => $index + 1,
                        'shohin_id' => $item['shohin_id'],
                        'shohin_name' => $item['shohin_name'],
                        'tanka' => $item['tanka'],
                        'suryo' => $item['suryo'],
                        'tax' => $index === 0 ? $tax : 0,
                        'souryo' => $index === 0 ? $shipping : 0,
                        'total' => $index === 0 ? $total : 0,
                        'created' => $now,
                        'modified' => $now,
                    ]);
                }
                return true;
            });
        } finally {
            if ($mysql) {
                $connection->selectOne('SELECT RELEASE_LOCK(?) AS released', [$lockName], false);
            }
        }

        if (!$created) {
            return;
        }

        Log::info('注文完了', [
            'sal_no' => $saleNumber,
            'customer_id' => $customerId,
            'company' => $customer['company'] ?? null,
            'tanto' => $customer['tanto'] ?? null,
            'mail' => $customer['mail'] ?? null,
            'total' => $total,
            'items_count' => count($items),
        ]);

        try {
            $body = view('emails.order', [
                'customer' => $customer, 'items' => $items, 'saleNumber' => $saleNumber,
                'orderDate' => now()->format('Y/m/d'), 'payment' => config('order.payment')[$customer['payment']] ?? '',
                'subtotal' => $subtotal, 'tax' => $tax, 'shipping' => $shipping, 'total' => $total,
            ])->render();
            Mail::raw($body, function ($message) use ($customer) {
                $message->from(config('order.from_address'), config('order.from_name'))
                    ->to($customer['mail'])->subject('ご注文ありがとうございます');
                if (config('order.bcc')) {
                    $message->bcc(config('order.bcc'));
                }
            });
        } catch (\Throwable $e) {
            Log::error('注文メール送信失敗', ['order_id' => $id, 'exception' => $e]);
        }
    }
}
