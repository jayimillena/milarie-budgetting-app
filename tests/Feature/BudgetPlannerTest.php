<?php

namespace Tests\Feature;

use App\Livewire\BudgetPlanner;
use App\Models\Budget;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class BudgetPlannerTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_page_loads(): void
    {
        $this->withoutVite();

        $this->get('/')->assertOk()->assertSee('Milarie Ipon')->assertSee('₱8,620');
    }

    public function test_it_switches_language_without_losing_typed_amounts(): void
    {
        Livewire::test(BudgetPlanner::class)
            ->set('netPay', 12000)
            ->call('setLocale', 'fil')
            ->assertSee('Tinatayang buwanang gastos')
            ->assertSet('netPay', 12000)
            ->call('setLocale', 'en')
            ->assertSee('Estimated monthly expenses');
    }

    public function test_it_remembers_the_language(): void
    {
        $this->withoutVite();

        $this->withCookie('locale', 'fil')->get('/')->assertSee('Buwan ng badyet');
    }

    public function test_it_saves_and_carries_the_budget_to_the_next_month(): void
    {
        Livewire::test(BudgetPlanner::class)
            ->set('month', '2027-01')
            ->set('netPay', 10000)
            ->call('save')
            ->assertHasNoErrors()
            ->set('month', '2027-02')
            ->assertSet('netPay', 10000);

        $this->assertSame(10000, Budget::where('month', '2027-01')->value('net_pay'));
    }

    public function test_it_rejects_a_negative_amount(): void
    {
        Livewire::test(BudgetPlanner::class)
            ->set('amounts.rent', -1)
            ->call('save')
            ->assertHasErrors('amounts.rent');

        $this->assertDatabaseCount('budgets', 0);
    }
}
