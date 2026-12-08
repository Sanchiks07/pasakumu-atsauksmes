<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View {
        $events = Event::where('feedback_open', true)
            ->orderByDesc('event_date')
            ->get();

        return view('events.index', ['events' => $events]);
    }

    public function show(Event $event): View {
        return view('events.show', ['event' => $event]);
    }
}