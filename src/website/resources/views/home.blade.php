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



    <div class=" bg-school-cream max-w-5xl mx-auto px-6 py-10 space-y-6">


        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div class="bg-school-light rounded-2xl p-6">
                <div class="text-school-charcoal mb-2">📅</div>
                <h2 class="text-lg font-bold text-white mb-1">Toernooidata</h2>
                <h1 class="text-lg font-bold text-black">Datum volgt</h1>
                <p class="text-sm text-school-charcoal">
                    Bekijk de verschillende speeldagen.
                </p>
            </div>


            <div class="bg-school-light rounded-2xl p-6">
                <div class="text-school-charcoal mb-2">📍</div>
                <h2 class="text-lg font-bold text-white mb-1">Locatie</h2>
                <h1 class="text-lg font-bold text-black">M.O.C.</h1>
                <p class="text-sm text-school-charcoal">
                    Bergen op Zoom vled 1 t/m 4
                </p>
            </div>
        </div>


        <section class="bg-school-light rounded-2xl p-6">
            <h2 class="text-lg font-bold text-school-charcoal mb-2">Over het toernooi</h2>
            <p class="text-sm text-school-charcoal leading-relaxed">
                Korte introductie over het schoolvoetbaltoernooi, de deelnemende scholen en het doel van het evenement.
            </p>
        </section>


        <section class=" rounded-2xl p-6">
            <h2 class="text-lg font-bold text-school-charcoa mb-6">Leeftijdsgroepen</h2>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 text-center">
                <div class="flex flex-col items-center">
                    <span class="text-xl mb-1">👥</span>
                    <span class="text-sm font-medium text-school-charcoal">Groep 3-4</span>
                </div>
                <div class="flex flex-col items-center">
                    <span class="text-xl mb-1">👥</span>
                    <span class="text-sm font-medium text-school-charcoal">Groep 5-6</span>
                </div>
                <div class="flex flex-col items-center">
                    <span class="text-xl mb-1">👥</span>
                    <span class="text-sm font-medium text-school-charcoal">Groep 7-8</span>
                </div>
                <div class="flex flex-col items-center">
                    <span class="text-xl mb-1">👥</span>
                    <span class="text-sm font-medium text-school-charcoal">1e klas</span>
                </div>
            </div>
        </section>


        <section class="bg-school-light rounded-2xl p-6">
            <h2 class="text-lg font-bold text-school-charcoal mb-2">Nieuws en mededelingen</h2>
            <p class="text-sm text-school-charcoal">
                Belangrijke informatie voor deelnemers en bezoekers.
            </p>
        </section>

    </div>
@endsection