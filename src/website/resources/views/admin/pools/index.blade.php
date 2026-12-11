@extends('layouts.app')

@section('title', 'Poule-indeling - Schoolvoetbaltoernooi')

@section('content')
    <div class="max-w-5xl mx-auto px-6 py-10 space-y-6">
        <h1 class="text-2xl font-bold text-school-charcoal">
            Poule-indeling – {{ $tournament->name }}
        </h1>

        @if (session('status'))
            <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl p-6 shadow-sm space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <p class="text-sm text-school-charcoal">
                    Inschrijving:
                    @if ($registrationClosed)
                        <span class="font-semibold text-green-700">gesloten</span>
                    @else
                        <span class="font-semibold text-amber-600">nog open</span>
                    @endif
                </p>

                <div class="flex flex-wrap gap-2">
                    <form method="POST" action="{{ route('admin.pools.store', $tournament) }}">
                        @csrf

                        <button type="submit"
                                @disabled(! $registrationClosed)
                                class="bg-school-green hover:brightness-95 text-white font-semibold px-4 py-2 rounded transition disabled:opacity-50 disabled:cursor-not-allowed">
                            Poule-indeling maken
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.pools.publish', $tournament) }}">
                        @csrf

                        <button type="submit"
                                class="bg-school-charcoal hover:brightness-110 text-white font-semibold px-4 py-2 rounded transition">
                            Publiceren
                        </button>
                    </form>

                    <a href="{{ route('admin.schedule.index', $tournament) }}"
                       class="bg-school-light hover:brightness-95 text-school-charcoal font-semibold px-4 py-2 rounded transition">
                        Wedstrijdschema
                    </a>
                </div>
            </div>

            @unless ($registrationClosed)
                <p class="text-sm text-amber-600">
                    De poule-indeling kan pas worden gemaakt nadat de inschrijving is gesloten.
                </p>
            @endunless
        </div>

        @forelse ($categories as $category)
            <div class="bg-white rounded-2xl p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <h2 class="text-lg font-bold text-school-charcoal">{{ $category->name }}</h2>
                    <span class="text-sm text-school-charcoal">{{ $category->teams_count }} teams</span>
                </div>

                @if ($category->pools->isEmpty())
                    <p class="text-sm text-school-charcoal">Nog geen poule-indeling voor deze categorie.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach ($category->pools as $pool)
                            <div class="border border-school-cream rounded-xl p-4 space-y-4">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <h3 class="font-semibold text-school-charcoal">{{ $pool->name }}</h3>

                                    @if ($pool->isPublished())
                                        <span class="text-xs font-semibold text-green-700">Gepubliceerd</span>
                                    @else
                                        <span class="text-xs font-semibold text-amber-600">Niet gepubliceerd</span>
                                    @endif
                                </div>

                                <p class="text-sm text-school-charcoal">
                                    {{ $pool->teams->map(fn ($team) => $team->name.' ('.$team->schoolRegistration->school->name.')')->join(', ') }}
                                </p>

                                <x-standings-table :standings="$standings[$pool->id] ?? collect()" />

                                @if ($pool->matches->isNotEmpty())
                                    <div class="grid grid-cols-1 gap-4">
                                        @foreach ($pool->matches as $match)
                                            <x-match-card
                                                :match="$match"
                                                :provisional="! ($confirmedDates[$category->id][$match->tournament_date_id] ?? false)"
                                            />
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-sm text-school-charcoal/70">
                                        Nog geen wedstrijden gegenereerd voor deze poule.
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-2xl p-6 shadow-sm">
                <p class="text-sm text-school-charcoal">Dit toernooi heeft nog geen categorieën.</p>
            </div>
        @endforelse
    </div>
@endsection
