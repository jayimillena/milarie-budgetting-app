<?php

namespace App\Livewire\Concerns;

use Illuminate\Support\Facades\Cookie;

trait SwitchesLanguage
{
    public function setLocale(string $locale): void
    {
        if (! array_key_exists($locale, config('locales'))) {
            return;
        }

        app()->setLocale($locale);
        Cookie::queue(Cookie::forever('locale', $locale));

        // Old error messages are still in the previous language.
        $this->resetValidation();

        // The <html> tag is outside the component, so update it from the browser.
        $this->js('document.documentElement.lang = '.json_encode($locale));
    }
}
