<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class LanguageController extends Controller
{
    public function switch(
        Request $request,
        string $locale
    ): RedirectResponse {

        abort_unless(
            in_array($locale, ['en', 'bn'], true),
            404
        );

        $request->session()->put('locale', $locale);

        return back();
    }
}