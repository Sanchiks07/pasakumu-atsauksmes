<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function store(Request $request, Event $event): RedirectResponse
    {
        if (!$event->feedback_open) {
            return redirect()->route('events.show', $event);
        }

        $answers = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'liked' => ['nullable', 'string', 'max:2000'],
            'disliked' => ['nullable', 'string', 'max:2000'],
            'improvements' => ['nullable', 'string', 'max:2000'],
        ]);

        $event->feedback()->create($answers);

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'Paldies par atsauksmi!');
    }
}