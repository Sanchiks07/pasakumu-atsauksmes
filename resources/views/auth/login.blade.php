<x-layout>
    <x-slot:title>
        Darbinieku pieslēgšanās
    </x-slot:title>
    
    <a href="{{ route('home') }}">Visi pasākumi</a>
    <h1>Darbinieku pieslēgšanās</h1>

    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <p>
            <label for="email">E-pasta adrese</label>
            <input id="email" name="email" type="email"
                value="{{ old('email') }}" autocomplete="username" required>
            @error('email')
                <span>{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="password">Parole</label>
            <input id="password" name="password" type="password"
                autocomplete="current-password" required>
            @error('password')
                <span>{{ $message }}</span>
            @enderror
        </p>

        <button type="submit">Pieslēgties</button>
    </form>

    <p>Demo staff account: <strong>staff@example.com</strong> with password <strong>password123</strong></p>
</x-layout>