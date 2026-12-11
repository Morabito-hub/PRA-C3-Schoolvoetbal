@extends('layouts.app')

@section('title', 'Home - Schoolvoetbaltoernooi')

@section('content')


    <section class="max-w-6xl mx-auto px-6 py-16 md:py-24">
        <div class="flex flex-col-reverse md:flex-row items-center gap-10 md:gap-16">

            
            <div class="flex-1 text-center md:text-left">
                <p class="text-sm font-semibold uppercase tracking-widest text-school-green mb-4">
                    Welkom bij het schoolvoetbaltoernooi
                </p>

                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-school-charcoal mb-6 leading-tight">
                    Schoolvoetbaltoernooi
                </h1>

                <p class="text-lg text-school-charcoal/80 mb-8 max-w-xl">
                    Een sportieve dag vol plezier, teamwork en voetbal!
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                    <a href="/inschrijven"
                        class="bg-school-green text-white font-semibold px-7 py-3 rounded-lg hover:bg-green-800 transition">
                        Inschrijven
                    </a>

                    <a href="/wedstrijdschema"
                        class="bg-school-lightgreen text-school-charcoal font-semibold px-7 py-3 rounded-lg hover:bg-green-800 transition">
                        Bekijk schema
                    </a>
                </div>
            </div>

            
            <div class="flex-1 w-full">
                <img src="{{ asset('img/voetbalfoto.webp') }}?v={{ filemtime(public_path('img/voetbalfoto.webp')) }}"
                    alt="Kinderen tijdens een schoolvoetbalwedstrijd"
                    class="w-full h-64 md:h-96 object-cover rounded-2xl shadow-lg">
            </div>

        </div>
    </section>



    <div class="bg-school-cream min-h-screen py-12">
    <div class="max-w-5xl mx-auto px-6 space-y-8">


        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-start space-x-4 hover:shadow-md transition duration-200">
                <div class="w-12 h-12 rounded-xl bg-[#237A37]/10 text-[#237A37] flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#237A37]">Toernooidata</span>
                    <h2 class="text-xl font-bold text-gray-900 mt-0.5">Datum volgt</h2>
                    <p class="text-sm text-gray-600 mt-1">
                        Bekijk binnenkort de verschillende speeldagen.
                    </p>
                </div>
            </div>


            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-start space-x-4 hover:shadow-md transition duration-200">
                <div class="w-12 h-12 rounded-xl bg-[#237A37]/10 text-[#237A37] flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#237A37]">Locatie</span>
                    <h2 class="text-xl font-bold text-gray-900 mt-0.5">M.O.C.</h2>
                    <p class="text-sm text-gray-600 mt-1">
                        Bergen op Zoom, veld 1 t/m 4
                    </p>
                </div>
            </div>
        </div>

        <section class="bg-[#237A37] text-white rounded-2xl p-8 shadow-sm relative overflow-hidden">
            <div class="relative z-10 max-w-3xl">
                <h2 class="text-xl font-bold mb-2">Over het toernooi</h2>
                <p class="text-sm text-green-50 leading-relaxed">
                    Korte introductie over het schoolvoetbaltoernooi, de deelnemende scholen en het doel van het evenement.
                </p>
            </div>
            <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-white/10 rounded-full pointer-events-none"></div>
        </section>

        <section>
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-gray-900">Leeftijdsgroepen</h2>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach (['Groep 3-4', 'Groep 5-6', 'Groep 7-8', '1e klas'] as $groep)
                    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex flex-col items-center text-center hover:border-[#237A37] hover:-translate-y-0.5 transition duration-200">
                        <div class="w-10 h-10 rounded-full bg-school-cream text-[#237A37] flex items-center justify-center mb-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <span class="text-sm font-bold text-gray-900">{{ $groep }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="bg-white rounded-2xl p-6 shadow-sm border-l-4 border-[#237A37] border-t border-r border-b border-gray-100">
            <div class="flex items-start space-x-3">
                <div class="text-[#237A37] mt-0.5 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Nieuws en mededelingen</h2>
                    <p class="text-sm text-gray-600 mt-1">
                        Belangrijke informatie voor deelnemers en bezoekers.
                    </p>
                </div>
            </div>
        </section>

    </div>
</div>

@endsection