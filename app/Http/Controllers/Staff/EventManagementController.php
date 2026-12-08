<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class EventManagementController extends Controller
{
    public function index(): View {
        $events = Event::withCount('feedback')->orderByDesc('event_date')->get();

        return view('staff.index', ['events' => $events]);
    }

    public function create(): View {
        return view('staff.create');
    }

    public function store(Request $request): RedirectResponse {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date_format:Y-m-d'],
            'description' => ['required', 'string', 'max:255'],
        ]);

        $event = new Event();
        $event->title = $validated['title'];
        $event->event_date = $validated['event_date'];
        $event->description = $validated['description'];
        $event->save();

        return redirect()->route('staff.index')->with('success', 'Pasākums ir pievienots.');
    }

    public function edit(Event $event): View {
        return view('staff.edit', ['event' => $event]);
    }

    public function update(Request $request, Event $event): RedirectResponse {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date_format:Y-m-d'],
            'description' => ['required', 'string', 'max:255'],
        ]);

        $event->title = $validated['title'];
        $event->event_date = $validated['event_date'];
        $event->description = $validated['description'];
        $event->save();

        return redirect()->route('staff.index')->with('success', 'Pasākums ir atjaunināts.');
    }

    public function destroy(Event $event): RedirectResponse {
        DB::transaction(function () use ($event) {
            $event->feedback()->delete();
            $event->delete();
        });

        return redirect()->route('staff.index')->with('success', 'Pasākums un tā atsauksmes ir izdzēstas.');
    }

    public function feedback(Event $event): View {
        $reviews = $event->feedback()->latest()->get();

        return view('staff.feedback', [
            'event' => $event,
            'reviews' => $reviews,
            'reviewCount' => $reviews->count(),
            'averageRating' => $reviews->avg('rating'),
        ]);
    }

    public function closeFeedback(Event $event): RedirectResponse {
        $event->feedback_open = false;
        $event->save();

        return redirect()->route('staff.index')->with('success', 'Atsauksmju iesniegšana šim pasākumam ir slēgta.');
    }

    public function reopenFeedback(Event $event): RedirectResponse {
        $event->feedback_open = true;
        $event->save();

        return redirect()->route('staff.index')->with('success', 'Atsauksmju iesniegšana atkal ir atvērta.');
    }
}
