<x-layout>
    <x-slot:title>
        Pievienot pasākumu
    </x-slot:title>
    
    <h1>Pievienot pasākumu</h1>

    <form method="POST" action="{{ route('staff.store') }}">
        @csrf

        <label for="title">Pasākuma nosaukums</label>
        <input type="text" id="title" name="title" value="{{ old('title') }}" maxlength="255" required>
        @error('title')
            <p>{{ $message }}</p>
        @enderror

        <label for="event_date">Pasākuma datums</label>
        <input type="date" id="event_date" name="event_date" value="{{ old('event_date') }}" required>
        @error('event_date')
            <p>{{ $message }}</p>
        @enderror

        <label for="description">Pasākuma apraksts</label>
        <input type="text" id="description" name="description" value="{{ old('description') }}" maxlength="255" required>
        @error('description')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Saglabāt</button>
    </form>

    <p><a href="{{ route('staff.index') }}">Atpakaļ uz pasākumu sarakstu</a></p>
</x-layout>