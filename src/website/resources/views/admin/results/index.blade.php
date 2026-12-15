@extends('layouts.app')

@section('title', 'Uitslagen - Schoolvoetbaltoernooi')

@section('content')
    <div class="max-w-5xl mx-auto px-6 py-10 space-y-6">
        <h1 class="text-2xl font-bold text-school-charcoal">
            Uitslagen – {{ $tournament->name }}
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

        @forelse ($categories as $category)
            <div class="bg-white rounded-2xl p-6 shadow-sm space-y-4">
                <h2 class="text-lg font-bold text-school-charcoal">{{ $category->name }}</h2>

                @forelse ($category->pools as $pool)
                    <div class="border border-school-cream rounded-xl p-4 space-y-4">
                        <h3 class="font-semibold text-school-charcoal">{{ $pool->name }}</h3>

                        @if ($pool->matches->isEmpty())
                            <p class="text-sm text-school-charcoal">Nog geen wedstrijden in deze poule.</p>
                        @else
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm text-school-charcoal">
                                    <thead>
                                        <tr class="text-left text-xs uppercase text-school-charcoal/60">
                                            <th class="py-1 pr-2">Datum</th>
                                            <th class="py-1 pr-2">Tijd</th>
                                            <th class="py-1 pr-2">Veld</th>
                                            <th class="py-1 pr-2">Thuis</th>
                                            <th class="py-1 pr-2">Uitslag</th>
                                            <th class="py-1 pr-2">Uit</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($pool->matches as $match)
                                            <tr class="border-t border-school-cream align-middle">
                                                <td class="py-2 pr-2">
                                                    {{ $match->tournamentDate?->date->format('d-m-Y') ?? '—' }}
                                                </td>
                                                <td class="py-2 pr-2">{{ $match->starts_at?->format('H:i') ?? '—' }}</td>
                                                <td class="py-2 pr-2">{{ $match->field_name ?? '—' }}</td>
                                                <td class="py-2 pr-2">
                                                    <span class="font-semibold">{{ $match->homeTeam->name }}</span>
                                                    <span class="block text-xs text-school-charcoal/60">{{ $match->homeTeam->schoolRegistration->school->name }}</span>
                                                </td>
                                                <td class="py-2 pr-2">
                                                    <form method="POST"
                                                          action="{{ route('admin.results.store', [$tournament, $match]) }}"
                                                          class="flex items-center gap-1">
                                                        @csrf

                                                        <input type="number" name="home_score" min="0" max="255" required
                                                               value="{{ $match->result?->home_score }}"
                                                               aria-label="Score {{ $match->homeTeam->name }}"
                                                               class="w-16 rounded border border-school-cream px-2 py-1 text-center">

                                                        <span>–</span>

                                                        <input type="number" name="away_score" min="0" max="255" required
                                                               value="{{ $match->result?->away_score }}"
                                                               aria-label="Score {{ $match->awayTeam->name }}"
                                                               class="w-16 rounded border border-school-cream px-2 py-1 text-center">

                                                        <button type="submit"
                                                                class="bg-school-green hover:brightness-95 text-white font-semibold px-3 py-1 rounded transition">
                                                            Opslaan
                                                        </button>
                                                    </form>

                                                    <form method="POST"
                                                          action="{{ route('admin.results.no-show', [$tournament, $match]) }}"
                                                          class="flex items-center gap-1 mt-2">
                                                        @csrf

                                                        <select name="no_show_team_id" required
                                                                aria-label="Niet-opgekomen team"
                                                                class="rounded border border-school-cream px-2 py-1 text-xs">
                                                            <option value="{{ $match->homeTeam->id }}">
                                                                {{ $match->homeTeam->name }} ({{ $match->homeTeam->schoolRegistration->school->name }})
                                                            </option>
                                                            <option value="{{ $match->awayTeam->id }}">
                                                                {{ $match->awayTeam->name }} ({{ $match->awayTeam->schoolRegistration->school->name }})
                                                            </option>
                                                        </select>

                                                        <button type="submit"
                                                                class="bg-school-charcoal hover:brightness-110 text-white text-xs font-semibold px-2 py-1 rounded transition">
                                                            No-show
                                                        </button>
                                                    </form>

                                                    @if ($match->result?->isNoShow())
                                                        <p class="text-xs font-semibold text-amber-600 mt-1">
                                                            No-show: {{ $match->result->noShowTeam?->name }}
                                                        </p>
                                                    @endif
                                                </td>
                                                <td class="py-2 pr-2">
                                                    <span class="font-semibold">{{ $match->awayTeam->name }}</span>
                                                    <span class="block text-xs text-school-charcoal/60">{{ $match->awayTeam->schoolRegistration->school->name }}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="space-y-2">
                                <h4 class="text-sm font-semibold text-school-charcoal">Stand</h4>
                                <x-standings-table :standings="$standings[$pool->id] ?? collect()" />
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-school-charcoal">Nog geen poule-indeling voor deze categorie.</p>
                @endforelse
            </div>
        @empty
            <div class="bg-white rounded-2xl p-6 shadow-sm">
                <p class="text-sm text-school-charcoal">Dit toernooi heeft nog geen categorieën.</p>
            </div>
        @endforelse
    </div>
@endsection
