<?php

namespace Database\Seeders;

use App\Models\Budget;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $amounts = collect(config('budget.groups'))
            ->flatMap(fn (array $group) => $group['items'])
            ->map(fn (array $item) => $item['default'])
            ->all();

        // firstOrCreate: re-seeding never overwrites a budget you have edited.
        Budget::firstOrCreate(
            ['month' => now()->format('Y-m')],
            ['net_pay' => config('budget.default_net_pay'), 'amounts' => $amounts],
        );
    }
}
