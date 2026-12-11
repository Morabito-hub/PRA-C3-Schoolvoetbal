@extends('layouts.app')

@section('title', 'Wedstrijdschema - Schoolvoetbaltoernooi')

@section('content')
    <div class="max-w-5xl mx-auto px-6 py-10 space-y-6">
        <h1 class="text-2xl font-bold text-school-charcoal">
            Wedstrijdschema – {{ $tournament->name }}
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
                    @if ($tournament->schedule_published_at)
                        Gepubliceerd op {{ $tournament->schedule_published_at->format('d-m-Y H:i') }}
                    @else
                        Nog niet gepubliceerd
                    @endif
                </p>

                <div class="flex flex-wrap gap-2">
                    <form method="POST" action="{{ route('admin.schedule.store', $tournament) }}">
                        @csrf

                        <button type="submit"
                                @disabled(! $hasPools)
                                class="bg-school-green hover:brightness-95 text-white font-semibold px-4 py-2 rounded transition disabled:opacity-50 disabled:cursor-not-allowed">
                            Schema genereren
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.schedule.publish', $tournament) }}">
                        @csrf

                        <button type="submit"
                                @disabled(! $hasMatches)
                                class="bg-school-charcoal hover:brightness-110 text-white font-semibold px-4 py-2 rounded transition disabled:opacity-50 disabled:cursor-not-allowed">
                            Publiceren
                        </button>
                    </form>

                    <a href="{{ route('admin.results.index', $tournament) }}"
                       class="bg-school-light hover:brightness-95 text-school-charcoal font-semibold px-4 py-2 rounded transition">
                        Uitslagen
                    </a>
                </div>
            </div>

            @unless ($hasPools)
                <p class="text-sm text-amber-600">
                    Maak eerst de poule-indeling voordat je een wedstrijdschema genereert.
                </p>
            @endunless
        </div>

        @if (! $hasMatches)
            <div class="bg-white rounded-2xl p-6 shadow-sm">
                <p class="text-sm text-school-charcoal">Er is nog geen wedstrijdschema.</p>
            </div>
        @else
            @foreach ($dateGroups as $group)
                <div class="space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-lg font-bold text-school-charcoal">
                            {{ $group['date']->date->format('d-m-Y') }}
                        </h2>

                        @if ($group['is_provisional'])
                            <span class="text-xs font-semibold text-amber-600">Voorlopig</span>
                        @else
                            <span class="text-xs font-semibold text-green-700">Definitief</span>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ($group['matches'] as $match)
                            <x-match-card :match="$match" :provisional="$group['is_provisional']" />
                        @endforeach
                    </div>
                </div>
            @endforeach

            @if ($unscheduledMatches->isNotEmpty())
                <div class="space-y-4">
                    <h2 class="text-lg font-bold text-school-charcoal">Nog niet ingepland</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ($unscheduledMatches as $match)
                            <x-match-card :match="$match" />
                        @endforeach
                    </div>
                </div>
            @endif
        @endif
    </div>
@endsection
