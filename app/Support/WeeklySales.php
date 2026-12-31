<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

/**
 * Data grafik batang "Penjualan 7 hari terakhir" di dashboard member dan admin.
 */
class WeeklySales
{
    private const ZONE = 'Asia/Jakarta';

    private const DAYS = [1 => 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];

    /**
     * Kelompokkan pesanan per hari (WIB), termasuk hari ini. Dihitung di PHP
     * supaya hasilnya sama di MySQL (server) dan SQLite (tes).
     *
     * @return array{days: list<array{label: string, count: int, height: int, today: bool}>, count: int, amount: float}
     */
    public static function from(Builder $orders): array
    {
        $today = Carbon::now(self::ZONE)->startOfDay();
        $since = $today->copy()->subDays(6)->timezone(config('app.timezone'));

        $byDay = $orders
            ->where(function ($q) use ($since) {
                $q->where('paid_at', '>=', $since)
                    ->orWhere(fn ($q2) => $q2->whereNull('paid_at')->where('created_at', '>=', $since));
            })
            ->get(['amount', 'paid_at', 'created_at'])
            ->groupBy(fn ($order) => ($order->paid_at ?? $order->created_at)->copy()->timezone(self::ZONE)->toDateString());

        $highest = max(1, $byDay->map->count()->max() ?? 0);
        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = $today->copy()->subDays($i);
            $count = $byDay->get($day->toDateString())?->count() ?? 0;
            $days[] = [
                'label' => self::DAYS[$day->dayOfWeekIso],
                'count' => $count,
                'height' => (int) round($count / $highest * 100),
                'today' => $i === 0,
            ];
        }

        return [
            'days' => $days,
            'count' => array_sum(array_column($days, 'count')),
            'amount' => (float) $byDay->flatten(1)->sum('amount'),
        ];
    }
}
