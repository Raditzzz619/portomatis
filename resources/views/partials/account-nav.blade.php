<nav class="account-nav" aria-label="Navigasi akun">
    @auth
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.index') }}">Dashboard admin</a>
            <a href="{{ route('portfolio.index') }}">Daftar Portofolio</a>
        @endif
        <a href="{{ route('builder') }}">Portofolio saya</a>
        <span class="account-name">{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="account-logout">Keluar</button></form>
        <script src="{{ asset('js/activity.js') }}" defer data-heartbeat="{{ route('activity.heartbeat') }}" data-token="{{ csrf_token() }}"></script>
    @else
        <a href="{{ route('login') }}">Masuk</a>
        <a href="{{ route('register') }}">Daftar</a>
    @endauth
</nav>
