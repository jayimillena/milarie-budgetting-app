@php
    $report = $this->report;
    $peso = fn (int $value) => ($value < 0 ? '−₱' : '₱').number_format(abs($value));
    $deficit = $report['balance'] < 0;
@endphp

<main class="mx-auto max-w-3xl space-y-6 px-4 py-8">
    <header class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-sm font-semibold text-emerald-600">Milarie Ipon</p>
            <h1 class="text-xl font-semibold sm:text-2xl">{{ __('budget.heading') }}</h1>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <x-language-switcher />
            <label for="month" class="sr-only">{{ __('budget.month') }}</label>
            <input id="month" type="month" wire:model.live="month"
                class="rounded-lg border border-gray-200 bg-white px-3 py-2">
            <button type="button" wire:click="save" wire:loading.attr="disabled"
                class="rounded-lg bg-emerald-600 px-4 py-2 font-medium text-white hover:bg-emerald-700 disabled:opacity-60">
                {{ __('budget.save') }}
            </button>
        </div>
    </header>

    @if ($saved)
        <p role="status" class="rounded-lg bg-emerald-50 px-4 py-2 text-emerald-800">{{ __('budget.saved', ['month' => $month]) }}</p>
    @endif

    @if ($errors->any())
        <ul role="alert" class="rounded-lg bg-red-50 px-4 py-2 text-red-700">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <section class="grid grid-cols-3 divide-x divide-gray-200 text-center">
        <div class="px-2">
            <p class="text-sm text-gray-500">{{ __('budget.expenses') }}</p>
            <p class="text-2xl font-semibold">{{ $peso($report['expenses']) }}</p>
        </div>
        <div class="px-2">
            <p class="text-sm text-gray-500">{{ __('budget.balance') }}</p>
            <p @class(['text-2xl font-semibold', 'text-emerald-600' => ! $deficit, 'text-red-600' => $deficit])>
                {{ $peso($report['balance']) }}
            </p>
        </div>
        <div class="px-2">
            <p class="text-sm text-gray-500">{{ __('budget.surplus_rate') }}</p>
            <p class="text-2xl font-semibold">{{ round($report['surplus_rate']) }}%</p>
        </div>
    </section>

    <section>
        <label for="net-pay" class="mb-1 block font-semibold">{{ __('budget.net_pay') }}</label>
        <x-peso-input id="net-pay" wire:model.live.debounce.400ms="netPay" />
    </section>

    <section class="space-y-3">
        <h2 class="text-lg font-semibold">{{ __('budget.breakdown') }}</h2>

        <div class="flex h-3 overflow-hidden rounded-full bg-gray-200" aria-hidden="true">
            @foreach ($groups as $groupKey => $group)
                <div style="width: {{ $report['group_shares'][$groupKey] }}%; background: {{ $group['color'] }}"></div>
            @endforeach
        </div>

        @foreach ($groups as $groupKey => $group)
            <div wire:key="group-{{ $groupKey }}" x-data="{ open: true }"
                class="overflow-hidden rounded-xl border border-gray-200 bg-white">
                <button type="button" x-on:click="open = ! open" x-bind:aria-expanded="open"
                    class="flex w-full items-center gap-3 px-4 py-3 text-left">
                    <span class="size-3 shrink-0 rounded-full" style="background: {{ $group['color'] }}"></span>
                    <span class="flex-1 font-semibold">{{ __('budget.groups.'.$groupKey) }}</span>
                    <span class="text-sm text-gray-400">{{ round($report['group_shares'][$groupKey]) }}%</span>
                    <span class="font-semibold">{{ $peso($report['group_totals'][$groupKey]) }}</span>
                    <svg class="size-4 transition-transform" x-bind:class="open || 'rotate-180'" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M5 12.5 10 7.5l5 5" />
                    </svg>
                </button>

                <div x-show="open" class="grid gap-4 border-t border-gray-100 bg-gray-50 p-4 sm:grid-cols-2">
                    @foreach ($group['items'] as $key => $item)
                        <div wire:key="item-{{ $key }}">
                            <label for="amount-{{ $key }}" class="mb-1 block text-sm">{{ __('budget.items.'.$key) }}</label>
                            <div class="flex items-center gap-3">
                                <input type="range" min="0" step="10"
                                    max="{{ max($item['max'], \App\Services\BudgetCalculator::clean($amounts[$key] ?? 0)) }}"
                                    wire:model.live.debounce.100ms="amounts.{{ $key }}"
                                    aria-label="{{ __('budget.slider', ['item' => __('budget.items.'.$key)]) }}"
                                    class="min-w-0 flex-1 accent-blue-600">
                                <div class="w-28">
                                    <x-peso-input id="amount-{{ $key }}" wire:model.live.debounce.400ms="amounts.{{ $key }}" />
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </section>

    <section class="rounded-xl border border-gray-200 bg-white p-4 sm:p-6">
        <h2 class="mb-4 text-lg font-semibold">{{ __('budget.allocation', ['amount' => $peso($report['net_pay'])]) }}</h2>

        @if ($deficit)
            <p class="mb-4 rounded-lg bg-red-50 px-4 py-2 text-red-700">
                {{ __('budget.deficit', ['amount' => $peso(-$report['balance'])]) }}
            </p>
        @endif

        <div class="grid items-center gap-6 sm:grid-cols-2">
            <div class="relative mx-auto w-56">
                {{-- r = 15.9155 gives a circumference of 100, so dash lengths are percentages. --}}
                <svg viewBox="0 0 42 42" class="-rotate-90" role="img" aria-label="{{ __('budget.chart') }}">
                    <circle cx="21" cy="21" r="15.9155" fill="none" stroke="#e5e7eb" stroke-width="5" />
                    @php $offset = 0; @endphp
                    @foreach ($bucketMeta as $key => $bucket)
                        @php $share = $report['bucket_shares'][$key]; @endphp
                        @if ($share > 0)
                            <circle wire:key="slice-{{ $key }}" cx="21" cy="21" r="15.9155" fill="none"
                                stroke="{{ $bucket['color'] }}" stroke-width="5"
                                stroke-dasharray="{{ $share }} {{ 100 - $share }}"
                                stroke-dashoffset="{{ -$offset }}" />
                        @endif
                        @php $offset += $share; @endphp
                    @endforeach
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-xs text-gray-500">{{ __('budget.cash_pool') }}</span>
                    <span class="text-2xl font-semibold">{{ $peso($report['net_pay']) }}</span>
                </div>
            </div>

            <ol class="space-y-3">
                @foreach ($bucketMeta as $key => $bucket)
                    <li wire:key="bucket-{{ $key }}">
                        <div class="flex justify-between gap-3">
                            <span>{{ $loop->iteration }}. {{ __('budget.buckets.'.$key) }}</span>
                            <span class="text-right">
                                <span class="block font-medium">{{ $peso($report['buckets'][$key]) }}</span>
                                <span class="block text-sm text-gray-400">{{ number_format($report['bucket_shares'][$key], 1) }}%</span>
                            </span>
                        </div>
                        <div class="mt-1 h-1 rounded-full bg-gray-200">
                            <div class="h-1 rounded-full" style="width: {{ $report['bucket_shares'][$key] }}%; background: {{ $bucket['color'] }}"></div>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    @if ($history->isNotEmpty())
        <section>
            <h2 class="mb-2 text-lg font-semibold">{{ __('budget.history') }}</h2>
            <ul class="flex flex-wrap gap-2">
                @foreach ($history as $budget)
                    <li wire:key="history-{{ $budget->month }}">
                        <button type="button" wire:click="$set('month', '{{ $budget->month }}')"
                            class="rounded-full border border-gray-200 bg-white px-3 py-1 text-sm hover:border-emerald-500">
                            {{ $budget->month }} · {{ $peso($budget->net_pay) }}
                        </button>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
</main>
