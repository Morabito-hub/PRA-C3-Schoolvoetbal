@extends('layouts.app')

@section('title', 'Beheer - Schoolvoetbaltoernooi')

@section('content')
    <div class="max-w-5xl mx-auto px-6 py-10 space-y-6">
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

        <div class="bg-white rounded-2xl p-6 shadow-sm">
            <h1 class="text-2xl font-bold text-school-charcoal mb-4">Toernooien</h1>

            @if ($tournaments->isEmpty())
                <p class="text-sm text-school-charcoal">Er zijn nog geen toernooien.</p>
            @else
                <ul class="divide-y divide-school-cream">
                    @foreach ($tournaments as $tournament)
                        <li class="py-4 space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <p class="font-semibold text-school-charcoal">
                                        {{ $tournament->name }} ({{ $tournament->tournament_year }})
                                    </p>
                                    <p class="text-sm text-school-charcoal">
                                        {{ $tournament->categories_count }} categorieën
                                    </p>
                                </div>

                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('admin.pools.index', $tournament) }}"
                                       class="bg-school-green hover:brightness-95 text-white font-semibold px-4 py-2 rounded transition">
                                        Poules beheren
                                    </a>

                                    <a href="{{ route('admin.schedule.index', $tournament) }}"
                                       class="bg-school-charcoal hover:brightness-110 text-white font-semibold px-4 py-2 rounded transition">
                                        Wedstrijdschema
                                    </a>

                                    <a href="{{ route('admin.results.index', $tournament) }}"
                                       class="bg-school-light hover:brightness-95 text-school-charcoal font-semibold px-4 py-2 rounded transition">
                                        Uitslagen
                                    </a>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-school-charcoal">
                                <div>
                                    <h3 class="font-semibold">Datums</h3>

                                    @forelse ($tournament->dates as $date)
                                        <p>{{ $date->date->format('d-m-Y') }}</p>
                                    @empty
                                        <p>Er zijn nog geen datums toegevoegd.</p>
                                    @endforelse
                                </div>

                                <div>
                                    <h3 class="font-semibold">Leeftijdscategorieën</h3>

                                    @forelse ($tournament->categories as $category)
                                        <p>{{ $category->name }}</p>
                                    @empty
                                        <p>Er zijn nog geen categorieën toegevoegd.</p>
                                    @endforelse
                                </div>
                            </div>

                            <div class="border-t border-school-cream pt-3">
                                <form method="POST"
                                      action="{{ route('admin.tournaments.results-visibility', $tournament) }}"
                                      class="flex flex-wrap items-end gap-3">
                                    @csrf

                                    <div>
                                        <label for="results_visible_until_{{ $tournament->id }}"
                                               class="block text-xs font-semibold text-school-charcoal">
                                            Uitslagen en standen zichtbaar tot
                                        </label>
                                        <input type="date"
                                               id="results_visible_until_{{ $tournament->id }}"
                                               name="results_visible_until"
                                               value="{{ $tournament->results_visible_until?->format('Y-m-d') }}"
                                               class="rounded border border-school-cream px-2 py-1 text-sm">
                                    </div>

                                    <button type="submit"
                                            class="bg-school-green hover:brightness-95 text-white font-semibold px-3 py-1 rounded transition">
                                        Opslaan
                                    </button>

                                    <p class="text-xs text-school-charcoal/70">
                                        @if ($tournament->results_visible_until === null)
                                            Geen einddatum ingesteld (blijft zichtbaar).
                                        @elseif ($tournament->resultsAreVisible())
                                            Zichtbaar tot en met {{ $tournament->results_visible_until->format('d-m-Y') }}.
                                        @else
                                            Niet meer zichtbaar sinds {{ $tournament->results_visible_until->format('d-m-Y') }}.
                                        @endif
                                    </p>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endsection
