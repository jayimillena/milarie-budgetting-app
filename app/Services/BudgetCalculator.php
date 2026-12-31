<?php

namespace App\Services;

/** Pure budget math in whole pesos. No framework calls, so it is easy to test. */
class BudgetCalculator
{
    public const MAX_AMOUNT = 1_000_000;

    /** Turn anything typed into an input into a safe whole-peso amount. */
    public static function clean(mixed $value): int
    {
        if (! is_numeric($value)) {
            return 0;
        }

        return (int) round(min(max((float) $value, 0), self::MAX_AMOUNT));
    }

    /**
     * @param  array<string, array{items: array<string, mixed>}>  $groups
     * @param  array<string, mixed>  $amounts
     * @param  array{savings: int, investment: int, retirement: int}  $weights
     */
    public function calculate(mixed $netPay, array $amounts, array $groups, array $weights): array
    {
        $netPay = self::clean($netPay);

        $groupTotals = [];
        foreach ($groups as $key => $group) {
            $groupTotals[$key] = 0;
            foreach (array_keys($group['items']) as $item) {
                $groupTotals[$key] += self::clean($amounts[$item] ?? 0);
            }
        }

        $expenses = array_sum($groupTotals);
        $balance = $netPay - $expenses;
        $surplus = max($balance, 0);

        // Investment and retirement round down; savings takes the remainder,
        // so the buckets always add up to the net pay exactly.
        $totalWeight = max(array_sum($weights), 1);
        $investment = intdiv($surplus * $weights['investment'], $totalWeight);
        $retirement = intdiv($surplus * $weights['retirement'], $totalWeight);

        $buckets = [
            'spending' => min($expenses, $netPay),
            'savings' => $surplus - $investment - $retirement,
            'investment' => $investment,
            'retirement' => $retirement,
        ];

        $percent = fn (int $part, int $whole): float => $whole > 0 ? $part * 100 / $whole : 0.0;

        return [
            'net_pay' => $netPay,
            'expenses' => $expenses,
            'balance' => $balance,
            'surplus_rate' => $percent($balance, $netPay),
            'group_totals' => $groupTotals,
            'group_shares' => array_map(fn (int $total) => $percent($total, $expenses), $groupTotals),
            'buckets' => $buckets,
            'bucket_shares' => array_map(fn (int $total) => $percent($total, $netPay), $buckets),
        ];
    }
}
