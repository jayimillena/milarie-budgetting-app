@props(['id'])
<div class="flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-200">
    <span class="text-gray-400" aria-hidden="true">₱</span>
    <input id="{{ $id }}" type="number" min="0" step="1" inputmode="numeric"
        {{ $attributes->merge(['class' => 'no-spinner w-full min-w-0 bg-transparent py-2 text-right text-lg outline-none']) }}>
</div>
