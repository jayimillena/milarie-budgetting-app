<div role="group" aria-label="{{ __('budget.language') }}" class="inline-flex rounded-lg border border-gray-200 bg-white p-1 text-sm">
    @foreach (config('locales') as $code => $name)
        <button type="button" wire:key="locale-{{ $code }}" wire:click="setLocale('{{ $code }}')" lang="{{ $code }}"
            aria-pressed="{{ app()->getLocale() === $code ? 'true' : 'false' }}"
            @class(['rounded-md px-3 py-1', 'bg-emerald-600 text-white' => app()->getLocale() === $code, 'text-gray-600 hover:bg-gray-100' => app()->getLocale() !== $code])>
            {{ $name }}
        </button>
    @endforeach
</div>
