
@extends('layouts.app')

@section('title', 'School aanmelden')

@section('content')

<div class="min-h-screen bg-[#FFF3CD] px-4 py-10 sm:py-14">
    <div style="width: 100%; max-width: 900px; margin: 0 auto;">

        <!-- Header -->
        <div class="mb-8 text-center">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#2E7D32] text-3xl text-white">
                ⚽
            </div>

            <p class="mb-2 text-sm font-semibold uppercase tracking-widest text-[#2E7D32]">
                Schoolvoetbaltoernooi
            </p>

            <h1 class="text-3xl font-bold text-[#263238] sm:text-4xl">
                School aanmelden
            </h1>

            <p class="mx-auto mt-3 max-w-2xl text-[#263238]/75">
                Maak een account aan en meld jouw school en één of meerdere teams aan voor het toernooi.
            </p>
        </div>

        <form class="space-y-6">

            <!-- Stap 1 -->
            <section class="rounded-2xl border border-black/5 bg-white p-6 shadow-sm sm:p-8">
                <div class="mb-6">
                    <span class="text-sm font-semibold text-[#2E7D32]">Stap 1</span>
                    <h2 class="text-xl font-bold text-[#263238]">Accountgegevens</h2>
                    <p class="mt-1 text-sm text-gray-500">Met dit account kun je later inloggen.</p>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold">Naam accountbeheerder</label>
                        <input type="text" placeholder="Voor- en achternaam"
                            class="w-full rounded-lg border-gray-300 px-4 py-3 focus:border-[#2E7D32] focus:ring-[#2E7D32]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold">E-mailadres voor het account</label>
                        <input type="email" placeholder="naam@school.nl"
                            class="w-full rounded-lg border-gray-300 px-4 py-3 focus:border-[#2E7D32] focus:ring-[#2E7D32]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold">Wachtwoord</label>
                        <input type="password" placeholder="Kies een wachtwoord"
                            class="w-full rounded-lg border-gray-300 px-4 py-3 focus:border-[#2E7D32] focus:ring-[#2E7D32]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold">Bevestig wachtwoord</label>
                        <input type="password" placeholder="Herhaal het wachtwoord"
                            class="w-full rounded-lg border-gray-300 px-4 py-3 focus:border-[#2E7D32] focus:ring-[#2E7D32]">
                    </div>
                </div>
            </section>

            <!-- Stap 2 -->
            <section class="rounded-2xl border border-black/5 bg-white p-6 shadow-sm sm:p-8">
                <div class="mb-6">
                    <span class="text-sm font-semibold text-[#2E7D32]">Stap 2</span>
                    <h2 class="text-xl font-bold text-[#263238]">Gegevens van de school</h2>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold">Naam van de school</label>
                        <input type="text" placeholder="Naam van de school"
                            class="w-full rounded-lg border-gray-300 px-4 py-3">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold">Naam contactpersoon</label>
                        <input type="text" placeholder="Voor- en achternaam"
                            class="w-full rounded-lg border-gray-300 px-4 py-3">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold">E-mailadres van de school</label>
                        <input type="email" placeholder="info@school.nl"
                            class="w-full rounded-lg border-gray-300 px-4 py-3">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold">Telefoonnummer</label>
                        <input type="tel" placeholder="06 12345678"
                            class="w-full rounded-lg border-gray-300 px-4 py-3">
                    </div>
                </div>
            </section>

            <!-- Stap 3 -->
            <section class="rounded-2xl border border-black/5 bg-white p-6 shadow-sm sm:p-8">
                <div class="mb-6">
                    <span class="text-sm font-semibold text-[#2E7D32]">Stap 3</span>
                    <h2 class="text-xl font-bold text-[#263238]">Gegevens van de scheidsrechter</h2>
                    <p class="mt-1 text-sm text-gray-500">Iedere school levert een scheidsrechter aan.</p>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold">Naam scheidsrechter</label>
                        <input type="text" placeholder="Voor- en achternaam"
                            class="w-full rounded-lg border-gray-300 px-4 py-3">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold">Telefoonnummer of e-mailadres</label>
                        <input type="text" placeholder="Contactgegevens"
                            class="w-full rounded-lg border-gray-300 px-4 py-3">
                    </div>
                </div>
            </section>

            <!-- Stap 4 -->
            <section class="rounded-2xl border border-black/5 bg-white p-6 shadow-sm sm:p-8">
                <div class="mb-6">
                    <span class="text-sm font-semibold text-[#2E7D32]">Stap 4</span>
                    <h2 class="text-xl font-bold text-[#263238]">Teams aanmelden</h2>
                    <p class="mt-1 text-sm text-gray-500">Per team zijn 8 tot 12 spelers toegestaan.</p>
                </div>

                <div class="rounded-xl border border-[#2E7D32]/20 bg-[#FFF3CD]/50 p-4">
                    <h3 class="mb-4 font-bold text-[#263238]">Team 1</h3>

                    <div class="grid gap-4 md:grid-cols-3">
                        <div>
                            <label class="mb-2 block text-sm font-semibold">Teamnaam</label>
                            <input type="text" placeholder="Bijv. Team A"
                                class="w-full rounded-lg border-gray-300 px-3 py-2.5">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold">Leeftijdsgroep</label>
                            <select class="w-full rounded-lg border-gray-300 px-3 py-2.5">
                                <option value="">Kies een groep</option>
                                <option>Groep 3-4</option>
                                <option>Groep 5-6</option>
                                <option>Groep 7-8</option>
                                <option>1e klas</option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold">Aantal spelers</label>
                            <input type="number" min="8" max="12" placeholder="8-12"
                                class="w-full rounded-lg border-gray-300 px-3 py-2.5">
                        </div>
                    </div>
                </div>

                <p class="mt-4 text-sm text-gray-500">
                    Voeg hier eventueel extra teamblokken toe.
                </p>
            </section>

            <!-- Stap 5 -->
            <section class="rounded-2xl border border-black/5 bg-white p-6 shadow-sm sm:p-8">
                <div class="mb-6">
                    <span class="text-sm font-semibold text-[#2E7D32]">Stap 5</span>
                    <h2 class="text-xl font-bold text-[#263238]">Datum en tijdslot kiezen</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Kies het toernooi, de datum en het gewenste tijdslot.
                    </p>
                </div>

                @forelse ($tournaments as $tournament)
                    <div class="mb-6 rounded-xl border border-[#2E7D32]/20 bg-[#FFF3CD]/50 p-4">
                        <h3 class="mb-4 font-bold text-[#263238]">
                            {{ $tournament->name }} ({{ $tournament->tournament_year }})
                        </h3>

                        @forelse ($tournament->dates as $date)
                            <div class="mb-4 rounded-lg border border-gray-200 bg-white p-4">
                                <label class="flex items-center gap-3 font-semibold text-[#263238]">
                                    <input
                                        type="radio"
                                        name="tournament_date_id"
                                        value="{{ $date->id }}"
                                        class="text-[#2E7D32] focus:ring-[#2E7D32]"
                                    >

                                    {{ $date->date->format('d-m-Y') }}
                                </label>

                                <div class="mt-4 space-y-3 pl-7">
                                    @forelse ($date->timeSlots as $slot)
                                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 p-3 hover:border-[#2E7D32]">
                                            <input
                                                type="radio"
                                                name="tournament_time_slot_id"
                                                value="{{ $slot->id }}"
                                                class="mt-1 text-[#2E7D32] focus:ring-[#2E7D32]"
                                            >

                                            <span>
                                                <span class="block font-semibold text-[#263238]">
                                                    {{ $slot->name }}
                                                </span>

                                                <span class="text-sm text-gray-500">
                                                    {{ substr($slot->starts_at, 0, 5) }}
                                                    tot
                                                    {{ substr($slot->ends_at, 0, 5) }}
                                                </span>

                                                @if ($slot->max_schools)
                                                    <span class="mt-1 block text-sm text-gray-500">
                                                        Maximum {{ $slot->max_schools }} scholen
                                                    </span>
                                                @endif
                                            </span>
                                        </label>
                                    @empty
                                        <p class="text-sm text-gray-500">
                                            Er zijn nog geen tijdsloten voor deze datum.
                                        </p>
                                    @endforelse
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">
                                Er zijn nog geen datums voor dit toernooi ingesteld.
                            </p>
                        @endforelse
                    </div>
                @empty
                    <p class="rounded-lg bg-yellow-50 p-4 text-sm text-yellow-800">
                        Er zijn momenteel nog geen toernooien beschikbaar.
                    </p>
                @endforelse
            </section>

            <!-- Verzenden -->
            <div class="flex flex-col-reverse items-center justify-between gap-4 sm:flex-row">
                <a href="/" class="text-sm font-medium text-[#263238]/70 hover:text-[#2E7D32]">
                    ← Terug naar de homepagina
                </a>

                <button type="button"
                    class="w-full rounded-lg bg-[#2E7D32] px-8 py-3.5 font-semibold text-white shadow-sm transition hover:bg-green-800 sm:w-auto">
                    Account aanmaken en school aanmelden
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
