<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CardController extends Controller
{
    public function index(Request $request)
    {
        if ($request->filled('to')) {
            $card = $request->validate([
                'to' => ['required', 'string', 'max:255'],
                'from' => ['required', 'string', 'max:255'],
                'wish' => ['required', 'string', 'max:1000'],
            ]);

            return redirect()->route('card.show', $card);
        }

        return view('card.index');
    }

    public function show(Request $request)
    {
        $card = $request->validate([
            'to' => ['required', 'string', 'max:255'],
            'from' => ['required', 'string', 'max:255'],
            'wish' => ['required', 'string', 'max:1000'],
        ]);

        return view('card.show', $card);
    }
}
