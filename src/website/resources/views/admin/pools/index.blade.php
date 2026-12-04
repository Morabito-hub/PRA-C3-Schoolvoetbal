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
                            Poules genereren
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.pools.publish', $tournament) }}">
                        @csrf

                        <button type="submit"
                                class="bg-school-charcoal hover:brightness-110 text-white font-semibold px-4 py-2 rounded transition">
                            Publiceren
                        </button>
                    </form>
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
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ($category->pools as $pool)
                            <div class="border border-school-cream rounded-xl p-4">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                    <h3 class="font-semibold text-school-charcoal">{{ $pool->name }}</h3>

                                    @if ($pool->isPublished())
                                        <span class="text-xs font-semibold text-green-700">Gepubliceerd</span>
                                    @else
                                        <span class="text-xs font-semibold text-amber-600">Niet gepubliceerd</span>
                                    @endif
                                </div>

                                <ul class="space-y-1 text-sm text-school-charcoal">
                                    @foreach ($pool->teams as $team)
                                        <li>
                                            {{ $team->name }}
                                            <span class="text-school-charcoal/70">
                                                – {{ $team->schoolRegistration->school->name }}
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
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
