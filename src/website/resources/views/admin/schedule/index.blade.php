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
                <div class="bg-white rounded-2xl p-6 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <h2 class="text-lg font-bold text-school-charcoal">
                            {{ $group['date']->date->format('d-m-Y') }}
                        </h2>

                        @if ($group['is_provisional'])
                            <span class="text-xs font-semibold text-amber-600">Voorlopig</span>
                        @else
                            <span class="text-xs font-semibold text-green-700">Definitief</span>
                        @endif
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead>
                                <tr class="border-b border-school-cream">
                                    <th class="py-2 pr-4">Tijd</th>
                                    <th class="py-2 pr-4">Veld</th>
                                    <th class="py-2 pr-4">Categorie</th>
                                    <th class="py-2 pr-4">Poule</th>
                                    <th class="py-2 pr-4">Thuis</th>
                                    <th class="py-2 pr-4">Uit</th>
                                    <th class="py-2">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($group['matches'] as $match)
                                    <tr class="border-b border-school-cream/60">
                                        <td class="py-2 pr-4">{{ $match->starts_at?->format('H:i') ?? '—' }}</td>
                                        <td class="py-2 pr-4">{{ $match->field_name ?? '—' }}</td>
                                        <td class="py-2 pr-4">{{ $match->tournamentCategory->name }}</td>
                                        <td class="py-2 pr-4">{{ $match->pool?->name ?? '—' }}</td>
                                        <td class="py-2 pr-4">
                                            {{ $match->homeTeam->name }}
                                            <span class="text-school-charcoal/70">
                                                – {{ $match->homeTeam->schoolRegistration->school->name }}
                                            </span>
                                        </td>
                                        <td class="py-2 pr-4">
                                            {{ $match->awayTeam->name }}
                                            <span class="text-school-charcoal/70">
                                                – {{ $match->awayTeam->schoolRegistration->school->name }}
                                            </span>
                                        </td>
                                        <td class="py-2">
                                            @if ($match->isPublished())
                                                <span class="text-green-700">Gepubliceerd</span>
                                            @else
                                                <span class="text-amber-600">Niet gepubliceerd</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach

            @if ($unscheduledMatches->isNotEmpty())
                <div class="bg-white rounded-2xl p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-school-charcoal mb-4">Nog niet ingepland</h2>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead>
                                <tr class="border-b border-school-cream">
                                    <th class="py-2 pr-4">Poule</th>
                                    <th class="py-2 pr-4">Thuis</th>
                                    <th class="py-2 pr-4">Uit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($unscheduledMatches as $match)
                                    <tr class="border-b border-school-cream/60">
                                        <td class="py-2 pr-4">{{ $match->pool?->name ?? '—' }}</td>
                                        <td class="py-2 pr-4">{{ $match->homeTeam->name }}</td>
                                        <td class="py-2 pr-4">{{ $match->awayTeam->name }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        @endif
    </div>
@endsection
