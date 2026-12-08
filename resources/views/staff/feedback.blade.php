<x-layout>
    <x-slot:title>
        Atsauksmes par "{{ $event->title }}"
    </x-slot:title>

    <p><a href="{{ route('staff.index') }}">Atpakaļ uz pasākumu sarakstu</a></p>

    <h1>Atsauksmes par "{{ $event->title }}"</h1>
    <p>{{ \Illuminate\Support\Carbon::parse($event->event_date)->format('d.m.Y.') }}</p>
    <p>{{ $event->description }}</p>

    <p>Atsauksmju skaits: {{ $reviewCount }}</p>
    @if ($averageRating !== null)
        <p>Vidējais vērtējums: {{ number_format($averageRating, 1, ',', '') }}</p>
    @endif
    <hr>

    @forelse ($reviews as $review)
        <article>
            <p><strong>Vērtējums:</strong> {{ $review->rating }}</p>

            @if (filled($review->liked))
                <p><strong>Kas patika?</strong> {{ $review->liked }}</p>
            @endif

            @if (filled($review->disliked))
                <p><strong>Kas nepatika?</strong> {{ $review->disliked }}</p>
            @endif

            @if (filled($review->improvements))
                <p><strong>Ko varētu uzlabot?</strong> {{ $review->improvements }}</p>
            @endif
        </article>
        <hr>
    @empty
        <p>Par šo pasākumu vēl nav iesniegta neviena atsauksme.</p>
    @endforelse
</x-layout>