@extends('layouts.app')

@section('title', 'Standen - '.$tournament->name)

@section('content')
    <div class="max-w-5xl mx-auto px-6 py-10 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-school-charcoal">
                    Standen – {{ $tournament->name }}
                </h1>
                <p class="text-sm text-school-charcoal/70">{{ $tournament->tournament_year }}</p>
            </div>

            <a href="{{ route('standings.index') }}"
               class="bg-school-light hover:brightness-95 text-school-charcoal font-semibold px-4 py-2 rounded transition">
                Alle toernooien
            </a>
        </div>

        @if (! $resultsVisible)
            <div class="bg-white rounded-2xl p-6 shadow-sm">
                <p class="text-sm text-school-charcoal">
                    De uitslagen en standen van dit toernooi zijn niet meer zichtbaar.
                </p>
            </div>
        @else
            @forelse ($categories as $category)
                <div class="bg-white rounded-2xl p-6 shadow-sm space-y-4">
                    <h2 class="text-lg font-bold text-school-charcoal">{{ $category->name }}</h2>

                    @forelse ($category->pools as $pool)
                        <div class="border border-school-cream rounded-xl p-4 space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h3 class="font-semibold text-school-charcoal">{{ $pool->name }}</h3>

                                @if ($poolFinals[$pool->id] ?? false)
                                    <span class="text-xs font-semibold text-green-700">Eindstand</span>
                                @else
                                    <span class="text-xs font-semibold text-amber-600">Tussenstand</span>
                                @endif
                            </div>

                            @if ($poolFinals[$pool->id] ?? false)
                                <p class="text-sm text-school-charcoal">
                                    <span class="font-semibold">Eindrangschikking:</span>
                                    @foreach (($standings[$pool->id] ?? collect())->take(3) as $position => $row)
                                        {{ $position + 1 }}e {{ $row['team']->name }}@if (! $loop->last) · @endif
                                    @endforeach
                                </p>
                            @endif

                            <x-standings-table
                                :standings="$standings[$pool->id] ?? collect()"
                                :final="$poolFinals[$pool->id] ?? false"
                            />

                            <div class="space-y-2">
                                <h4 class="text-sm font-semibold text-school-charcoal">Uitslagen</h4>

                                @if (($poolResults[$pool->id] ?? collect())->isEmpty())
                                    <p class="text-sm text-school-charcoal/70">Nog geen uitslagen.</p>
                                @else
                                    <ul class="divide-y divide-school-cream text-sm text-school-charcoal">
                                        @foreach ($poolResults[$pool->id] as $match)
                                            <li class="py-1 flex flex-wrap items-center justify-between gap-2">
                                                <span>
                                                    {{ $match->homeTeam->name }}
                                                    <span class="text-school-charcoal/60">({{ $match->homeTeam->schoolRegistration->school->name }})</span>
                                                </span>

                                                <span class="font-semibold">
                                                    {{ $match->result->home_score }} – {{ $match->result->away_score }}
                                                </span>

                                                <span>
                                                    {{ $match->awayTeam->name }}
                                                    <span class="text-school-charcoal/60">({{ $match->awayTeam->schoolRegistration->school->name }})</span>
                                                </span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-school-charcoal">Nog geen poule-indeling voor deze categorie.</p>
                    @endforelse
                </div>
            @empty
                <div class="bg-white rounded-2xl p-6 shadow-sm">
                    <p class="text-sm text-school-charcoal">Er zijn nog geen gepubliceerde poules voor dit toernooi.</p>
                </div>
            @endforelse
        @endif
    </div>
@endsection
