@if (request()->routeIs('home'))
    @guest
        <nav aria-label="Darbinieka konts">
            <a class="staff-login-link" href="{{ route('login') }}">
                Darbinieku pieslēgšanās
            </a>
        </nav>
    @endguest
@endif

