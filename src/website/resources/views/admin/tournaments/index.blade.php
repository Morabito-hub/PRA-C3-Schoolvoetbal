@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-8">

        <h1 class="text-3xl font-bold mb-6">
            Toernooien beheren
        </h1>

        @forelse ($tournaments as $tournament)
            <div class="bg-white rounded-lg shadow p-6 mb-6">

                <h2 class="text-xl font-bold">
                    {{ $tournament->name }}
                    ({{ $tournament->tournament_year }})
                </h2>

                <h3 class="font-semibold mt-4">Datums</h3>

                @forelse ($tournament->dates as $date)
                    <p>
                        {{ $date->date->format('d-m-Y') }}
                    </p>
                @empty
                    <p>Er zijn nog geen datums toegevoegd.</p>
                @endforelse

                <h3 class="font-semibold mt-4">Leeftijdscategorieën</h3>

                @forelse ($tournament->categories as $category)
                    <p>{{ $category->name }}</p>
                @empty
                    <p>Er zijn nog geen categorieën toegevoegd.</p>
                @endforelse

            </div>
        @empty
            <p>Er zijn nog geen toernooien aangemaakt.</p>
        @endforelse

    </div>
@endsection