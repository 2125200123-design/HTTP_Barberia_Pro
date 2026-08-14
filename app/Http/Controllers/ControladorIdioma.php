<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class ControladorIdioma extends Controller
{
    public function update(Request $request)
    {
        $locale = $request->input('locale');

        if (!in_array($locale, ['es', 'en'], true)) {
            return response()->json([
                'error' => 'Locale inválido.'
            ], 422);
        }

        session(['locale' => $locale]);

        App::setLocale($locale);

        return response()->json([
            'status' => 'ok',
            'locale' => $locale
        ]);
    }

    public function switch(string $locale)
    {
        if (!in_array($locale, ['es', 'en'], true)) {
            abort(404);
        }

        session(['locale' => $locale]);

        App::setLocale($locale);

        return redirect()->back();
    }
}