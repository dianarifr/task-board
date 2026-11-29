<?php

namespace App\Http\Controllers;

use App\Enums\Theme;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class ThemeController extends Controller
{
    public function update(Request $request): Response
    {
        $validated = $request->validate([
            'theme' => ['required', Rule::enum(Theme::class)],
        ]);

        $request->user()->update(['theme' => $validated['theme']]);

        return response()->noContent();
    }
}
