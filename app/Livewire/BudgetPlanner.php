<?php

namespace App\Livewire;

use App\Livewire\Concerns\SwitchesLanguage;
use App\Models\Budget;
use App\Services\BudgetCalculator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Milarie Ipon')]
class BudgetPlanner extends Component
{
    use SwitchesLanguage;

    public string $month = '';

    // Left untyped on purpose: a cleared input sends an empty string.
    public $netPay = 0;

    /** @var array<string, mixed> */
    public array $amounts = [];

    public bool $saved = false;

    public function mount(): void
    {
        $this->month = now()->format('Y-m');
        $this->load();
    }

    public function updated(string $property): void
    {
        $this->saved = false;

        if ($property === 'month') {
            $this->resetValidation();
            $this->load();
        }
    }

    public function save(): void
    {
        $amountRule = ['required', 'integer', 'min:0', 'max:'.BudgetCalculator::MAX_AMOUNT];

        $rules = ['month' => ['required', 'date_format:Y-m'], 'netPay' => $amountRule];
        foreach (array_keys($this->defaults()) as $key) {
            $rules["amounts.$key"] = $amountRule;
        }

        $data = $this->validate($rules, attributes: $this->attributeNames());

        Budget::updateOrCreate(
            ['month' => $data['month']],
            [
                'net_pay' => (int) $data['netPay'],
                'amounts' => array_map('intval', $data['amounts']),
            ],
        );

        $this->saved = true;
    }

    #[Computed]
    public function report(): array
    {
        return app(BudgetCalculator::class)->calculate(
            $this->netPay,
            $this->amounts,
            config('budget.groups'),
            config('budget.surplus_weights'),
        );
    }

    public function render()
    {
        return view('livewire.budget-planner', [
            'groups' => config('budget.groups'),
            'bucketMeta' => config('budget.buckets'),
            'history' => Budget::orderByDesc('month')->limit(12)->get(),
        ]);
    }

    /** Load the month's budget, or start from the latest earlier one. */
    private function load(): void
    {
        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $this->month)) {
            $this->month = now()->format('Y-m');
        }

        $budget = Budget::where('month', '<=', $this->month)->orderByDesc('month')->first();

        $this->netPay = $budget?->net_pay ?? config('budget.default_net_pay');
        $this->amounts = array_merge($this->defaults(), $budget?->amounts ?? []);
    }

    private function defaults(): array
    {
        return collect(config('budget.groups'))
            ->flatMap(fn (array $group) => $group['items'])
            ->map(fn (array $item) => $item['default'])
            ->all();
    }

    private function attributeNames(): array
    {
        $names = ['netPay' => __('budget.net_pay'), 'month' => __('budget.month')];

        foreach (array_keys($this->defaults()) as $key) {
            $names["amounts.$key"] = __("budget.items.$key");
        }

        return $names;
    }
}
