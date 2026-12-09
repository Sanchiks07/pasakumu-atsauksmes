<x-layout>
    <x-slot:title>
        Atsauksmes par pasākumiem
    </x-slot:title>

    <h1>Atsauksmes par pasākumiem</h1>
    @if (session('login_success'))
        <p role="status">{{ session('login_success') }}</p>
    @endif
    <p>Izvēlieties pasākumu un pastāstiet, kā Jums tajā gāja.</p>

    @forelse ($events as $event)
        <article class="event-card">
            <h2>{{ $event->title }}</h2>
            <p>{{ \Illuminate\Support\Carbon::parse($event->event_date)->format('d.m.Y.') }}</p>
            <p>{{ $event->description }}</p>

            <a href="{{ route('events.show', ['event' => $event]) }}">
                Sniegt atsauksmi
            </a>
        </article>
    @empty
        <p>Pašlaik nav pasākumu, par kuriem var iesniegt atsauksmes.</p>
    @endforelse
</x-layout>