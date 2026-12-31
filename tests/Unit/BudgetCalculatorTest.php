<?php

namespace Tests\Unit;

use App\Services\BudgetCalculator;
use PHPUnit\Framework\TestCase;

class BudgetCalculatorTest extends TestCase
{
    private function calculate(mixed $netPay): array
    {
        $config = require __DIR__.'/../../config/budget.php';

        $amounts = [];
        foreach ($config['groups'] as $group) {
            foreach ($group['items'] as $key => $item) {
                $amounts[$key] = $item['default'];
            }
        }

        return (new BudgetCalculator)->calculate($netPay, $amounts, $config['groups'], $config['surplus_weights']);
    }

    public function test_it_matches_the_sample_figures(): void
    {
        $report = $this->calculate(9000);

        $this->assertSame(8620, $report['expenses']);
        $this->assertSame(380, $report['balance']);
        $this->assertSame(['housing' => 3700, 'food' => 3000, 'family' => 1920], $report['group_totals']);
        $this->assertSame(['spending' => 8620, 'savings' => 250, 'investment' => 80, 'retirement' => 50], $report['buckets']);
    }

    public function test_buckets_always_add_up_to_net_pay(): void
    {
        foreach ([0, 5000, 8620, 8621, 9001, 12345, 50000] as $netPay) {
            $this->assertSame($netPay, array_sum($this->calculate($netPay)['buckets']), "Net pay $netPay");
        }
    }

    public function test_bad_input_counts_as_zero(): void
    {
        $this->assertSame(0, BudgetCalculator::clean(''));
        $this->assertSame(0, BudgetCalculator::clean('abc'));
        $this->assertSame(0, BudgetCalculator::clean(-50));
        $this->assertSame(BudgetCalculator::MAX_AMOUNT, BudgetCalculator::clean('1e30'));
    }
}
