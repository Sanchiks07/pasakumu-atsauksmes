<x-layout>
    <x-slot:title>
        Pasākumu pārvaldība
    </x-slot:title>

    <div class="staff-account">
        <p>Pieslēdzies kā <strong>{{ auth()->user()->name }}</strong></p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Izrakstīties</button>
        </form>
    </div>

    @if (session('success'))
        <p role="status">{{ session('success') }}</p>
    @endif
    @if (session('error'))
        <p role="alert">{{ session('error') }}</p>
    @endif

    <h1>Pasākumu pārvaldība</h1>

    <a href="{{ route('staff.create') }}">Pievienot pasākumu</a>

    @forelse ($events as $event)
        <article @class(['event-card', 'event-card-closed' => ! $event->feedback_open])>
            <h2>{{ $event->title }}</h2>
            <p>{{ \Illuminate\Support\Carbon::parse($event->event_date)->format('d.m.Y.') }}</p>
            <a href="{{ route('staff.feedback', $event) }}">
                Skatīt atsauksmes ({{ $event->feedback_count }})
            </a><br>
            <a href="{{ route('staff.edit', $event) }}">Rediģēt pasākumu</a>
            @if ($event->feedback_open)
                <form method="POST" action="{{ route('staff.feedback.close', $event) }}"
                    onsubmit="return confirm('Vai slēgt atsauksmju iesniegšanu šim pasākumam?')">
                    @csrf
                    @method('PATCH')

                    <button type="submit">Slēgt atsauksmju iesniegšanu</button>
                </form>
            @else
                <p class="event-status">Atsauksmju iesniegšana slēgta</p>

                <form method="POST" action="{{ route('staff.feedback.reopen', $event) }}">
                    @csrf
                    @method('PATCH')

                    <button type="submit">Atkal atvērt atsauksmju iesniegšanu</button>
                </form>
            @endif
            <form method="POST" action="{{ route('staff.destroy', $event) }}"
                onsubmit="return confirm('Vai tiešām vēlies dzēst šo pasākumu? Tiks neatgriezeniski izdzēstas arī visas tā atsauksmes.')">
                @csrf
                @method('DELETE')

                <button type="submit">Dzēst pasākumu</button>
            </form>
        </article>
    @empty
        <p>Pasākumu vēl nav.</p>
    @endforelse
</x-layout>