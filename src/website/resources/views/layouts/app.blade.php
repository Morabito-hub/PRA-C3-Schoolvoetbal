<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Schoolvoetbaltoernooi')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-school-charcoal flex flex-col min-h-screen">

    <header class="bg-school-charcoal text-white shadow-sm">
        <div class="max-w-5xl mx-auto px-6 py-4 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="flex items-center">
                <img src="{{ asset('img/logo.webp.png') }}"
                     alt="Schoolvoetbaltoernooi"
                     class="h-14 w-auto object-contain">
            </a>

            <nav class="flex flex-wrap items-center gap-6 text-sm font-medium">
                <a href="{{ url('/') }}" class="hover:text-school-light transition">Home</a>

                <a href="{{ url('/wedstrijdschema') }}" class="hover:text-school-light transition">Wedstrijdschema</a>

                <a href="{{ route('standings.index') }}" class="hover:text-school-light transition">Standen</a>

                <a href="{{ url('/inschrijven') }}" class="hover:text-school-light transition">Inschrijven</a>

                <a href="{{ url('/contact') }}" class="hover:text-school-light transition">Contact</a>

                @auth
                    <a href="{{ route('dashboard') }}" class="hover:text-school-light transition">Dashboard</a>

                    @if (Auth::user()->isAdmin())
                        <a href="{{ route('admin.tournaments.index') }}" class="hover:text-school-light transition">Beheer</a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit" class="bg-white text-school-charcoal px-3 py-1 rounded shadow-xs hover:bg-school-cream transition">
                            Uitloggen
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="bg-white text-school-charcoal px-3 py-1 rounded shadow-xs hover:bg-school-cream transition">
                        Inloggen
                    </a>

                    <a href="{{ route('register') }}" class="bg-school-light text-school-charcoal px-3 py-1 rounded shadow-xs hover:bg-school-cream transition">
                        Registreren
                    </a>
                @endauth
            </nav>

        </div>
    </header>

    <main class=" bg-school-cream flex-grow">
        @hasSection('content')
            @yield('content')
        @else
            @isset($header)
                <div class="max-w-5xl mx-auto px-6 pt-6">
                    {{ $header }}
                </div>
            @endisset

            {{ $slot ?? '' }}
        @endif
    </main>

    <footer class="bg-school-charcoal text-white py-6">
        <div class="max-w-5xl mx-auto px-6 flex flex-wrap items-center justify-center gap-3 text-sm">

           <img src="{{ asset('img/logo.webp.png') }}"
     alt="Schoolvoetbaltoernooi"
     class="h-10 w-auto object-contain">

            <span>·</span>

            <a href="{{ url('/contact') }}" class="hover:text-school-light hover:underline">
                Contact
            </a>

            <span>·</span>

            <a href="{{ url('/spelregels') }}" class="hover:text-school-light hover:underline">
                Spelregels
            </a>

            <span>·</span>

            <a href="{{ url('/privacy') }}" class="hover:text-school-light hover:underline">
                Privacy
            </a>

        </div>
    </footer>

</body>
</html>
