<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TextCleanerService;

class TextWashController extends Controller {
    public function index() {
        return view('welcome');
    }

    public function clean(
        Request $request,
        TextCleanerService $textCleaner
    ) {
        $validated = $request->validate([
            'text' => ['required', 'string'],
        ]);

        $result = $textCleaner->clean(
            $validated['text']
        );

        return back()->with([
            'clean_result' => $result,
            'original_text' => $validated['text'],
        ]);
    }
}
