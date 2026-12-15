@extends('layouts.app')

@section('title', 'Standen - Schoolvoetbaltoernooi')

@section('content')
    <div class="max-w-5xl mx-auto px-6 py-10 space-y-6">
        <h1 class="text-2xl font-bold text-school-charcoal">
            Standen en eindrangschikking
        </h1>

        @forelse ($tournaments as $tournament)
            <div class="bg-white rounded-2xl p-6 shadow-sm flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-school-charcoal">{{ $tournament->name }}</h2>
                    <p class="text-sm text-school-charcoal/70">{{ $tournament->tournament_year }}</p>
                </div>

                <a href="{{ route('standings.show', $tournament) }}"
                   class="bg-school-green hover:brightness-95 text-white font-semibold px-4 py-2 rounded transition">
                    Bekijk standen
                </a>
            </div>
        @empty
            <div class="bg-white rounded-2xl p-6 shadow-sm">
                <p class="text-sm text-school-charcoal">Er zijn nog geen toernooien.</p>
            </div>
        @endforelse
    </div>
@endsection
