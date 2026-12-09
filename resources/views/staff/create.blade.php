<x-layout>
    <x-slot:title>
        Pievienot pasākumu
    </x-slot:title>
    
    <h1>Pievienot pasākumu</h1>

    <form method="POST" action="{{ route('staff.store') }}" class="event-form">
        @csrf

        <label for="title">Pasākuma nosaukums</label>
        <input type="text" id="title" name="title" value="{{ old('title') }}" maxlength="255" required>
        @error('title')
            <p class="field-error">{{ $message }}</p>
        @enderror

        <label for="event_date">Pasākuma datums</label>
        <input type="date" id="event_date" name="event_date" value="{{ old('event_date') }}" required>
        @error('event_date')
            <p class="field-error">{{ $message }}</p>
        @enderror

        <label for="description">Pasākuma apraksts</label>
        <textarea id="description" name="description" maxlength="2000">{{ old('description') }}</textarea>
        @error('description')
            <p class="field-error">{{ $message }}</p>
        @enderror

        <button type="submit">Saglabāt</button>
    </form>

    <p><a href="{{ route('staff.index') }}">Atpakaļ uz pasākumu sarakstu</a></p>
</x-layout>