<?php

use App\Livewire\BudgetPlanner;
use Illuminate\Support\Facades\Route;

Route::livewire('/', BudgetPlanner::class)->name('budget');
