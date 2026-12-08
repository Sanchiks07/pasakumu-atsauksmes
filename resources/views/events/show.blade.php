<x-layout>
    <x-slot:title>
        {{ $event->title }} | Atsauksmes par pasākumiem
    </x-slot:title>

    <a href="{{ route('home') }}">Visi pasākumi</a>

    <h1>{{ $event->title }}</h1>
    <p>{{ \Illuminate\Support\Carbon::parse($event->event_date)->format('d.m.Y.') }}</p>
    <p>{{ $event->description }}</p>

    @if (session('success'))
        <p role="status">{{ session('success') }}</p>
    @endif

    @if ($event->feedback_open)
        <h2>Sniegt atsauksmi</h2>

        <form method="POST" action="{{ route('feedback.store', $event) }}">
            @csrf

            <fieldset>
                <legend>Kā Jūs kopumā vērtējat pasākumu?</legend>
                <p>1 - Ļoti slikti, 5 - Ļoti labi</p>

                @for ($rating = 1; $rating <= 5; $rating++)
                    <label>
                        <input type="radio" name="rating" value="{{ $rating }}"
                            @checked((string) old('rating') === (string) $rating)
                            required>
                        {{ $rating }}
                    </label>
                @endfor

                @error('rating')
                    <p>{{ $message }}</p>
                @enderror
            </fieldset>

            <p>
                <label for="liked">Kas Jums pasākumā patika?</label><br>
                <textarea id="liked" name="liked" maxlength="2000">{{ old('liked') }}</textarea>
                @error('liked')
                    <span>{{ $message }}</span>
                @enderror
            </p>

            <p>
                <label for="disliked">Kas Jums pasākumā nepatika?</label><br>
                <textarea id="disliked" name="disliked" maxlength="2000">{{ old('disliked') }}</textarea>
                @error('disliked')
                    <span>{{ $message }}</span>
                @enderror
            </p>

            <p>
                <label for="improvements">Ko Jūs ieteiktu uzlabot nākamreiz?</label><br>
                <textarea id="improvements" name="improvements" maxlength="2000">{{ old('improvements') }}</textarea>
                @error('improvements')
                    <span>{{ $message }}</span>
                @enderror
            </p>

            <button type="submit">Iesniegt atsauksmi</button>
        </form>
    @else
        <p>Atsauksmju iesniegšana ir noslēgusies.</p>
    @endif
</x-layout>